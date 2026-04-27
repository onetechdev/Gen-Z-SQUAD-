-- ============================================
-- GEN-Z SQUAD KTG - Complete Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS `if0_41739981_genzsquad` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `if0_41739981_genzsquad`;

-- USERS
CREATE TABLE IF NOT EXISTS `users` (
  `id`                INT AUTO_INCREMENT PRIMARY KEY,
  `firstname`         VARCHAR(50) NOT NULL,
  `lastname`          VARCHAR(50) NOT NULL,
  `username`          VARCHAR(50) UNIQUE,
  `email`             VARCHAR(100) UNIQUE NOT NULL,
  `password`          VARCHAR(255) NOT NULL,
  `profile_pic`       VARCHAR(255) DEFAULT NULL,
  `bio`               TEXT DEFAULT NULL,
  `role`              ENUM('admin','moderator','student') DEFAULT 'student',
  `status`            ENUM('active','banned') DEFAULT 'active',
  `is_verified`       TINYINT(1) DEFAULT 0,
  `is_online`         TINYINT(1) DEFAULT 0,
  `last_seen`         DATETIME DEFAULT NULL,
  `can_post`          TINYINT(1) DEFAULT 1,
  `can_comment`       TINYINT(1) DEFAULT 1,
  `can_chat`          TINYINT(1) DEFAULT 1,
  `can_create_story`  TINYINT(1) DEFAULT 1,
  `created_at`        DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- POSTS
CREATE TABLE IF NOT EXISTS `posts` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`     INT NOT NULL,
  `content`     TEXT DEFAULT NULL,
  `image`       VARCHAR(255) DEFAULT NULL,
  `video`       VARCHAR(255) DEFAULT NULL,
  `is_deleted`  TINYINT(1) DEFAULT 0,
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- LIKES
CREATE TABLE IF NOT EXISTS `likes` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT NOT NULL,
  `post_id`    INT NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_like` (`user_id`, `post_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`post_id`) REFERENCES `posts`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- COMMENTS
CREATE TABLE IF NOT EXISTS `comments` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT NOT NULL,
  `post_id`    INT NOT NULL,
  `content`    TEXT NOT NULL,
  `is_deleted` TINYINT(1) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`post_id`) REFERENCES `posts`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- STORIES
CREATE TABLE IF NOT EXISTS `stories` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT NOT NULL,
  `image`      VARCHAR(255) DEFAULT NULL,
  `video`      VARCHAR(255) DEFAULT NULL,
  `expires_at` DATETIME DEFAULT (DATE_ADD(NOW(), INTERVAL 24 HOUR)),
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- MESSAGES (DMs)
CREATE TABLE IF NOT EXISTS `messages` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `sender_id`   INT NOT NULL,
  `receiver_id` INT NOT NULL,
  `message`     TEXT DEFAULT NULL,
  `image`       VARCHAR(255) DEFAULT NULL,
  `is_read`     TINYINT(1) DEFAULT 0,
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`sender_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`receiver_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- NOTIFICATIONS
CREATE TABLE IF NOT EXISTS `notifications` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`      INT NOT NULL,
  `from_user_id` INT NOT NULL,
  `type`         ENUM('like','comment','follow','message','story','system') DEFAULT 'system',
  `reference_id` INT DEFAULT 0,
  `message`      TEXT NOT NULL,
  `is_read`      TINYINT(1) DEFAULT 0,
  `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- FOLLOWS
CREATE TABLE IF NOT EXISTS `follows` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `follower_id`  INT NOT NULL,
  `following_id` INT NOT NULL,
  `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_follow` (`follower_id`,`following_id`),
  FOREIGN KEY (`follower_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`following_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- REPORTS
CREATE TABLE IF NOT EXISTS `reports` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `reporter_id` INT NOT NULL,
  `post_id`     INT DEFAULT NULL,
  `reason`      VARCHAR(255),
  `status`      ENUM('pending','resolved') DEFAULT 'pending',
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`reporter_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;
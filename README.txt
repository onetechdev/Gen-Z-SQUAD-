# Create a default profile picture placeholder and a README

===========================================
  GEN-Z SQUAD KTG - Fixed & Upgraded Website
  Fixed by: Claude (Anthropic)
===========================================

FILES FIXED / CREATED:
-----------------------
ROOT:
  index.php           - Animated splash screen
  login.php           - Login page (email + password)
  register.php        - Registration page
  verify.php          - OTP verification page
  home.php            - Main feed (stories, posts, like/comment/share)
  profile.php         - User profile with follow/unfollow
  notifications.php   - Notifications page
  tahc.php            - Direct messages
  videos.php          - TikTok-style video reels
  follow.php          - Follow/unfollow handler
  like.php            - Like/unlike handler (AJAX, returns JSON)
  comment.php         - Add comment (AJAX)
  load_comments.php   - Load comments for a post
  load_posts.php      - Load posts feed
  load_stories.php    - Load stories bar
  create_post.php     - Create post (image/video/text)
  create_story.php    - Create story
  logout.php          - Logout + update online status
  database_setup.sql  - FULL database schema (run this first!)
  .htaccess           - Security + routing

INC:
  inc/db_connect.php     - DB connection (utf8mb4)
  inc/auth_process.php   - Register + Login handler
  inc/verify_process.php - OTP verification handler

API:
  api/notifications_count.php - Unread notification badge count (JSON)
  api/load_messages.php       - Load DM messages (JSON)
  api/send_message.php        - Send DM (text + image)

ADMIN:
  admin/dashboard.php     - Stats, recent users, quick actions
  admin/manage_users.php  - Ban/unban/delete, role change, permission toggles
  admin/broadcast.php     - Send notification to ALL users
  admin/restrictions.php  - Redirects to manage_users

MODERATOR:
  moderator/dashboard.php - View/delete posts and comments

SECURITY:
  uploads/.htaccess   - Blocks PHP execution in uploads folder

===========================================
SETUP STEPS:
1. Upload all files to your hosting htdocs/
2. Run database_setup.sql in phpMyAdmin
3. Update inc/db_connect.php with your DB credentials
4. Update inc/auth_process.php with your Gmail SMTP password
5. Make sure `uploads/` folder is writable (chmod 755)
6. Visit your site - index.php loads first
===========================================

BUGS FIXED:
- session_start() was missing in multiple files
- Password hashing was missing (plain text passwords)
- SQL injection vulnerabilities patched (prepared statements / escaping)
- like.php returned HTML instead of JSON
- comment.php had no response format
- load_posts.php had broken SQL queries
- Banned users could still access home.php
- Notifications table referenced incorrectly
- Missing verify_process.php
- Missing logout.php
- Missing follow/unfollow system
- Missing chat API files
- Videos page was empty (no reel logic)
- Admin had no broadcast feature
- Permissions (can_post, can_comment, can_chat, can_create_story) not enforced
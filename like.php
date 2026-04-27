<?php
session_start();
require_once 'inc/db_connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['count'=>0,'liked'=>false]); exit(); }

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id'] ?? 0);
if (!$post_id) { echo json_encode(['count'=>0,'liked'=>false]); exit(); }

$check = mysqli_query($conn, "SELECT id FROM likes WHERE user_id=$user_id AND post_id=$post_id");
$liked = false;
if (mysqli_num_rows($check) > 0) {
    mysqli_query($conn, "DELETE FROM likes WHERE user_id=$user_id AND post_id=$post_id");
} else {
    mysqli_query($conn, "INSERT INTO likes(user_id, post_id) VALUES($user_id, $post_id)");
    $liked = true;

    // Notification
    $post_owner = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user_id FROM posts WHERE id=$post_id"));
    if ($post_owner && $post_owner['user_id'] != $user_id) {
        $owner = $post_owner['user_id'];
        mysqli_query($conn, "INSERT INTO notifications(user_id, from_user_id, type, reference_id, message)
            VALUES($owner, $user_id, 'like', $post_id, 'Ya yi maka like a post ɗinka')");
    }
}

$count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM likes WHERE post_id=$post_id"))['c'];
echo json_encode(['count' => $count, 'liked' => $liked]);
?>
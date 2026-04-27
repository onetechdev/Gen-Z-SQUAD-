<?php
session_start();
require_once 'inc/db_connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false]); exit(); }

$user_id = $_SESSION['user_id'];

$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT can_comment FROM users WHERE id=$user_id"));
if (!$u['can_comment']) {
    echo json_encode(['success'=>false,'message'=>'An hana ka comment.']);
    exit();
}

$post_id = intval($_POST['post_id'] ?? 0);
$content = trim($_POST['content'] ?? '');

if (!$post_id || !$content) { echo json_encode(['success'=>false]); exit(); }

$content_esc = mysqli_real_escape_string($conn, $content);
mysqli_query($conn, "INSERT INTO comments(user_id, post_id, content) VALUES($user_id, $post_id, '$content_esc')");

// Notification to post owner
$pown = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user_id FROM posts WHERE id=$post_id"));
if ($pown && $pown['user_id'] != $user_id) {
    $owner = $pown['user_id'];
    mysqli_query($conn, "INSERT INTO notifications(user_id, from_user_id, type, reference_id, message)
        VALUES($owner, $user_id, 'comment', $post_id, 'Ya yi comment a post ɗinka')");
}

echo json_encode(['success' => true]);
?>
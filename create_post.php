<?php
session_start();
require_once 'inc/db_connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if user can post
$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT can_post FROM users WHERE id=$user_id"));
if (!$u['can_post']) {
    echo json_encode(['success' => false, 'message' => 'An hana ka yin posts.']);
    exit();
}

$content = trim($_POST['content'] ?? '');
$image   = '';
$video   = '';

if (!empty($_FILES['image']['name'])) {
    $ext   = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Invalid image type!']);
        exit();
    }
    $image = time() . '_' . uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
}

if (!empty($_FILES['video']['name'])) {
    $ext   = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
    $allowed = ['mp4','webm','mov','avi'];
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Invalid video type!']);
        exit();
    }
    $video = time() . '_' . uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['video']['tmp_name'], 'uploads/' . $video);
}

if (!$content && !$image && !$video) {
    echo json_encode(['success' => false, 'message' => 'Post yana wofi!']);
    exit();
}

$stmt = mysqli_prepare($conn, "INSERT INTO posts (user_id, content, image, video) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "isss", $user_id, $content, $image, $video);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error!']);
}
?>
<?php
session_start();
require_once 'inc/db_connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false]); exit(); }

$user_id = $_SESSION['user_id'];
$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT can_create_story FROM users WHERE id=$user_id"));
if (!$u['can_create_story']) {
    echo json_encode(['success'=>false,'message'=>'An hana ka stories.']);
    exit();
}

if (empty($_FILES['media']['name'])) {
    echo json_encode(['success'=>false,'message'=>'No file!']);
    exit();
}

$ext     = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));
$imgExts = ['jpg','jpeg','png','gif','webp'];
$vidExts = ['mp4','webm','mov'];
$fname   = time() . '_' . uniqid() . '.' . $ext;

if (!in_array($ext, array_merge($imgExts, $vidExts))) {
    echo json_encode(['success'=>false,'message'=>'Invalid file!']);
    exit();
}

move_uploaded_file($_FILES['media']['tmp_name'], 'uploads/' . $fname);

$isImg = in_array($ext, $imgExts) ? 1 : 0;
$imgCol = $isImg ? "'$fname'" : "NULL";
$vidCol = !$isImg ? "'$fname'" : "NULL";

mysqli_query($conn, "INSERT INTO stories(user_id, image, video) VALUES($user_id, $imgCol, $vidCol)");
echo json_encode(['success'=>true]);
?>
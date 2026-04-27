<?php
session_start();
require_once 'inc/db_connect.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(['following'=>false]); exit(); }

$my_id    = $_SESSION['user_id'];
$target   = intval($_POST['target_id'] ?? 0);
if (!$target || $target === $my_id) { echo json_encode(['following'=>false]); exit(); }

$check = mysqli_query($conn, "SELECT id FROM follows WHERE follower_id=$my_id AND following_id=$target");
if (mysqli_num_rows($check) > 0) {
    mysqli_query($conn, "DELETE FROM follows WHERE follower_id=$my_id AND following_id=$target");
    echo json_encode(['following'=>false]);
} else {
    mysqli_query($conn, "INSERT INTO follows(follower_id,following_id) VALUES($my_id,$target)");
    mysqli_query($conn, "INSERT INTO notifications(user_id,from_user_id,type,reference_id,message)
        VALUES($target,$my_id,'follow',$my_id,'Ya biyi ka (follow)')");
    echo json_encode(['following'=>true]);
}
?>
<?php
session_start();
require_once 'inc/db_connect.php';
if (isset($_SESSION['user_id'])) {
    $id = $_SESSION['user_id'];
    mysqli_query($conn, "UPDATE users SET is_online=0, last_seen=NOW() WHERE id=$id");
}
session_destroy();
header("Location: login.php");
exit();
?>
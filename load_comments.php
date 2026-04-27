<?php
session_start();
require_once 'inc/db_connect.php';

if (!isset($_SESSION['user_id'])) { exit(); }

$post_id = intval($_GET['post_id'] ?? 0);
if (!$post_id) { exit(); }

$q = mysqli_query($conn, "
    SELECT c.*, u.firstname, u.lastname, u.profile_pic
    FROM comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.post_id = $post_id AND c.is_deleted = 0
    ORDER BY c.created_at ASC
    LIMIT 20
");

$default = 'assets/images/logo.png';
while ($c = mysqli_fetch_assoc($q)):
    $pic  = $c['profile_pic'] ? 'uploads/' . htmlspecialchars($c['profile_pic']) : $default;
    $name = htmlspecialchars($c['firstname'] . ' ' . $c['lastname']);
?>
<div class="comment-item">
    <img src="<?php echo $pic; ?>" onerror="this.src='<?php echo $default; ?>'">
    <div class="comment-bubble">
        <div class="cname"><?php echo $name; ?></div>
        <div class="ctext"><?php echo htmlspecialchars($c['content']); ?></div>
    </div>
</div>
<?php endwhile; ?>

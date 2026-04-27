<?php
session_start();
require_once 'inc/db_connect.php';
if (!isset($_SESSION['user_id'])) { exit(); }

$viewer_id = $_SESSION['user_id'];

$q = mysqli_query($conn, "
    SELECT s.*, u.firstname, u.profile_pic
    FROM stories s
    JOIN users u ON s.user_id = u.id
    WHERE s.expires_at > NOW()
    ORDER BY s.created_at DESC
    LIMIT 15
");

$default = 'assets/images/logo.png';
while ($s = mysqli_fetch_assoc($q)):
    $pic  = $s['profile_pic'] ? 'uploads/' . htmlspecialchars($s['profile_pic']) : $default;
    $src  = 'uploads/' . htmlspecialchars($s['image'] ?: $s['video']);
    $type = $s['image'] ? 'image' : 'video';
?>
<div class="story-item" onclick="viewStory('<?php echo $type; ?>','<?php echo $src; ?>')">
    <?php if ($s['image']): ?>
        <img src="<?php echo $src; ?>" onerror="this.src='<?php echo $default; ?>'">
    <?php else: ?>
        <video src="<?php echo $src; ?>"></video>
    <?php endif; ?>
    <div class="story-label"><?php echo htmlspecialchars($s['firstname']); ?></div>
</div>
<?php endwhile; ?>
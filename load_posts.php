<?php
session_start();
require_once 'inc/db_connect.php';

if (!isset($_SESSION['user_id'])) { exit(); }
$viewer_id = $_SESSION['user_id'];

$q = mysqli_query($conn, "
    SELECT p.*, 
           u.firstname, u.lastname, u.profile_pic,
           (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS like_count,
           (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND is_deleted = 0) AS comment_count,
           (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = $viewer_id) AS i_liked
    FROM posts p
    JOIN users u ON p.user_id = u.id
    WHERE p.is_deleted = 0
    ORDER BY p.created_at DESC
    LIMIT 30
");

if (mysqli_num_rows($q) === 0) {
    echo '<div style="text-align:center;padding:40px;color:#555;">
            <i class="fa fa-newspaper" style="font-size:40px;margin-bottom:10px;display:block;"></i>
            Ba a sami posts ba tukuna.
          </div>';
    exit();
}

$default_pic = 'assets/images/logo.png';

while ($p = mysqli_fetch_assoc($q)):
    $pic       = $p['profile_pic'] ? 'uploads/' . htmlspecialchars($p['profile_pic']) : $default_pic;
    $fullname  = htmlspecialchars($p['firstname'] . ' ' . $p['lastname']);
    $content   = htmlspecialchars($p['content']);
    $time_ago  = time_elapsed(strtotime($p['created_at']));
    $liked_cls = $p['i_liked'] ? 'liked' : '';
?>
<div class="post-card" id="post-<?php echo $p['id']; ?>">
    <div class="post-header">
        <img src="<?php echo $pic; ?>" class="post-avatar" onerror="this.src='<?php echo $default_pic; ?>'">
        <div>
            <div class="post-name"><?php echo $fullname; ?></div>
            <div class="post-time"><i class="fa fa-clock"></i> <?php echo $time_ago; ?></div>
        </div>
    </div>

    <?php if ($content): ?>
    <div class="post-text"><?php echo nl2br($content); ?></div>
    <?php endif; ?>

    <?php if ($p['image']): ?>
    <img src="uploads/<?php echo htmlspecialchars($p['image']); ?>" class="post-media"
         onclick="viewStory('image','uploads/<?php echo htmlspecialchars($p['image']); ?>')"
         onerror="this.style.display='none'">
    <?php endif; ?>

    <?php if ($p['video']): ?>
    <video class="post-media" controls preload="metadata">
        <source src="uploads/<?php echo htmlspecialchars($p['video']); ?>">
    </video>
    <?php endif; ?>

    <div class="post-stats">
        <span id="like-count-<?php echo $p['id']; ?>"><?php echo $p['like_count']; ?> likes</span>
        <span id="comment-count-<?php echo $p['id']; ?>"><?php echo $p['comment_count']; ?> comments</span>
    </div>

    <div class="post-actions">
        <button id="like-btn-<?php echo $p['id']; ?>"
                class="post-action-btn <?php echo $liked_cls; ?>"
                onclick="likePost(<?php echo $p['id']; ?>)">
            <i class="<?php echo $p['i_liked'] ? 'fa' : 'far'; ?> fa-heart"></i> Like
        </button>
        <button class="post-action-btn" onclick="toggleComments(<?php echo $p['id']; ?>)">
            <i class="fa fa-comment"></i> Comment
        </button>
        <button class="post-action-btn" onclick="sharePost(<?php echo $p['id']; ?>)">
            <i class="fa fa-share"></i> Share
        </button>
    </div>

    <div id="comments-<?php echo $p['id']; ?>" style="display:none;">
        <div class="comments-section">
            <div id="comment-list-<?php echo $p['id']; ?>"></div>
            <div class="comment-input-wrap">
                <img src="<?php echo $pic; ?>" onerror="this.src='<?php echo $default_pic; ?>'">
                <input type="text" id="comment-input-<?php echo $p['id']; ?>"
                       placeholder="Write a comment..." 
                       onkeypress="if(event.key==='Enter') sendComment(<?php echo $p['id']; ?>)">
                <button class="comment-send" onclick="sendComment(<?php echo $p['id']; ?>)">
                    <i class="fa fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>

<?php
function time_elapsed($time) {
    $diff = time() - $time;
    if ($diff < 60)    return $diff . 's ago';
    if ($diff < 3600)  return floor($diff/60) . 'm ago';
    if ($diff < 86400) return floor($diff/3600) . 'h ago';
    return floor($diff/86400) . 'd ago';
}
?>
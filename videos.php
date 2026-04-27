<?php
session_start();
require_once 'inc/db_connect.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];
$me = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$user_id"));
$q  = mysqli_query($conn,"
    SELECT p.*, u.firstname, u.lastname, u.profile_pic,
        (SELECT COUNT(*) FROM likes WHERE post_id=p.id) AS like_count,
        (SELECT COUNT(*) FROM likes WHERE post_id=p.id AND user_id=$user_id) AS i_liked
    FROM posts p JOIN users u ON p.user_id=u.id
    WHERE p.video IS NOT NULL AND p.video != '' AND p.is_deleted=0
    ORDER BY p.created_at DESC LIMIT 30
");
?>
<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Videos - Gen-Z SQUAD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{--accent:#00d2ff;--bg:#000;--card:#111;--border:#222;--text:#eee;--sub:#888;}
        *{box-sizing:border-box;margin:0;padding:0;}
        body{background:var(--bg);color:var(--text);font-family:'Segoe UI',sans-serif;height:100vh;overflow:hidden;}
        header{position:fixed;top:0;width:100%;height:55px;background:#000;display:flex;
            align-items:center;gap:12px;padding:0 15px;z-index:100;border-bottom:1px solid var(--border);}
        header a{color:var(--text);font-size:18px;text-decoration:none;}
        header h2{font-size:16px;color:var(--accent);}
        .reel-container{height:100vh;overflow-y:scroll;scroll-snap-type:y mandatory;
            -webkit-overflow-scrolling:touch;padding-top:55px;padding-bottom:65px;}
        .reel-item{height:calc(100vh - 120px);scroll-snap-align:start;position:relative;
            display:flex;align-items:center;justify-content:center;background:#000;overflow:hidden;}
        .reel-item video{width:100%;height:100%;object-fit:cover;}
        .reel-overlay{position:absolute;bottom:20px;left:15px;right:60px;}
        .reel-name{font-weight:700;font-size:14px;text-shadow:0 2px 8px #000;}
        .reel-caption{font-size:13px;color:#ddd;margin-top:4px;text-shadow:0 2px 8px #000;}
        .reel-actions{position:absolute;right:10px;bottom:20px;display:flex;flex-direction:column;gap:20px;align-items:center;}
        .reel-btn{display:flex;flex-direction:column;align-items:center;gap:3px;cursor:pointer;
            background:none;border:none;color:#fff;}
        .reel-btn i{font-size:26px;text-shadow:0 2px 8px #000;}
        .reel-btn span{font-size:11px;text-shadow:0 2px 8px #000;}
        .reel-btn.liked i{color:#e74c3c;}
        .no-videos{text-align:center;padding:80px 20px;color:var(--sub);}
        .no-videos i{font-size:50px;display:block;margin-bottom:15px;}
        .bottom-nav{position:fixed;bottom:0;width:100%;background:#111;display:flex;border-top:1px solid var(--border);z-index:100;}
        .bottom-nav a{flex:1;display:flex;flex-direction:column;align-items:center;padding:10px 0;
            color:var(--sub);text-decoration:none;font-size:10px;gap:3px;}
        .bottom-nav a.active,.bottom-nav a:hover{color:var(--accent);}
        .bottom-nav a i{font-size:20px;}
    </style>
</head>
<body>
<header>
    <a href="home.php"><i class="fa fa-arrow-left"></i></a>
    <h2><i class="fa fa-play-circle"></i> Videos</h2>
</header>

<div class="reel-container">
<?php if (mysqli_num_rows($q) === 0): ?>
<div class="no-videos">
    <i class="fa fa-film"></i>
    Ba a sami videos ba tukuna.<br><small>Post video daga home page.</small>
</div>
<?php else: while ($p = mysqli_fetch_assoc($q)):
    $pic  = $p['profile_pic'] ? 'uploads/'.htmlspecialchars($p['profile_pic']) : 'assets/images/logo.png';
    $lclass = $p['i_liked'] ? 'liked' : '';
?>
<div class="reel-item" id="reel-<?php echo $p['id']; ?>">
    <video preload="metadata" loop onclick="togglePlay(this)"
        src="uploads/<?php echo htmlspecialchars($p['video']); ?>"></video>
    <div class="reel-overlay">
        <div class="reel-name">
            <a href="profile.php?id=<?php echo $p['user_id']; ?>" style="color:#fff;text-decoration:none;">
                <?php echo htmlspecialchars($p['firstname'].' '.$p['lastname']); ?>
            </a>
        </div>
        <div class="reel-caption"><?php echo htmlspecialchars(mb_substr($p['content'],0,80)); ?></div>
    </div>
    <div class="reel-actions">
        <button class="reel-btn <?php echo $lclass; ?>" id="like-btn-<?php echo $p['id']; ?>" onclick="likePost(<?php echo $p['id']; ?>)">
            <i class="<?php echo $p['i_liked']?'fa':'far'; ?> fa-heart"></i>
            <span id="like-count-<?php echo $p['id']; ?>"><?php echo $p['like_count']; ?></span>
        </button>
        <button class="reel-btn" onclick="sharePost(<?php echo $p['id']; ?>)">
            <i class="fa fa-share"></i>
            <span>Share</span>
        </button>
    </div>
</div>
<?php endwhile; endif; ?>
</div>

<nav class="bottom-nav">
    <a href="home.php"><i class="fa fa-home"></i>Home</a>
    <a href="videos.php" class="active"><i class="fa fa-play-circle"></i>Videos</a>
    <a href="tahc.php"><i class="fa fa-comment-dots"></i>Chat</a>
    <a href="notifications.php"><i class="fa fa-bell"></i>Alerts</a>
    <a href="profile.php"><i class="fa fa-user"></i>Profile</a>
</nav>

<script>
// Auto-play video in view (Intersection Observer = TikTok style)
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        const video = e.target.querySelector('video');
        if (!video) return;
        if (e.isIntersecting) { video.play(); }
        else { video.pause(); }
    });
}, { threshold: 0.7 });

document.querySelectorAll('.reel-item').forEach(el => observer.observe(el));

function togglePlay(v) { v.paused ? v.play() : v.pause(); }

function likePost(id) {
    fetch('like.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'post_id='+id })
    .then(r => r.json())
    .then(data => {
        const btn = document.getElementById('like-btn-'+id);
        const cnt = document.getElementById('like-count-'+id);
        cnt.textContent = data.count;
        btn.classList.toggle('liked', data.liked);
        btn.querySelector('i').className = data.liked ? 'fa fa-heart' : 'far fa-heart';
    });
}

function sharePost(id) {
    if (navigator.share) {
        navigator.share({title:'Gen-Z SQUAD Video', url: location.origin+'/post.php?id='+id});
    } else {
        navigator.clipboard.writeText(location.origin+'/post.php?id='+id);
        alert('Link an kwafa!');
    }
}
</script>
</body>
</html>

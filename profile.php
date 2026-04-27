<?php
session_start();
require_once 'inc/db_connect.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$my_id      = $_SESSION['user_id'];
$profile_id = isset($_GET['id']) ? intval($_GET['id']) : $my_id;

$user  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$profile_id"));
$me    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$my_id"));
if (!$user) { header("Location: home.php"); exit(); }

$is_me     = ($my_id === $profile_id);
$post_count= mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM posts WHERE user_id=$profile_id AND is_deleted=0"))['c'];
$followers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM follows WHERE following_id=$profile_id"))['c'];
$following = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM follows WHERE follower_id=$profile_id"))['c'];
$i_follow  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id FROM follows WHERE follower_id=$my_id AND following_id=$profile_id"));

// Handle profile pic upload
if ($is_me && isset($_FILES['profile_pic']['name']) && $_FILES['profile_pic']['name']) {
    $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
        $fname = 'profile_'.$my_id.'_'.time().'.'.$ext;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], 'uploads/'.$fname);
        mysqli_query($conn, "UPDATE users SET profile_pic='$fname' WHERE id=$my_id");
        $user['profile_pic'] = $fname;
    }
}

$pic = $user['profile_pic'] ? 'uploads/'.htmlspecialchars($user['profile_pic']) : 'assets/images/logo.png';
$posts = mysqli_query($conn, "SELECT * FROM posts WHERE user_id=$profile_id AND is_deleted=0 ORDER BY created_at DESC LIMIT 20");
?>
<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($user['firstname'].' '.$user['lastname']); ?> - Gen-Z SQUAD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{--accent:#00d2ff;--bg:#0a0a0a;--card:#111;--border:#222;--text:#eee;--sub:#888;}
        *{box-sizing:border-box;margin:0;padding:0;}
        body{background:var(--bg);color:var(--text);font-family:'Segoe UI',sans-serif;padding-top:60px;padding-bottom:70px;}
        header{position:fixed;top:0;width:100%;height:60px;background:#111;display:flex;
            align-items:center;gap:12px;padding:0 15px;z-index:1000;border-bottom:1px solid var(--border);}
        header a{color:var(--text);font-size:18px;text-decoration:none;}
        header h2{font-size:16px;color:var(--accent);}
        .cover{height:160px;background:linear-gradient(135deg,#0f0c29,#302b63,#00d2ff33);position:relative;}
        .avatar-wrap{position:absolute;bottom:-45px;left:50%;transform:translateX(-50%);}
        .avatar-wrap img{width:90px;height:90px;border-radius:50%;border:4px solid var(--accent);object-fit:cover;}
        .avatar-edit{position:absolute;bottom:0;right:0;background:var(--accent);color:#000;
            border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;
            cursor:pointer;font-size:12px;}
        .profile-info{text-align:center;margin-top:55px;padding:0 20px;}
        .profile-name{font-size:20px;font-weight:800;}
        .profile-username{color:var(--sub);font-size:13px;margin-top:2px;}
        .role-badge{background:var(--accent);color:#000;padding:2px 10px;border-radius:20px;
            font-size:11px;font-weight:bold;margin-top:6px;display:inline-block;}
        .stats-row{display:flex;justify-content:center;gap:30px;margin:16px 0;padding:12px;
            background:var(--card);border-radius:12px;margin:16px;}
        .stat-item{text-align:center;}
        .stat-num{font-size:20px;font-weight:800;color:var(--accent);}
        .stat-lbl{font-size:11px;color:var(--sub);}
        .action-row{display:flex;gap:10px;justify-content:center;padding:0 20px 16px;}
        .btn{padding:9px 24px;border-radius:20px;border:none;cursor:pointer;font-weight:700;font-size:13px;}
        .btn-primary{background:var(--accent);color:#000;}
        .btn-outline{background:transparent;color:var(--text);border:1px solid var(--border);}
        .btn-follow{background:var(--accent);color:#000;}
        .btn-unfollow{background:#333;color:var(--text);}
        .posts-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:2px;padding:0 2px;}
        .grid-item{aspect-ratio:1;overflow:hidden;cursor:pointer;background:#1a1a1a;}
        .grid-item img,.grid-item video{width:100%;height:100%;object-fit:cover;}
        .grid-item-placeholder{display:flex;align-items:center;justify-content:center;
            color:var(--sub);font-size:12px;height:100%;}
        .bottom-nav{position:fixed;bottom:0;width:100%;background:#111;display:flex;border-top:1px solid var(--border);z-index:1000;}
        .bottom-nav a{flex:1;display:flex;flex-direction:column;align-items:center;padding:10px 0;
            color:var(--sub);text-decoration:none;font-size:10px;gap:3px;}
        .bottom-nav a.active,.bottom-nav a:hover{color:var(--accent);}
        .bottom-nav a i{font-size:20px;}
        .tabs{display:flex;border-bottom:1px solid var(--border);margin-bottom:4px;}
        .tab{flex:1;text-align:center;padding:12px;font-size:13px;color:var(--sub);
            cursor:pointer;border-bottom:2px solid transparent;}
        .tab.active{color:var(--accent);border-bottom-color:var(--accent);}
    </style>
</head>
<body>
<header>
    <a href="home.php"><i class="fa fa-arrow-left"></i></a>
    <h2><?php echo htmlspecialchars($user['firstname'].' '.$user['lastname']); ?></h2>
</header>

<div class="cover">
    <div class="avatar-wrap">
        <img src="<?php echo $pic; ?>" id="avatarImg" onerror="this.src='assets/images/logo.png'">
        <?php if ($is_me): ?>
        <label class="avatar-edit" title="Change photo">
            <i class="fa fa-camera"></i>
            <form id="picForm" style="display:none;" method="POST" enctype="multipart/form-data">
                <input type="file" name="profile_pic" accept="image/*" onchange="document.getElementById('picForm').submit()">
            </form>
        </label>
        <?php endif; ?>
    </div>
</div>

<div class="profile-info">
    <div class="profile-name"><?php echo htmlspecialchars($user['firstname'].' '.$user['lastname']); ?></div>
    <div class="profile-username">@<?php echo htmlspecialchars($user['username'] ?? 'user'.$user['id']); ?></div>
    <div class="role-badge"><?php echo strtoupper($user['role']); ?></div>
</div>

<div class="stats-row">
    <div class="stat-item"><div class="stat-num"><?php echo $post_count; ?></div><div class="stat-lbl">Posts</div></div>
    <div class="stat-item"><div class="stat-num"><?php echo $followers; ?></div><div class="stat-lbl">Followers</div></div>
    <div class="stat-item"><div class="stat-num"><?php echo $following; ?></div><div class="stat-lbl">Following</div></div>
</div>

<div class="action-row">
    <?php if ($is_me): ?>
        <button class="btn btn-outline" onclick="document.querySelector('.avatar-edit').click()">
            <i class="fa fa-edit"></i> Edit Profile
        </button>
    <?php else: ?>
        <button class="btn <?php echo $i_follow ? 'btn-unfollow' : 'btn-follow'; ?>" id="followBtn"
                onclick="toggleFollow(<?php echo $profile_id; ?>)">
            <?php echo $i_follow ? '<i class="fa fa-user-minus"></i> Unfollow' : '<i class="fa fa-user-plus"></i> Follow'; ?>
        </button>
        <a href="tahc.php?to=<?php echo $profile_id; ?>" class="btn btn-outline">
            <i class="fa fa-comment"></i> Message
        </a>
    <?php endif; ?>
</div>

<div class="tabs">
    <div class="tab active"><i class="fa fa-th"></i> Posts</div>
</div>

<div class="posts-grid">
<?php while ($p = mysqli_fetch_assoc($posts)): ?>
    <?php if ($p['image']): ?>
    <div class="grid-item" onclick="viewStory('image','uploads/<?php echo htmlspecialchars($p['image']); ?>')">
        <img src="uploads/<?php echo htmlspecialchars($p['image']); ?>" onerror="this.src='assets/images/logo.png'">
    </div>
    <?php elseif ($p['video']): ?>
    <div class="grid-item" onclick="viewStory('video','uploads/<?php echo htmlspecialchars($p['video']); ?>')">
        <video src="uploads/<?php echo htmlspecialchars($p['video']); ?>"></video>
    </div>
    <?php else: ?>
    <div class="grid-item">
        <div class="grid-item-placeholder"><?php echo mb_substr(htmlspecialchars($p['content']),0,30); ?></div>
    </div>
    <?php endif; ?>
<?php endwhile; ?>
</div>

<!-- Story Viewer -->
<div id="storyViewer" style="display:none;position:fixed;inset:0;background:#000;z-index:3000;
    display:none;flex-direction:column;align-items:center;justify-content:center;">
    <button onclick="document.getElementById('storyViewer').style.display='none'"
        style="position:absolute;top:15px;right:15px;background:rgba(0,0,0,.5);color:#fff;
        border:none;border-radius:50%;width:38px;height:38px;font-size:18px;cursor:pointer;">
        <i class="fa fa-times"></i>
    </button>
    <div id="storyContent"></div>
</div>

<nav class="bottom-nav">
    <a href="home.php"><i class="fa fa-home"></i>Home</a>
    <a href="videos.php"><i class="fa fa-play-circle"></i>Videos</a>
    <a href="tahc.php"><i class="fa fa-comment-dots"></i>Chat</a>
    <a href="notifications.php"><i class="fa fa-bell"></i>Alerts</a>
    <a href="profile.php" class="active"><i class="fa fa-user"></i>Profile</a>
</nav>

<script>
function viewStory(type, src) {
    const v = document.getElementById('storyViewer');
    const c = document.getElementById('storyContent');
    v.style.display = 'flex';
    if (type === 'image') {
        c.innerHTML = `<img src="${src}" style="max-width:100%;max-height:85vh;border-radius:10px;">`;
    } else {
        c.innerHTML = `<video src="${src}" controls autoplay style="max-width:100%;max-height:85vh;border-radius:10px;"></video>`;
    }
}

function toggleFollow(id) {
    fetch('follow.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'target_id=' + id
    })
    .then(r => r.json())
    .then(data => {
        const btn = document.getElementById('followBtn');
        if (data.following) {
            btn.className = 'btn btn-unfollow';
            btn.innerHTML = '<i class="fa fa-user-minus"></i> Unfollow';
        } else {
            btn.className = 'btn btn-follow';
            btn.innerHTML = '<i class="fa fa-user-plus"></i> Follow';
        }
    });
}
</script>
</body>
</html>
<?php
session_start();
require_once 'inc/db_connect.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];
mysqli_query($conn, "UPDATE notifications SET is_read=1 WHERE user_id=$user_id");
$q = mysqli_query($conn, "
    SELECT n.*, u.firstname, u.lastname, u.profile_pic
    FROM notifications n
    JOIN users u ON n.from_user_id = u.id
    WHERE n.user_id = $user_id
    ORDER BY n.created_at DESC LIMIT 50
");
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id"));
?>
<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Gen-Z SQUAD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{--accent:#00d2ff;--bg:#0a0a0a;--card:#111;--border:#222;--text:#eee;--sub:#888;}
        *{box-sizing:border-box;margin:0;padding:0;}
        body{background:var(--bg);color:var(--text);font-family:'Segoe UI',sans-serif;padding-top:65px;padding-bottom:65px;}
        header{position:fixed;top:0;width:100%;height:60px;background:#111;display:flex;
            align-items:center;gap:14px;padding:0 15px;z-index:1000;border-bottom:1px solid var(--border);}
        .back-btn{color:var(--text);font-size:18px;text-decoration:none;}
        header h2{flex:1;font-size:17px;color:var(--accent);}
        .notif-item{display:flex;align-items:center;gap:12px;padding:14px 15px;
            border-bottom:1px solid var(--border);background:var(--card);}
        .notif-item img{width:44px;height:44px;border-radius:50%;border:2px solid var(--accent);object-fit:cover;}
        .notif-text{flex:1;font-size:13px;line-height:1.4;}
        .notif-text .nname{font-weight:700;color:var(--accent);}
        .notif-time{font-size:11px;color:var(--sub);margin-top:3px;}
        .notif-icon{font-size:20px;width:30px;text-align:center;}
        .empty{text-align:center;padding:60px 20px;color:var(--sub);}
        .empty i{font-size:50px;display:block;margin-bottom:15px;}
        .bottom-nav{position:fixed;bottom:0;width:100%;background:#111;display:flex;border-top:1px solid var(--border);z-index:1000;}
        .bottom-nav a{flex:1;display:flex;flex-direction:column;align-items:center;padding:10px 0;
            color:var(--sub);text-decoration:none;font-size:10px;gap:3px;}
        .bottom-nav a.active,.bottom-nav a:hover{color:var(--accent);}
        .bottom-nav a i{font-size:20px;}
    </style>
</head>
<body>
<header>
    <a href="home.php" class="back-btn"><i class="fa fa-arrow-left"></i></a>
    <h2><i class="fa fa-bell"></i> Notifications</h2>
</header>

<?php if (mysqli_num_rows($q) === 0): ?>
<div class="empty">
    <i class="fa fa-bell-slash"></i>
    Ba a sami notifications ba.
</div>
<?php else:
$icons = ['like'=>'❤️','comment'=>'💬','follow'=>'👤','message'=>'📩','story'=>'📖','system'=>'📢'];
while ($n = mysqli_fetch_assoc($q)):
    $pic  = $n['profile_pic'] ? 'uploads/'.htmlspecialchars($n['profile_pic']) : 'assets/images/logo.png';
    $icon = $icons[$n['type']] ?? '🔔';
?>
<div class="notif-item">
    <img src="<?php echo $pic; ?>" onerror="this.src='assets/images/logo.png'">
    <div class="notif-text">
        <span class="nname"><?php echo htmlspecialchars($n['firstname'].' '.$n['lastname']); ?></span>
        <?php echo ' '.htmlspecialchars($n['message']); ?>
        <div class="notif-time"><?php echo date('M j, g:i A', strtotime($n['created_at'])); ?></div>
    </div>
    <div class="notif-icon"><?php echo $icon; ?></div>
</div>
<?php endwhile; endif; ?>

<nav class="bottom-nav">
    <a href="home.php"><i class="fa fa-home"></i>Home</a>
    <a href="videos.php"><i class="fa fa-play-circle"></i>Videos</a>
    <a href="tahc.php"><i class="fa fa-comment-dots"></i>Chat</a>
    <a href="notifications.php" class="active"><i class="fa fa-bell"></i>Alerts</a>
    <a href="profile.php"><i class="fa fa-user"></i>Profile</a>
</nav>
</body>
</html>
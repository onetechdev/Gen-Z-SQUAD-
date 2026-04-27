<?php
session_start();
require_once 'inc/db_connect.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$my_id = $_SESSION['user_id'];
$me    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$my_id"));
if (!$me['can_chat']) { header("Location: home.php?error=chat_restricted"); exit(); }

$to_id = isset($_GET['to']) ? intval($_GET['to']) : 0;
$to    = $to_id ? mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$to_id")) : null;

// Get conversations list
$convos = mysqli_query($conn,"
    SELECT DISTINCT u.id, u.firstname, u.lastname, u.profile_pic, u.is_online,
        (SELECT message FROM messages WHERE (sender_id=u.id AND receiver_id=$my_id) OR (sender_id=$my_id AND receiver_id=u.id) ORDER BY created_at DESC LIMIT 1) AS last_msg,
        (SELECT created_at FROM messages WHERE (sender_id=u.id AND receiver_id=$my_id) OR (sender_id=$my_id AND receiver_id=u.id) ORDER BY created_at DESC LIMIT 1) AS last_time
    FROM users u
    JOIN messages m ON (m.sender_id=u.id AND m.receiver_id=$my_id) OR (m.sender_id=$my_id AND m.receiver_id=u.id)
    WHERE u.id != $my_id
    ORDER BY last_time DESC
");
?>
<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - Gen-Z SQUAD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{--accent:#00d2ff;--bg:#0a0a0a;--card:#111;--border:#222;--text:#eee;--sub:#888;}
        *{box-sizing:border-box;margin:0;padding:0;}
        body{background:var(--bg);color:var(--text);font-family:'Segoe UI',sans-serif;height:100vh;display:flex;flex-direction:column;}
        header{height:60px;background:#111;display:flex;align-items:center;gap:12px;
            padding:0 15px;border-bottom:1px solid var(--border);flex-shrink:0;}
        header a{color:var(--text);font-size:18px;text-decoration:none;}
        header h2{font-size:16px;color:var(--accent);flex:1;}

        /* CHAT LIST */
        .chat-list{flex:1;overflow-y:auto;display:<?php echo $to_id ? 'none' : 'block'; ?>;}
        .chat-item{display:flex;align-items:center;gap:12px;padding:14px 15px;
            border-bottom:1px solid var(--border);cursor:pointer;transition:.2s;text-decoration:none;color:var(--text);}
        .chat-item:hover{background:#1a1a1a;}
        .chat-item img{width:48px;height:48px;border-radius:50%;border:2px solid var(--accent);object-fit:cover;flex-shrink:0;}
        .chat-item .info{flex:1;min-width:0;}
        .chat-item .cname{font-weight:700;font-size:14px;}
        .chat-item .cpreview{font-size:12px;color:var(--sub);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:2px;}
        .online-dot{width:10px;height:10px;border-radius:50%;background:#2ecc71;border:2px solid var(--bg);
            position:absolute;bottom:2px;right:2px;}
        .avatar-pos{position:relative;flex-shrink:0;}

        /* CHAT WINDOW */
        .chat-window{flex:1;display:<?php echo $to_id ? 'flex' : 'none'; ?>;flex-direction:column;overflow:hidden;}
        .chat-header{display:flex;align-items:center;gap:10px;padding:12px 15px;
            background:#111;border-bottom:1px solid var(--border);}
        .chat-header img{width:38px;height:38px;border-radius:50%;border:2px solid var(--accent);object-fit:cover;}
        .chat-header .hname{font-weight:700;font-size:14px;}
        .chat-header .hstatus{font-size:11px;color:#2ecc71;}
        .messages{flex:1;overflow-y:auto;padding:15px;display:flex;flex-direction:column;gap:8px;}
        .msg-bubble{max-width:75%;padding:10px 14px;border-radius:18px;font-size:13px;line-height:1.4;word-break:break-word;}
        .msg-me{background:linear-gradient(to right,#00d2ff,#3a7bd5);color:#000;align-self:flex-end;border-bottom-right-radius:4px;}
        .msg-them{background:#1a1a1a;color:var(--text);align-self:flex-start;border-bottom-left-radius:4px;}
        .msg-time{font-size:10px;margin-top:4px;opacity:.7;}
        .msg-img{max-width:200px;border-radius:12px;margin-top:6px;cursor:pointer;}
        .chat-input-bar{display:flex;align-items:center;gap:8px;padding:10px 12px;
            background:#111;border-top:1px solid var(--border);}
        .chat-input-bar input{flex:1;background:#1a1a1a;border:1px solid var(--border);
            border-radius:25px;padding:10px 16px;color:var(--text);font-size:13px;outline:none;}
        .chat-input-bar input:focus{border-color:var(--accent);}
        .send-btn{background:var(--accent);color:#000;border:none;border-radius:50%;
            width:40px;height:40px;cursor:pointer;font-size:16px;}
        .img-btn{color:var(--sub);font-size:20px;cursor:pointer;background:none;border:none;}
        .no-convo{text-align:center;padding:60px 20px;color:var(--sub);}
        .no-convo i{font-size:50px;display:block;margin-bottom:15px;color:var(--border);}
        .bottom-nav{height:60px;background:#111;display:flex;border-top:1px solid var(--border);flex-shrink:0;}
        .bottom-nav a{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;
            color:var(--sub);text-decoration:none;font-size:10px;gap:3px;}
        .bottom-nav a.active,.bottom-nav a:hover{color:var(--accent);}
        .bottom-nav a i{font-size:20px;}
    </style>
</head>
<body>
<header>
    <?php if ($to_id): ?>
        <a href="tahc.php"><i class="fa fa-arrow-left"></i></a>
    <?php else: ?>
        <a href="home.php"><i class="fa fa-arrow-left"></i></a>
    <?php endif; ?>
    <h2><i class="fa fa-comment-dots"></i> <?php echo $to ? htmlspecialchars($to['firstname'].' '.$to['lastname']) : 'Messages'; ?></h2>
</header>

<!-- CONVERSATION LIST -->
<div class="chat-list" id="chatList">
<?php if (mysqli_num_rows($convos) === 0): ?>
<div class="no-convo">
    <i class="fa fa-comments"></i>
    Ba a sami tattaunawa ba tukuna.<br>
    <small>Ka fara saƙo daga profile ɗin wani.</small>
</div>
<?php else: while ($c = mysqli_fetch_assoc($convos)): 
    $cpic = $c['profile_pic'] ? 'uploads/'.htmlspecialchars($c['profile_pic']) : 'assets/images/logo.png';
?>
<a href="tahc.php?to=<?php echo $c['id']; ?>" class="chat-item">
    <div class="avatar-pos">
        <img src="<?php echo $cpic; ?>" onerror="this.src='assets/images/logo.png'">
        <?php if ($c['is_online']): ?><div class="online-dot"></div><?php endif; ?>
    </div>
    <div class="info">
        <div class="cname"><?php echo htmlspecialchars($c['firstname'].' '.$c['lastname']); ?></div>
        <div class="cpreview"><?php echo htmlspecialchars($c['last_msg'] ?? '...'); ?></div>
    </div>
</a>
<?php endwhile; endif; ?>
</div>

<!-- CHAT WINDOW -->
<?php if ($to_id && $to): ?>
<div class="chat-window" id="chatWindow">
    <div class="chat-header">
        <img src="<?php echo $to['profile_pic'] ? 'uploads/'.htmlspecialchars($to['profile_pic']) : 'assets/images/logo.png'; ?>" onerror="this.src='assets/images/logo.png'">
        <div>
            <div class="hname"><?php echo htmlspecialchars($to['firstname'].' '.$to['lastname']); ?></div>
            <div class="hstatus"><?php echo $to['is_online'] ? '● Online' : 'Offline'; ?></div>
        </div>
    </div>
    <div class="messages" id="messages"></div>
    <div class="chat-input-bar">
        <label class="img-btn">
            <i class="fa fa-image"></i>
            <input type="file" id="imgInput" accept="image/*" style="display:none" onchange="sendImage(this)">
        </label>
        <input type="text" id="msgInput" placeholder="Rubuta saƙo..." onkeypress="if(event.key==='Enter')sendMsg()">
        <button class="send-btn" onclick="sendMsg()"><i class="fa fa-paper-plane"></i></button>
    </div>
</div>
<?php endif; ?>

<nav class="bottom-nav">
    <a href="home.php"><i class="fa fa-home"></i>Home</a>
    <a href="videos.php"><i class="fa fa-play-circle"></i>Videos</a>
    <a href="tahc.php" class="active"><i class="fa fa-comment-dots"></i>Chat</a>
    <a href="notifications.php"><i class="fa fa-bell"></i>Alerts</a>
    <a href="profile.php"><i class="fa fa-user"></i>Profile</a>
</nav>

<?php if ($to_id && $to): ?>
<script>
const TO_ID  = <?php echo $to_id; ?>;
const MY_PIC = "<?php echo $me['profile_pic'] ? 'uploads/'.htmlspecialchars($me['profile_pic']) : 'assets/images/logo.png'; ?>";
const TO_PIC = "<?php echo $to['profile_pic'] ? 'uploads/'.htmlspecialchars($to['profile_pic']) : 'assets/images/logo.png'; ?>";

function loadMessages() {
    fetch('api/load_messages.php?to=' + TO_ID)
    .then(r => r.json())
    .then(msgs => {
        const box = document.getElementById('messages');
        const atBottom = box.scrollHeight - box.scrollTop <= box.clientHeight + 50;
        box.innerHTML = msgs.map(m => `
            <div style="display:flex;flex-direction:column;align-items:${m.is_me?'flex-end':'flex-start'};">
                <div class="msg-bubble ${m.is_me?'msg-me':'msg-them'}">
                    ${m.message ? m.message : ''}
                    ${m.image ? `<img src="uploads/${m.image}" class="msg-img" onclick="window.open('uploads/${m.image}')">` : ''}
                    <div class="msg-time">${m.time}</div>
                </div>
            </div>
        `).join('');
        if (atBottom) box.scrollTop = box.scrollHeight;
    });
}

function sendMsg() {
    const input = document.getElementById('msgInput');
    const text  = input.value.trim();
    if (!text) return;
    input.value = '';
    fetch('api/send_message.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `to=${TO_ID}&message=${encodeURIComponent(text)}`
    }).then(() => loadMessages());
}

function sendImage(input) {
    const fd = new FormData();
    fd.append('to', TO_ID);
    fd.append('image', input.files[0]);
    fetch('api/send_message.php', { method: 'POST', body: fd })
    .then(() => { input.value=''; loadMessages(); });
}

loadMessages();
setInterval(loadMessages, 3000);
</script>
<?php endif; ?>
</body>
</html>
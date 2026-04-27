<?php
session_start();
require_once 'inc/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt    = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Block banned users
if ($user['status'] === 'banned') {
    session_destroy();
    header("Location: login.php?error=banned");
    exit();
}

$role = $user['role'];
?>
<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gen-Z SQUAD - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{--accent:#00d2ff;--bg:#0a0a0a;--card:#111;--border:#222;--text:#eee;--sub:#888;}
        *{box-sizing:border-box;margin:0;padding:0;}
        body{background:var(--bg);color:var(--text);font-family:'Segoe UI',sans-serif;padding-top:65px;padding-bottom:65px;}

        /* ===== HEADER ===== */
        header{position:fixed;top:0;width:100%;height:60px;background:#111;
            display:flex;align-items:center;justify-content:space-between;
            padding:0 12px;z-index:1000;border-bottom:1px solid var(--border);}
        .header-left{display:flex;align-items:center;gap:8px;}
        .profile-btn img{width:36px;height:36px;border-radius:50%;border:2px solid var(--accent);object-fit:cover;}
        .logo-txt{font-weight:800;font-size:16px;letter-spacing:1px;color:var(--accent);}
        .header-right{display:flex;align-items:center;gap:12px;}
        .header-right a{color:var(--text);font-size:18px;position:relative;}
        .hamburger{cursor:pointer;display:flex;flex-direction:column;gap:5px;}
        .hamburger span{width:22px;height:2.5px;background:var(--text);border-radius:2px;display:block;transition:.3s;}

        /* ===== SIDEBAR ===== */
        .overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:1200;}
        .overlay.active{display:block;}
        .sidebar{width:270px;background:#0f0f0f;height:100vh;position:fixed;left:-280px;top:0;
            z-index:1300;transition:.3s;overflow-y:auto;border-right:1px solid var(--border);}
        .sidebar.active{left:0;}
        .sidebar-header{padding:25px 20px;text-align:center;background:#1a1a1a;border-bottom:1px solid var(--border);}
        .sidebar-header img{width:65px;height:65px;border-radius:50%;border:3px solid var(--accent);object-fit:cover;}
        .sidebar-header .name{font-weight:700;margin-top:8px;font-size:15px;}
        .sidebar-header .role{background:var(--accent);color:#000;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:bold;margin-top:4px;display:inline-block;}
        .sidebar a{display:flex;align-items:center;gap:12px;padding:14px 20px;color:#ccc;
            text-decoration:none;border-bottom:1px solid var(--border);font-size:14px;transition:.2s;}
        .sidebar a:hover{background:#1a1a1a;color:var(--accent);}
        .sidebar a i{width:20px;text-align:center;}
        .sidebar .logout{color:#e74c3c;}

        /* ===== FEED ===== */
        .feed{max-width:520px;margin:auto;padding:12px;}

        /* ===== STORIES ===== */
        .stories-wrap{display:flex;gap:10px;overflow-x:auto;padding-bottom:8px;margin-bottom:12px;scrollbar-width:none;}
        .stories-wrap::-webkit-scrollbar{display:none;}
        .story-item{min-width:72px;height:115px;border-radius:12px;overflow:hidden;
            position:relative;cursor:pointer;flex-shrink:0;border:2px solid var(--accent);}
        .story-item img,.story-item video{width:100%;height:100%;object-fit:cover;}
        .story-label{position:absolute;bottom:5px;left:0;right:0;text-align:center;
            font-size:9px;color:#fff;font-weight:bold;text-shadow:0 1px 3px #000;}
        .add-story{background:linear-gradient(180deg,#1a1a1a 60%,var(--accent) 100%);
            display:flex;flex-direction:column;align-items:center;justify-content:flex-end;padding-bottom:8px;
            cursor:pointer;border:2px dashed var(--accent);}
        .add-story i{font-size:24px;color:var(--accent);margin-bottom:4px;}
        .add-story span{font-size:9px;color:#fff;}

        /* ===== CREATE POST ===== */
        .create-post{background:var(--card);border-radius:15px;padding:14px;margin-bottom:14px;border:1px solid var(--border);}
        .create-post-top{display:flex;align-items:center;gap:10px;}
        .create-post-top img{width:40px;height:40px;border-radius:50%;border:2px solid var(--accent);object-fit:cover;}
        .post-input{flex:1;background:rgba(255,255,255,.06);border:1px solid var(--border);
            border-radius:25px;padding:10px 16px;color:var(--text);font-size:14px;cursor:pointer;
            transition:.2s;}
        .post-input:hover{background:rgba(255,255,255,.1);border-color:var(--accent);}
        .create-post-actions{display:flex;margin-top:12px;border-top:1px solid var(--border);padding-top:10px;gap:5px;}
        .action-btn{flex:1;display:flex;align-items:center;justify-content:center;gap:6px;
            padding:8px;border-radius:8px;cursor:pointer;font-size:12px;font-weight:600;
            color:var(--sub);transition:.2s;border:none;background:none;}
        .action-btn:hover{background:rgba(255,255,255,.06);color:var(--text);}

        /* ===== POST CARD ===== */
        .post-card{background:var(--card);border-radius:15px;margin-bottom:14px;border:1px solid var(--border);overflow:hidden;}
        .post-header{display:flex;align-items:center;gap:10px;padding:12px 14px;}
        .post-avatar{width:42px;height:42px;border-radius:50%;border:2px solid var(--accent);object-fit:cover;}
        .post-name{font-weight:700;font-size:14px;}
        .post-time{font-size:11px;color:var(--sub);margin-top:2px;}
        .post-options{margin-left:auto;color:var(--sub);cursor:pointer;font-size:18px;}
        .post-text{padding:4px 14px 12px;font-size:14px;line-height:1.5;}
        .post-media{width:100%;max-height:400px;object-fit:cover;display:block;}
        .post-stats{display:flex;justify-content:space-between;padding:8px 14px;
            font-size:12px;color:var(--sub);border-top:1px solid var(--border);border-bottom:1px solid var(--border);}
        .post-actions{display:flex;}
        .post-action-btn{flex:1;display:flex;align-items:center;justify-content:center;gap:6px;
            padding:10px;cursor:pointer;font-size:13px;font-weight:600;color:var(--sub);
            transition:.2s;border:none;background:none;}
        .post-action-btn:hover{background:rgba(255,255,255,.05);color:var(--text);}
        .post-action-btn.liked{color:#e74c3c;}
        .post-action-btn.liked i{animation:heartPop .3s ease;}
        @keyframes heartPop{0%{transform:scale(1);}50%{transform:scale(1.4);}100%{transform:scale(1);}}
        .comments-section{padding:10px 14px;background:#0d0d0d;}
        .comment-item{display:flex;gap:8px;margin-bottom:10px;}
        .comment-item img{width:30px;height:30px;border-radius:50%;object-fit:cover;flex-shrink:0;}
        .comment-bubble{background:#1a1a1a;border-radius:12px;padding:8px 12px;flex:1;}
        .comment-bubble .cname{font-size:12px;font-weight:700;color:var(--accent);}
        .comment-bubble .ctext{font-size:13px;margin-top:2px;}
        .comment-input-wrap{display:flex;align-items:center;gap:8px;margin-top:8px;}
        .comment-input-wrap img{width:30px;height:30px;border-radius:50%;object-fit:cover;}
        .comment-input-wrap input{flex:1;background:#1a1a1a;border:1px solid var(--border);
            border-radius:20px;padding:8px 14px;color:var(--text);font-size:13px;outline:none;}
        .comment-input-wrap input:focus{border-color:var(--accent);}
        .comment-send{background:var(--accent);border:none;color:#000;border-radius:50%;
            width:32px;height:32px;cursor:pointer;font-size:14px;}

        /* ===== BOTTOM NAV ===== */
        .bottom-nav{position:fixed;bottom:0;width:100%;background:#111;
            display:flex;border-top:1px solid var(--border);z-index:1000;}
        .bottom-nav a{flex:1;display:flex;flex-direction:column;align-items:center;
            padding:10px 0;color:var(--sub);text-decoration:none;font-size:10px;gap:3px;transition:.2s;}
        .bottom-nav a.active,
        .bottom-nav a:hover{color:var(--accent);}
        .bottom-nav a i{font-size:20px;}

        /* ===== MODAL (Create Post) ===== */
        .modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,.8);z-index:2000;
            justify-content:flex-end;flex-direction:column;}
        .modal-bg.open{display:flex;}
        .modal{background:#111;border-radius:20px 20px 0 0;padding:20px;width:100%;max-width:520px;
            margin:auto;border:1px solid var(--border);}
        .modal h3{text-align:center;margin-bottom:15px;font-size:16px;color:var(--accent);}
        .modal textarea{width:100%;background:#1a1a1a;border:1px solid var(--border);
            border-radius:12px;padding:12px;color:var(--text);font-size:14px;resize:none;
            min-height:100px;outline:none;font-family:inherit;}
        .modal-actions{display:flex;gap:10px;margin-top:12px;align-items:center;}
        .media-label{display:flex;align-items:center;gap:6px;padding:8px 14px;
            background:#1a1a1a;border-radius:20px;cursor:pointer;font-size:13px;color:var(--sub);}
        .media-label:hover{color:var(--text);}
        .submit-post{margin-left:auto;background:var(--accent);border:none;color:#000;
            font-weight:bold;padding:10px 20px;border-radius:20px;cursor:pointer;font-size:14px;}
        .submit-post:hover{opacity:.9;}

        /* ===== STORY VIEWER ===== */
        .story-viewer{display:none;position:fixed;inset:0;background:#000;z-index:3000;
            flex-direction:column;align-items:center;justify-content:center;}
        .story-viewer.open{display:flex;}
        .story-viewer img,.story-viewer video{max-width:100%;max-height:85vh;border-radius:10px;}
        .story-close{position:absolute;top:15px;right:15px;color:#fff;font-size:24px;
            cursor:pointer;background:rgba(0,0,0,.5);border:none;border-radius:50%;width:38px;height:38px;}

        /* ===== LOADING ===== */
        .loader{text-align:center;padding:20px;color:var(--sub);}
        .loader i{animation:spin 1s linear infinite;}
        @keyframes spin{to{transform:rotate(360deg);}}

        /* ===== NOTIFICATION BADGE ===== */
        .badge{position:absolute;top:-5px;right:-5px;background:#e74c3c;color:#fff;
            font-size:9px;border-radius:10px;padding:1px 5px;min-width:16px;text-align:center;}
    </style>
</head>
<body>

<!-- HEADER -->
<header>
    <div class="header-left">
        <div class="hamburger" onclick="toggleSidebar()">
            <span></span><span></span><span></span>
        </div>
        <span class="logo-txt">Gen-Z SQUAD</span>
    </div>
    <div class="header-right">
        <a href="notifications.php" style="position:relative;">
            <i class="fa fa-bell"></i>
            <span class="badge" id="notif-badge" style="display:none;">0</span>
        </a>
        <a href="profile.php" class="profile-btn">
            <img src="uploads/<?php echo htmlspecialchars($user['profile_pic'] ?: 'default.png'); ?>" alt="Profile">
        </a>
    </div>
</header>

<!-- OVERLAY -->
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="uploads/<?php echo htmlspecialchars($user['profile_pic'] ?: 'default.png'); ?>">
        <div class="name"><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></div>
        <div class="role"><?php echo strtoupper($role); ?></div>
    </div>
    <a href="home.php"><i class="fa fa-home"></i> Home</a>
    <a href="profile.php"><i class="fa fa-user"></i> Profile</a>
    <a href="notifications.php"><i class="fa fa-bell"></i> Notifications</a>
    <a href="about.php"><i class="fa fa-info-circle"></i> About Us</a>
    <a href="contact.php"><i class="fa fa-envelope"></i> Contact Us</a>
    <a href="privacy.php"><i class="fa fa-shield-alt"></i> Privacy Policy</a>
    <a href="disclaimer.php"><i class="fa fa-file-alt"></i> Disclaimer</a>
    <?php if($role === 'admin'): ?>
    <a href="admin/dashboard.php"><i class="fa fa-user-shield"></i> Admin Panel</a>
    <?php endif; ?>
    <?php if($role === 'moderator'): ?>
    <a href="moderator/dashboard.php"><i class="fa fa-gavel"></i> Mod Panel</a>
    <?php endif; ?>
    <a href="logout.php" class="logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

<!-- FEED -->
<div class="feed">

    <!-- STORIES -->
    <div class="stories-wrap">
        <div class="story-item add-story" onclick="document.getElementById('storyFileInput').click()">
            <i class="fa fa-plus"></i>
            <span>Add Story</span>
        </div>
        <div id="storiesContainer"></div>
    </div>
    <input type="file" id="storyFileInput" accept="image/*,video/*" style="display:none" onchange="uploadStory(this)">

    <!-- CREATE POST BOX -->
    <?php if($user['can_post']): ?>
    <div class="create-post">
        <div class="create-post-top">
            <img src="uploads/<?php echo htmlspecialchars($user['profile_pic'] ?: 'default.png'); ?>">
            <div class="post-input" onclick="openModal()">
                Me ke ranka, <?php echo htmlspecialchars($user['firstname']); ?>?
            </div>
        </div>
        <div class="create-post-actions">
            <button class="action-btn" onclick="openModal()">
                <i class="fa fa-image" style="color:#4CAF50;"></i> Photo/Video
            </button>
            <button class="action-btn" onclick="openModal()">
                <i class="fa fa-smile" style="color:#FFC107;"></i> Feeling
            </button>
        </div>
    </div>
    <?php else: ?>
    <div style="background:#1a1a1a;border-radius:12px;padding:14px;text-align:center;color:#e74c3c;margin-bottom:14px;font-size:13px;">
        <i class="fa fa-ban"></i> An hana ka yin posts. Tuntuɓi Admin.
    </div>
    <?php endif; ?>

    <!-- POSTS FEED -->
    <div id="postsContainer">
        <div class="loader"><i class="fa fa-circle-notch"></i> Loading...</div>
    </div>
</div>

<!-- BOTTOM NAV -->
<nav class="bottom-nav">
    <a href="home.php" class="active"><i class="fa fa-home"></i>Home</a>
    <a href="videos.php"><i class="fa fa-play-circle"></i>Videos</a>
    <a href="tahc.php"><i class="fa fa-comment-dots"></i>Chat</a>
    <a href="notifications.php"><i class="fa fa-bell"></i>Alerts</a>
    <a href="profile.php"><i class="fa fa-user"></i>Profile</a>
</nav>

<!-- CREATE POST MODAL -->
<div class="modal-bg" id="postModal" onclick="closeModalOnBg(event)">
    <div class="modal">
        <h3><i class="fa fa-pen"></i> Create Post</h3>
        <form id="postForm" enctype="multipart/form-data">
            <textarea name="content" id="postContent" placeholder="Me ke ranka, <?php echo htmlspecialchars($user['firstname']); ?>?" rows="4"></textarea>
            <div id="mediaPreview" style="margin-top:10px;"></div>
            <div class="modal-actions">
                <label class="media-label">
                    <i class="fa fa-image" style="color:#4CAF50;"></i> Photo
                    <input type="file" name="image" accept="image/*" style="display:none" onchange="previewMedia(this,'image')">
                </label>
                <label class="media-label">
                    <i class="fa fa-video" style="color:#3498db;"></i> Video
                    <input type="file" name="video" accept="video/*" style="display:none" onchange="previewMedia(this,'video')">
                </label>
                <button type="submit" class="submit-post">
                    <i class="fa fa-paper-plane"></i> Post
                </button>
            </div>
        </form>
    </div>
</div>

<!-- STORY VIEWER -->
<div class="story-viewer" id="storyViewer">
    <button class="story-close" onclick="closeStory()"><i class="fa fa-times"></i></button>
    <div id="storyContent"></div>
</div>

<script>
const MY_PIC = "uploads/<?php echo htmlspecialchars($user['profile_pic'] ?: 'default.png'); ?>";
const MY_NAME = "<?php echo htmlspecialchars($user['firstname']); ?>";
const CAN_COMMENT = <?php echo $user['can_comment'] ? 'true' : 'false'; ?>;

// ===== SIDEBAR =====
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('overlay').classList.toggle('active');
}

// ===== MODAL =====
function openModal() { document.getElementById('postModal').classList.add('open'); }
function closeModalOnBg(e) { if(e.target.id==='postModal') closeModal(); }
function closeModal() {
    document.getElementById('postModal').classList.remove('open');
    document.getElementById('mediaPreview').innerHTML = '';
    document.getElementById('postForm').reset();
}

function previewMedia(input, type) {
    const file = input.files[0];
    if (!file) return;
    const url = URL.createObjectURL(file);
    const wrap = document.getElementById('mediaPreview');
    if (type === 'image') {
        wrap.innerHTML = `<img src="${url}" style="width:100%;border-radius:10px;max-height:200px;object-fit:cover;">`;
    } else {
        wrap.innerHTML = `<video src="${url}" controls style="width:100%;border-radius:10px;max-height:200px;"></video>`;
    }
}

// ===== POST SUBMIT =====
document.getElementById('postForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    const btn = this.querySelector('.submit-post');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-circle-notch fa-spin"></i>';

    fetch('create_post.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            closeModal();
            loadPosts();
        } else {
            alert(data.message || 'Error posting!');
        }
    })
    .catch(() => alert('Network error!'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-paper-plane"></i> Post';
    });
});

// ===== LOAD POSTS =====
function loadPosts() {
    fetch('load_posts.php')
    .then(r => r.text())
    .then(html => {
        document.getElementById('postsContainer').innerHTML = html;
    });
}

// ===== LOAD STORIES =====
function loadStories() {
    fetch('load_stories.php')
    .then(r => r.text())
    .then(html => {
        document.getElementById('storiesContainer').innerHTML = html;
    });
}

// ===== LIKE =====
function likePost(id) {
    fetch('like.php', { method: 'POST', headers: {'Content-Type':'application/x-www-form-urlencoded'}, body: 'post_id=' + id })
    .then(r => r.json())
    .then(data => {
        const countEl = document.getElementById('like-count-' + id);
        const btn = document.getElementById('like-btn-' + id);
        if (countEl) countEl.textContent = data.count;
        if (btn) btn.classList.toggle('liked', data.liked);
    });
}

// ===== TOGGLE COMMENTS =====
function toggleComments(id) {
    const section = document.getElementById('comments-' + id);
    if (!section) return;
    const isOpen = section.style.display !== 'none';
    section.style.display = isOpen ? 'none' : 'block';
    if (!isOpen) loadComments(id);
}

// ===== LOAD COMMENTS =====
function loadComments(postId) {
    fetch('load_comments.php?post_id=' + postId)
    .then(r => r.text())
    .then(html => {
        const el = document.getElementById('comment-list-' + postId);
        if (el) el.innerHTML = html;
    });
}

// ===== SEND COMMENT =====
function sendComment(postId) {
    if (!CAN_COMMENT) { alert('An hana ka comment. Tuntuɓi Admin.'); return; }
    const input = document.getElementById('comment-input-' + postId);
    const text  = input.value.trim();
    if (!text) return;

    fetch('comment.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `post_id=${postId}&content=${encodeURIComponent(text)}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            loadComments(postId);

            // Update comment count
            const cEl = document.getElementById('comment-count-' + postId);
            if (cEl) cEl.textContent = parseInt(cEl.textContent || 0) + 1;
        }
    });
}

// ===== SHARE =====
function sharePost(id) {
    if (navigator.share) {
        navigator.share({ title: 'Gen-Z SQUAD', url: location.origin + '/post.php?id=' + id });
    } else {
        navigator.clipboard.writeText(location.origin + '/post.php?id=' + id);
        alert('Link an kwafa!');
    }
}

// ===== STORY UPLOAD =====
function uploadStory(input) {
    const file = input.files[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('media', file);
    fetch('create_story.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(data => { if (data.success) loadStories(); });
}

// ===== VIEW STORY =====
function viewStory(type, src) {
    const content = document.getElementById('storyContent');
    if (type === 'image') {
        content.innerHTML = `<img src="${src}" style="max-width:100%;max-height:80vh;border-radius:10px;">`;
    } else {
        content.innerHTML = `<video src="${src}" controls autoplay style="max-width:100%;max-height:80vh;border-radius:10px;"></video>`;
    }
    document.getElementById('storyViewer').classList.add('open');
}
function closeStory() { document.getElementById('storyViewer').classList.remove('open'); }

// ===== NOTIFICATIONS COUNT =====
function checkNotifications() {
    fetch('api/notifications_count.php')
    .then(r => r.json())
    .then(data => {
        const badge = document.getElementById('notif-badge');
        if (data.count > 0) {
            badge.style.display = 'inline';
            badge.textContent = data.count;
        } else {
            badge.style.display = 'none';
        }
    }).catch(() => {});
}

// ===== INIT =====
loadPosts();
loadStories();
checkNotifications();
setInterval(loadPosts, 15000);
setInterval(checkNotifications, 30000);
</script>
</body>
</html>

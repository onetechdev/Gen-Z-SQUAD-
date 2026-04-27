<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Gen-Z SQUAD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{background:linear-gradient(135deg,#0f0c29,#302b63,#24243e);
            min-height:100vh;display:flex;justify-content:center;align-items:center;
            color:#fff;font-family:'Segoe UI',sans-serif;padding:20px;}
        .card{background:rgba(255,255,255,0.08);backdrop-filter:blur(15px);
            padding:30px;border-radius:20px;width:100%;max-width:420px;
            box-shadow:0 8px 32px rgba(0,0,0,0.5);border:1px solid rgba(255,255,255,0.1);}
        .logo-area{text-align:center;margin-bottom:15px;}
        .logo-area img{width:65px;}
        h2{text-align:center;color:#00d2ff;margin-bottom:4px;font-size:22px;}
        .sub{text-align:center;color:#aaa;font-size:13px;margin-bottom:20px;}
        .row{display:flex;gap:10px;}
        .row .input-group{flex:1;}
        .input-group{margin-bottom:14px;}
        .input-group label{display:block;margin-bottom:5px;font-size:12px;color:#aaa;}
        .input-group input{width:100%;padding:11px 14px;border-radius:10px;
            border:1px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.05);
            color:#fff;outline:none;font-size:14px;transition:.2s;}
        .input-group input:focus{border-color:#00d2ff;background:rgba(0,210,255,0.05);}
        .btn{width:100%;padding:12px;border-radius:10px;border:none;
            background:linear-gradient(to right,#00d2ff,#3a7bd5);
            color:#fff;font-weight:bold;font-size:15px;cursor:pointer;transition:.3s;}
        .btn:hover{opacity:.9;transform:translateY(-2px);}
        .footer-links{text-align:center;margin-top:15px;font-size:13px;color:#aaa;}
        .footer-links a{color:#00d2ff;text-decoration:none;}
        .msg{padding:10px;border-radius:8px;margin-bottom:15px;text-align:center;font-size:13px;}
        .error{background:rgba(255,0,0,0.15);color:#ff6b6b;border:1px solid #ff6b6b;}
    </style>
</head>
<body>
<div class="card">
    <div class="logo-area"><img src="assets/images/logo.png" alt="Logo"></div>
    <h2>Create Account</h2>
    <p class="sub">Join Gen-Z SQUAD KTG</p>

    <?php if(isset($_GET['error'])): ?>
    <div class="msg error">
        <?php
            $e = $_GET['error'];
            if($e=='empty')         echo "<i class='fa fa-exclamation-circle'></i> Fill in all fields!";
            if($e=='invalid_email') echo "<i class='fa fa-exclamation-circle'></i> Invalid email address!";
            if($e=='exists')        echo "<i class='fa fa-exclamation-circle'></i> Email already registered!";
            if($e=='failed')        echo "<i class='fa fa-exclamation-circle'></i> Something went wrong, retry!";
        ?>
    </div>
    <?php endif; ?>

    <form action="inc/auth_process.php" method="POST">
        <div class="row">
            <div class="input-group">
                <label><i class="fa fa-user"></i> First Name</label>
                <input type="text" name="firstname" placeholder="Usman" required>
            </div>
            <div class="input-group">
                <label><i class="fa fa-user"></i> Last Name</label>
                <input type="text" name="lastname" placeholder="Mannir" required>
            </div>
        </div>
        <div class="input-group">
            <label><i class="fa fa-envelope"></i> Email Address</label>
            <input type="email" name="email" placeholder="example@gmail.com" required>
        </div>
        <div class="input-group">
            <label><i class="fa fa-lock"></i> Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" name="register" class="btn">
            <i class="fa fa-user-plus"></i> Create Account
        </button>
    </form>

    <div class="footer-links">
        Already have an account? <a href="login.php">Login Here</a>
    </div>
</div>
</body>
</html>
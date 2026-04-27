<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gen-Z SQUAD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{background:linear-gradient(135deg,#0f0c29,#302b63,#24243e);
            min-height:100vh;display:flex;justify-content:center;align-items:center;
            color:#fff;font-family:'Segoe UI',sans-serif;padding:20px;}
        .card{background:rgba(255,255,255,0.08);backdrop-filter:blur(15px);
            padding:35px 30px;border-radius:20px;width:100%;max-width:400px;
            box-shadow:0 8px 32px rgba(0,0,0,0.5);border:1px solid rgba(255,255,255,0.1);}
        .logo-area{text-align:center;margin-bottom:15px;}
        .logo-area img{width:75px;}
        h2{text-align:center;color:#00d2ff;margin-bottom:5px;font-size:24px;}
        .sub{text-align:center;color:#aaa;font-size:13px;margin-bottom:25px;}
        .input-group{margin-bottom:15px;}
        .input-group label{display:block;margin-bottom:5px;font-size:12px;color:#aaa;}
        .input-group input{width:100%;padding:12px 14px;border-radius:10px;
            border:1px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.05);
            color:#fff;outline:none;font-size:14px;transition:.2s;}
        .input-group input:focus{border-color:#00d2ff;background:rgba(0,210,255,0.05);}
        .btn{width:100%;padding:13px;border-radius:10px;border:none;
            background:linear-gradient(to right,#00d2ff,#3a7bd5);
            color:#fff;font-weight:bold;font-size:15px;cursor:pointer;transition:.3s;margin-top:5px;}
        .btn:hover{opacity:.9;transform:translateY(-2px);}
        .footer-links{text-align:center;margin-top:18px;font-size:13px;color:#aaa;}
        .footer-links a{color:#00d2ff;text-decoration:none;}
        .msg{padding:10px;border-radius:8px;margin-bottom:15px;text-align:center;font-size:13px;}
        .error{background:rgba(255,0,0,0.15);color:#ff6b6b;border:1px solid #ff6b6b;}
        .divider{text-align:center;color:#555;margin:15px 0;font-size:12px;}
    </style>
</head>
<body>
<div class="card">
    <div class="logo-area"><img src="assets/images/logo.png" alt="Logo"></div>
    <h2>Welcome Back</h2>
    <p class="sub">Gen-Z SQUAD KTG</p>

    <?php if(isset($_GET['error'])): ?>
    <div class="msg error">
        <?php
            $e = $_GET['error'];
            if($e=='banned')     echo "<i class='fa fa-ban'></i> Account an dakaatar da shi (Banned). Tuntuɓi Admin.";
            if($e=='wrong_pass') echo "<i class='fa fa-key'></i> Password ɗinka ba daidai ba ne!";
            if($e=='no_user')    echo "<i class='fa fa-user-slash'></i> Ba mu sami wannan account ɗin ba.";
        ?>
    </div>
    <?php endif; ?>

    <form action="inc/auth_process.php" method="POST">
        <div class="input-group">
            <label><i class="fa fa-envelope"></i> Email Address</label>
            <input type="text" name="phone_email" placeholder="example@gmail.com" required>
        </div>
        <div class="input-group">
            <label><i class="fa fa-lock"></i> Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" name="login" class="btn">
            <i class="fa fa-sign-in-alt"></i> Login
        </button>
    </form>

    <div class="footer-links">
        Don't have an account? <a href="register.php">Register Here</a>
    </div>
</div>
</body>
</html>
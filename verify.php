<?php session_start(); if(!isset($_SESSION['otp'])) { header("Location: register.php"); exit(); } ?>
<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - Gen-Z SQUAD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{background:linear-gradient(135deg,#0f0c29,#302b63,#24243e);
            min-height:100vh;display:flex;justify-content:center;align-items:center;
            color:#fff;font-family:'Segoe UI',sans-serif;padding:20px;}
        .card{background:rgba(255,255,255,0.08);backdrop-filter:blur(15px);
            padding:35px 30px;border-radius:20px;width:100%;max-width:400px;
            box-shadow:0 8px 32px rgba(0,0,0,0.5);border:1px solid rgba(255,255,255,0.1);text-align:center;}
        .icon{font-size:50px;color:#00d2ff;margin-bottom:15px;}
        h2{color:#00d2ff;margin-bottom:8px;}
        .sub{color:#aaa;font-size:13px;margin-bottom:25px;}
        .otp-input{width:100%;padding:15px;font-size:28px;text-align:center;
            border-radius:12px;border:2px solid rgba(255,255,255,0.2);
            background:rgba(255,255,255,0.05);color:#fff;letter-spacing:10px;outline:none;}
        .otp-input:focus{border-color:#00d2ff;}
        .btn{width:100%;padding:13px;border-radius:10px;border:none;
            background:linear-gradient(to right,#00d2ff,#3a7bd5);
            color:#fff;font-weight:bold;font-size:15px;cursor:pointer;margin-top:15px;}
        .msg{padding:10px;border-radius:8px;margin-bottom:15px;font-size:13px;}
        .error{background:rgba(255,0,0,0.15);color:#ff6b6b;border:1px solid #ff6b6b;}
    </style>
</head>
<body>
<div class="card">
    <div class="icon"><i class="fa fa-envelope-open-text"></i></div>
    <h2>Verify Email</h2>
    <p class="sub">An tura lambar OTP zuwa email ɗinka.<br>Shigar da ita a ƙasa.</p>

    <?php if(isset($_GET['error'])): ?>
    <div class="msg error">
        <?php
            $e = $_GET['error'];
            if($e=='wrong_otp') echo "<i class='fa fa-times-circle'></i> Lambar OTP ba daidai ba ne!";
            if($e=='db_fail')   echo "<i class='fa fa-times-circle'></i> Akwai matsala, sake gwadawa!";
        ?>
    </div>
    <?php endif; ?>

    <form action="inc/verify_process.php" method="POST">
        <input type="number" name="otp" class="otp-input" placeholder="000000" maxlength="6" required>
        <button type="submit" name="verify" class="btn">
            <i class="fa fa-check-circle"></i> Tabbatar
        </button>
    </form>
</div>
</body>
</html>
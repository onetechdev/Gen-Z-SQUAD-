<?php
// index.php - Splash screen, then redirect to login/home
?>
<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gen-Z SQUAD KTG</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body,html{width:100%;height:100%;background:#000;overflow:hidden;
            display:flex;justify-content:center;align-items:center;
            font-family:'Segoe UI',sans-serif;}
        #splash{text-align:center;position:relative;}
        .logo-wrapper{position:relative;width:300px;height:200px;display:flex;justify-content:center;align-items:center;}
        .logo-part{position:absolute;width:100px;transition:all 1.5s cubic-bezier(.68,-.55,.27,1.55);}
        #logo-left{left:-300px;opacity:0;}
        #logo-right{right:-300px;opacity:0;}
        #logo-full{width:150px;opacity:0;filter:drop-shadow(0 0 25px rgba(0,210,255,0.8));transition:opacity 1s;}
        .glass-circle{display:none;position:absolute;width:200px;height:200px;
            border:3px solid rgba(0,210,255,0.8);border-radius:50%;
            box-shadow:0 0 30px rgba(0,210,255,0.6),inset 0 0 30px rgba(0,210,255,0.3);
            animation:rotateGlow 4s linear infinite;}
        @keyframes rotateGlow{0%{transform:rotate(0deg);box-shadow:0 0 20px #0df;}100%{transform:rotate(360deg);box-shadow:0 0 50px #0df;}}
        .welcome-text{color:#00d2ff;font-size:22px;font-weight:bold;
            margin-top:20px;display:none;letter-spacing:4px;text-transform:uppercase;}
        .dev-text{color:#666;font-size:13px;position:fixed;bottom:30px;
            width:100%;text-align:center;display:none;animation:fadeInOut 3s infinite;}
        @keyframes fadeInOut{0%,100%{opacity:0;}50%{opacity:1;}}
        .progress{position:fixed;bottom:0;left:0;height:3px;background:linear-gradient(to right,#00d2ff,#3a7bd5);
            width:0%;transition:width 5s linear;}
    </style>
</head>
<body>
<div id="splash">
    <div class="logo-wrapper">
        <img src="assets/images/logo.png" id="logo-left" class="logo-part">
        <img src="assets/images/logo.png" id="logo-right" class="logo-part">
        <img src="assets/images/logo.png" id="logo-full">
        <div class="glass-circle" id="circle"></div>
    </div>
    <div class="welcome-text" id="welcomeMsg">WELCOME TO<br>GEN-Z SQUAD</div>
</div>
<div class="dev-text" id="devBranding">Powered by Onetech Dev</div>
<div class="progress" id="progress"></div>

<script>
window.onload = function() {
    const left    = document.getElementById('logo-left');
    const right   = document.getElementById('logo-right');
    const full    = document.getElementById('logo-full');
    const welcome = document.getElementById('welcomeMsg');
    const circle  = document.getElementById('circle');
    const dev     = document.getElementById('devBranding');
    const prog    = document.getElementById('progress');

    // Step 1: Logos slide in
    setTimeout(() => {
        left.style.left   = '70px'; left.style.opacity  = '1';
        right.style.right = '70px'; right.style.opacity = '1';
    }, 300);

    // Step 2: Logos merge, show center logo
    setTimeout(() => {
        left.style.left   = '75px'; right.style.right = '75px';
        full.style.opacity = '1';
        circle.style.display = 'block';
        dev.style.display = 'block';
    }, 2000);

    // Step 3: Welcome text
    setTimeout(() => { welcome.style.display = 'block'; }, 3000);

    // Step 4: Progress bar
    setTimeout(() => { prog.style.width = '100%'; }, 100);

    // Step 5: Redirect
    setTimeout(() => { window.location.href = 'login.php'; }, 5500);
};
</script>
</body>
</html>
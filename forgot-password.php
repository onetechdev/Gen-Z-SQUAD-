<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <title>Gyarawa - Password</title>
    <style>
        body { background: #0f0c29; color: white; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: rgba(255,255,255,0.1); padding: 30px; border-radius: 15px; width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: none; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #1877f2; border: none; color: white; font-weight: bold; cursor: pointer; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Manta Password?</h2>
        <p>Saka Email dinka domin mu tura maka OTP.</p>
        <form action="send_otp.php" method="POST">
            <input type="email" name="email" placeholder="Saka Email dinka" required>
            <button type="submit" name="reset_request">Tura OTP</button>
        </form>
        <br>
        <a href="login.php" style="color: #00d2ff; text-decoration: none; font-size: 13px;">Koma Login</a>
    </div>
</body>
</html>

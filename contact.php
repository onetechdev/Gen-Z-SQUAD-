<?php if(isset($_GET['status'])): ?>
    <div style="padding: 15px; margin: 15px; border-radius: 10px; text-align: center; font-weight: bold; 
        background: <?php echo ($_GET['status'] == 'success') ? '#25d366' : '#ff4d4d'; ?>; color: white;">
        <?php 
            if($_GET['status'] == 'success') echo "Mun gode! An aika da sakonka nasara.";
            elseif($_GET['status'] == 'empty') echo "Don Allah cike dukkan guraren da ake bukata.";
            elseif($_GET['status'] == 'invalid_email') echo "Email din da ka saka ba daidai ba ne.";
            else echo "An samu matsala wajen aika sako. Sake gwadawa.";
        ?>
    </div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Gen-Z SQUAD</title>
    
    <link rel="stylesheet" href="https://cloudflare.com">
    <link href="https://unpkg.com" rel="stylesheet">

    <style>
   :root { --main-bg: #0f172a; --card-bg: rgba(255, 255, 255, 0.05); --accent: #00d2ff; }
        
        body { 
            font-family: 'Segoe UI', Roboto, sans-serif; 
            background: #111; /* Dark background domin scrolling ya fi kyau */
            color: #eee; 
            line-height: 1.8; 
            margin: 0; 
            padding: 0;
            overflow-x: hidden;
        }

        /* Header*/
    header { margin-top:0px;padding: 0px; position: sticky; top: 0; z-index: 100; background: rgba(17, 17, 17, 0.0); backdrop-filter: blur(3px); }
      
        

        .container { max-width: 900px; margin: auto; padding: 20px; }
        
        .contact-header { margin-top: 40px;
            text-align: center; padding: 2px ; 
            background: #111;
        }

        /* Social Icons Section */
        .social-section { 
            background: #111; padding: 40px 15px; border-radius: 25px; 
            margin: 30px 0; text-align: center; border: 5px solid red; 
        }

        .social-icons { 
            display: flex; justify-content: center; flex-wrap: wrap; 
            gap: 12px; margin-top: 25px; 
        }

        .icon-circle { 
            width: 55px; height: 55px; /* Girman da'irar */
            border-radius: 50%; display: flex; align-items: center; 
            justify-content: center; text-decoration: none; transition: 0.3s; 
            overflow: hidden; border: 1px solid rgba(255,255,255,0.1);
        }

        /* WANNAN SHINE GYARAN HOTON */
        .icon-circle img {
            width: 100%;  /* Hoton zai cika da'irar */
            height: 100%;
            object-fit: cover; /* Zai sa hoton ya fito radau */
        }

        .icon-circle:hover { transform: scale(1.1); }


        /* Grid & Form */
        .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 10px; }
        .info-card { background: #121212; padding: 20px; border-radius: 15px; text-align: center; border: 5px solid orange; }
        .info-card i { font-size: 30px; color: var(--blue); margin-bottom: 10px; }

        .form-section { background: #121212; padding: 30px; border-radius: 20px; border: 5px solid green; }
        input, textarea { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #333; background: #000; color: white; margin-bottom: 15px; box-sizing: border-box; }
        .submit-btn {  margin-top: 0px;width: 100%; padding: 0px; border-radius: 5px; background: var(--blue); border: none; color: white; 
        background:green;font-weight: bold; cursor: pointer; }

        .back-nav { padding: 15px; background: #000; border-bottom: 1px solid #222; }
        .footer { text-align: center; padding: 30px; color: #555; font-size: 12px; }
                /* Developer Section */
        .dev-box { background: black; padding: 0px; border-radius: 50px; text-align: center; margin-top: 30px; border: 5px dashed green; }
        .dev-btn { display: inline-block; margin-top: 0px; padding: 0px; background: #2c3e; color: #fff; text-decoration: none; border-radius: 5px; font-weight: bold; transition: 0.3s; }
        .dev-btn:hover { background: 
        red; transform: translateY(-3px); }
                .logo-area { text-align: center; margin-bottom: 20px; }
        .logo-area img { width: 80px; }
    </style>
</head>
<body>



    <header>       <a href="home.php"   style="text-decoration: none; color: #1877f2; font-size:30px; padding:0px;  margin-top:0px;"> ⬅</a>  <button style="color: white; background: rgba(17, 17, 17, 0.0);   border-radius:50px;font-size:20px;margin-top:¬20px;padding: 1px 4px; border:5px solid green;"> Gen-Z SQUAD</button>
  </header>
<div class="contact-header" data-aos="fade-down"> <div class="logo-area">
        <!-- Zaka iya sa logo1.png dinka anan -->
        <img src="assets/images/logo.png" alt="Logo">
    </div>
    <h1>Tuntube Mu</h1>
    <p>Muna nan kusa da kai</p>
</div>

<div class="container">
    
    <div class="contact-grid">
        <div class="info-card" data-aos="fade-up">
            <i class="fa-solid fa-location-dot"></i>
            <h4>Adireshinmu</h4>
            <p style="font-size:13px; color:#aaa;">GDSS Azare, Bauchi State.</p>
        </div>
        <div class="info-card" data-aos="fade-up" data-aos-delay="100">
            <i class="fa-solid fa-envelope"></i>
            <h4>Email</h4>
            <p style="font-size:13px; color:#aaa;">info@genzsquad.com</p>
        </div>
    </div>

    <!-- Social Media Section -->
    <div class="social-section" data-aos="zoom-in">
     <h3>Sada Zumunci da Mu</h3>
        <div class="social-icons">
            <a href="tel:+2348127051112" class="icon-circle call"><img src="assets/images/call.png"></a>
            <a href="https://www.facebook.com/profile.php?id=61565261292309" class="icon-circle fb"><img src="assets/images/facebook.png"></a>
            <a href="https://www.instagram.com/onetechdev?igsh=MXk2cGluM3hkYWs1" class="icon-circle ig"><img src="assets/images/instagram.png"></a>
            <a href="https://wa.me/2348127051112"  class="icon-circle wa"><img src="assets/images/whatsapp.png"></a>
            <a href="tiktok.com/@onetechdev" class="icon-circle tk"><img src="assets/images/tiktok.png"></a>
            <a href="https://www.youtube.com/@onetechdev" class="icon-circle yt"><img src="assets/images/youtube.png"></a>
            <a href="https://x.com/usmanmannir137" class="icon-circle tw"><img src="assets/images/x.png"></a>   
            <a href="mailto:usmanmannir171@gmail.com" class="icon-circle gmail"><img src="assets/images/gmail.png"></a>
        </div>
    </div>

    <!-- Form Section -->
    <div class="form-section" data-aos="fade-up">
        <form action="inludes/contact_handler.php" method="POST">
            <input type="text" name="name" placeholder="Sunanka" required>
            <input type="email" name="email" placeholder="Email" required>
            <textarea name="message" rows="4" placeholder="Rubuta sako..." required></textarea>
            <button type="submit" class="submit-btn">send</button>
        </form>
    </div>
        <!-- Developer Section -->
        <div class="dev-box">
            <h3 > For Advice Contact Developer</h3>
            
            <a href="http://onetech-portfolio-dev.page.gd" target="_blank" class="dev-btn">
                <i class="fa fa-code"></i> Click Here👌
            </a>
        </div>
</div>

  <div class="footer">
        &copy; <?php echo date('Y'); ?> GDSS Azare 2025 student. All rights reserved.<br>
        Powered By Onetech Dev
    </div>

<script src="https://unpkg.com"></script>
<script>AOS.init({ duration: 800 });</script>

</body>
</html>

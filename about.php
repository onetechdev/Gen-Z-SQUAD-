<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Gen-Z SQUAD</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cloudflare.com">
    <!-- AOS Animation Library -->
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

        /* Back Button */
       header { margin-top:0px;padding: 0px; position: sticky; top: 0; z-index: 100; background: rgba(17, 17, 17, 0.0); backdrop-filter: blur(3px); }
      
        
        /* Hero Section */
        .hero { 
            text-align: center;
            padding: 0px; border:5px solid green ;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://unsplash.com');
            background-size: cover;
            background-position: center;
            border-radius: 25px;
            margin-bottom: 0px;
        }
    .hero:hover{background:gold; border:5px solid red ;  }  .hero h1 { font-size: 3rem; color: var(--accent); margin: 0; text-transform: uppercase; letter-spacing: 3px; }
        .hero p { font-size: 1.2rem; color: #ccc; }

        /* Content Sections */
        .container { max-width: 800px; margin: auto; padding: 20px; }
        
        .section-card { 
            background: var(--card-bg); 
            padding: 40px; 
            border-radius: 20px; 
            border-left: 5px solid var(--accent);
            margin-bottom: 40px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
 .section-card:hover{ background:#f34;
   border-left: 5px solid green;
 }
        h2, h3 { color: var(--accent); }
        
        .feature-list { list-style: none; padding: 0; }
        .feature-list li { margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .feature-list i { color: #2ecc71; }

        /* Developer Button */
        .dev-section {
          border: 5px solid orange;
          border-radius: 50px;
          text-align: center; padding: 20px 20px; background: #0a0a0a; border-radius: 30px solid green;   margin-top: 50px; }
     .dev-section:hover{border: 5px solid red; background:#23f4; }
     .dev-btn { 
            display: inline-block; 
            background: linear-gradient(135deg, #1877f2, #00d2ff); 
            color: #fff; 
            padding: 18px 40px; 
            border-radius: 50px; 
            text-decoration: none; 
            font-weight: bold; 
            transition: 0.4s; 
            box-shadow: 0 5px 20px rgba(24, 119, 242, 0.4);
        }
        .dev-btn:hover { transform: translateY(-5px); box-shadow: 0 0px 0px rgba(24, 119, 242, 0.6);background:green; }
    .logo-area { text-align: center; margin-bottom: 20px; }
        .logo-area img { width: 80px; }
        h2 { text-align: center; color: #1877f2; margin-bottom: 10px; }
        .footer { text-align: center; padding: 40px; color: #666; font-size: 13px; margin-top: 50px; }
    </style>
</head>
<body>

  <header>       <a href="home.php"   style="text-decoration: none; color: #1877f2; font-size:30px; padding:0px;  margin-top:0px;"> ⬅</a>  <button style="color: white; background: rgba(17, 17, 17, 0.0);   border-radius:50px;font-size:20px;margin-top:¬20px;padding: 1px 4px; border:5px solid green;"> Gen-Z SQUAD</button>
  </header>

  

    <div class="hero" data-aos="zoom-in">         <div class="logo-area">
        <!-- Zaka iya sa logo1.png dinka anan -->
        <img src="assets/images/logo.png" alt="Logo"></div>
        <h1>Gen-Z SQUAD</h1>
        
    </div>

    <div class="container">
        
        <!-- Sashe na 1: Manufarmu -->
        <div class="section-card" data-aos="fade-up">
            <h2><i class="fa fa-bullseye"></i> Manufarmu</h2>
            <p>An samar da wannan dandalin ne domin sada zumunci tsakanin dalibai (na yanzu da na da) na makarantar GDSS Azare. Babban burinmu shine mu samar da guri guda inda mambobi zasu rika taimakon juna, raba ilimi, da kuma tattauna hanyoyin da zamu cigaba da makarantarmu da kuma yankinmu baki daya.</p>
        </div>

        <!-- Sashe na 2: Me Zaka Iya Yi Anan? -->
        <div class="section-card" data-aos="fade-right">
            <h2><i class="fa fa-layer-group"></i> Abubuwan Da Wannan Tsarin Ke Ba Ku</h2>
            <ul class="feature-list">
                <li><i class="fa fa-check-circle"></i> Tattaunawa tsakanin tsofaffin dalibai da dalibai na yanzu.</li>
                <li><i class="fa fa-check-circle"></i> Samun labarai da sanarwa game da makaranta.</li>
                <li><i class="fa fa-check-circle"></i> Musayar ilimi da kwarewa a fannoni daban-daban.</li>
                <li><i class="fa fa-check-circle"></i> Taimaka wa juna wajen neman guraben karatu da aiki.</li>
            </ul>
        </div>

        <!-- Sashe na 3: Tarihi -->
        <div class="section-card" data-aos="fade-left">
            <h2><i class="fa fa-history"></i> Takaitaccen Tarihi</h2>
            <p>GDSS Azare tana daya daga cikin makarantun da suka dade suna bada gudunmawa wajen gina rayuwar matasa a jihar Bauchi. Wannan website din karkashin inuwar <strong>GDSS Azare Group</strong> an kirkireshi ne domin kiyaye wannan tarihin da kuma gina kyakkyawar makoma ga daliban gobe.</p>
        </div>

        <!-- Sashe na 4: Developer -->
        <div class="dev-section" data-aos="fade-up">
            <h3>Tuntubi Wanda Ya Gina Wannan Tsarin</h3>
            <p>Muna samar da ingantattun Apps da Websites na zamani domin kasuwanci,Asibiti,kungiyoyi Ko manhajoji<br>kamar:<br>social meadia platform <br> mining App <br> Reward system <br>AI chat bot<br>VTU App <br>Da Dai Sauransu Muna Nan A kodayaushe Muna sauraronku.</p>
            <a href="https://wa.me.+2348127051112" class="dev-btn">
                <i class="fa fa-whatsapp"></i> Chat with Developer
            </a>            <br><b> &copy;  Onetech Dev</b>
        </div>

    </div>

    <div class="footer">
        &copy; <?php echo date('Y'); ?> GDSS Azare 2025 student. All rights reserved.<br>
        Designed By Onetech Dev
    </div>

    <!-- AOS JS for Animations -->
    <script src="https://unpkg.com"></script>
    <script>
        AOS.init({
            duration: 1000, // Tsawon lokacin animation (1 second)
            once: false,    // Idan kana son ya rika yi duk lokacin da ka yi scroll
            mirror: true    // Zai sake yi idan ka koma sama
        });
    </script>
</body>
</html>

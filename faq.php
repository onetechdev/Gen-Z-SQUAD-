<!DOCTYPE html>
<html lang="ha">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Gen-SQUAD </title>
    <link rel="stylesheet" href="https://cloudflare.com">
    <link href="https://unpkg.com" rel="stylesheet">
    <style>
        :root { --primary: green; --bg: #050505; --card: #121212; --accent: #00d2ff; }
        body { background: var(--bg); color: #ddd; font-family: 'Segoe UI', sans-serif; line-height: 1.8; margin: 0; padding: 0; }
        
        .container { max-width: 850px; margin: auto; padding: 40px 20px; }
        .faq-header { text-align: center; padding: 60px 20px; background: linear-gradient(to bottom, #111, #050505); }
        .faq-header h1 { color: var(--accent); font-size: 25px; text-transform: uppercase;  padding:0px;  border-radius: 25px; border: 5px solid green; }
        
        .faq-section { margin-bottom: 50px; }
        .faq-section h2 { color: var(--primary); border-bottom: 2px solid #222; padding-bottom: 10px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }

        .faq-item { 
            background: var(--card); 
            border-radius: 15px; 
            margin-bottom: 15px; 
            padding: 25px; 
            border: 5px solid orange; 
            transition: 0.3s;
        }
        .faq-item:hover { border-color: var(--primary); transform: translateY(-5px); }
        .faq-item h3 { color: red; font-size: 18px; margin-top: 0; }
        .faq-item p { color: #aaa; font-size: 15px; margin-bottom: 0; text-align: justify; }

        .back-nav { position: sticky; top: 0; background: rgba(0,0,0,0.9); backdrop-filter: blur(10px); padding: 15px 25px; z-index: 1000; border-bottom: 1px solid #222; }
        .back-nav a { color: var(--accent); text-decoration: none; font-weight: bold; }

        .footer { text-align: center; padding: 40px; color: #555; font-size: 13px; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #111; }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }
    </style>
</head>
<body>

<div class="back-nav">
  <a href="home.php" style="float: left; text-decoration: none; color: black; font-size:3px;"><i class="fa fa-arrow-left"></i>. </a>
</div>

<div class="faq-header" data-aos="zoom-in">
    <h1>Tambayoyi da Amsoshi (FAQ)</h1>
    <p>Komai kake son sani game da dandalin Gen-Z SQUAD</p>
</div>

<div class="container">
    
    <!-- SASHE NA 1: AKANT DA RAJISTA -->
    <div class="faq-section">
        <h2 data-aos="fade-right"><i class="fa fa-user-plus"></i> Akant da Rajista</h2>
        
        <div class="faq-item" data-aos="fade-up">
            <h3>Ta yaya zan iya bude akant?</h3>
            <p>Don bude akant, ziyarci shafin 'Sign Up', ka cike sunanka, email, da kuma password. Bayan ka tura, za mu tura maka sakon tantancewa domin tabbatar da lamba ko email dinka.</p>
        </div>

        <div class="faq-item" data-aos="fade-up">
            <h3>Na mance password dina, me zan yi?</h3>
            <p>Idan ka mance password, danna 'Forgot Password' a shafin login. Za mu tura maka link na musamman ta email dinka domin ka samar da sabon password cikin sauki.</p>
        </div>

        <div class="faq-item" data-aos="fade-up">
            <h3>Shin zan iya canza sunana bayan na yi rajista?</h3>
            <p>Kwarai kuwa. Zaka iya shiga sashin 'Edit Profile' domin canza sunanka, hoton profile, ko kuma bayanan da suka shafi inda kake zama ko sana'arka.</p>
        </div>
    </div>

    <!-- SASHE NA 2: TSARO DA SIRRI -->
    <div class="faq-section">
        <h2 data-aos="fade-right"><i class="fa fa-shield-halved"></i> Tsaro da Sirri</h2>
        
        <div class="faq-item" data-aos="fade-up">
            <h3>Shin bayanai na suna da kariya?</h3>
            <p>Kwarai kuwa. Muna amfani da tsarin 'End-to-End Encryption' wajen adana bayanan sirri. Babu wani bare da zai iya ganin sakonninka ko bayanan ka na sirri ba tare da izininka ba.</p>
        </div>

        <div class="faq-item" data-aos="fade-up">
            <h3>Ta yaya zan iya toshe (block) wani user?</h3>
            <p>Idan wani yana takura maka, zaka iya shiga profile din mutumin ka danna digon guda uku (options), sannan ka zabi 'Block User'. Hakan zai sa ba zai iya ganinka ko tura maka sako ba.</p>
        </div>
        
        <div class="faq-item" data-aos="fade-up">
            <h3>Me zan yi idan na ga post mai ban tsoro ko batanci?</h3>
            <p>Muna da tsarin 'Report'. Danna alamar tuta (flag) a jikin post din domin sanar da Moderator. Za mu bincika post din nan take mu dauki mataki.</p>
        </div>
    </div>

    <!-- SASHE NA 3: YIN POST DA CHATTING -->
    <div class="faq-section">
        <h2 data-aos="fade-right"><i class="fa fa-comments"></i> Yin Post da Chatting</h2>
        
        <div class="faq-item" data-aos="fade-up">
            <h3>Ta yaya zan dora hoto ko video?</h3>
            <p>A shafin 'Home Feed', zaka ga alamar hoto da video a kasan akwatin rubutu. Danna alamar, zabi file din da kake so daga wayarka, sannan ka danna 'Post'.</p>
        </div>

        <div class="faq-item" data-aos="fade-up">
            <h3>Me yasa ba zan iya goge comment dina ba?</h3>
            <p>Zaka iya goge comment dinka a kowane lokaci. Kawai ka danna comment din na tsawon sakan biyu, zabi 'Delete' zai bayyana. Idan bai fito ba, tabbatar kana amfani da sabon version na browser dinka.</p>
        </div>
    </div>

    <!-- SASHE NA 4: DOKOKI DA KAI-KAI -->
    <div class="faq-section">
        <h2 data-aos="fade-right"><i class="fa fa-gavel"></i> Dokokin Makaranta</h2>
        
        <div class="faq-item" data-aos="fade-up">
            <h3>Shin kowa zai iya shiga dandalin?</h3>
            <p>Wannan dandalin an samar da shi ne musamman ga dalibai, tsofaffin dalibai, da ma'aikatan GDSS Azare. Muna tantance mambobi sosai domin kiyaye mutuncin makarantar.</p>
        </div>

        <div class="faq-item" data-aos="fade-up">
            <h3>Wane irin maganganu ne aka haramta?</h3>
            <p>An haramta kalaman kiyayya, batsa, tattaunawar siyasa mai kawo rarraba, ko kuma tallata kayayyakin da ba su da alaka da ci gaban mambobinmu.</p>
        </div>
    </div>

    <!-- SASHE NA 5: TUNTUBA -->
    <div class="faq-section" data-aos="fade-up">
        <h2 data-aos="fade-right"><i class="fa fa-headset"></i> Taimako</h2>
        <div class="faq-item">
            <h3>Ina da wata tambaya da ba a amsa ba a nan?</h3>
            <p>Idan kana da wata bukata ta musamman, zaka iya tuntubar Admin kai tsaye ta hanyar sashin 'Contact Us' ko kuma ka tura sako zuwa <em>support@genzsquad.com</em>.</p>
            <a href="faq-contact.php" style="color: red; background:green;font-size:30px; border-radius:25px;" ><i class="fa fa-arrow-left"></i>Contact Us</a>
        </div>
    </div>

</div>

  <div class="footer">
        &copy; <?php echo date('Y'); ?> GDSS Azare 2025 student. All rights reserved.<br>
        Powered By Onetech Dev
    </div>
<script src="https://unpkg.com"></script>
<script>
    AOS.init({ duration: 1000, once: false });
</script>

</body>
</html>

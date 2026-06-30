<?php
$page_title       = "About Us";
$page_description = "Learn about Emoji Kitchen, the fun emoji mixing tool that lets you combine two emojis to create unique custom stickers using Gboard or Google Search.";
$current_year     = date('Y');
$settings         = [];

$cms_config = "/home/jennymo1/emoji-kitchen.net/public_html/login-system/config.php";
if(file_exists($cms_config)){
    include $cms_config;
    $settings = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
}

function is_active($page) {
    $current = basename($_SERVER['PHP_SELF']);
    return ($current === $page) ? 'nav-active' : '';
}

$meta_title       = "About Us";
$meta_description = "Learn about Emoji Kitchen, the fun emoji mixing tool that lets you combine two emojis to create unique custom stickers using Gboard or Google Search.";
$robots           = "noindex, follow";
$canonical_url    = "https://emoji-kitchen.net/about-us/";
$og_title         = "About Us";
$og_description   = "Learn about Emoji Kitchen, the fun emoji mixing tool that lets you combine two emojis to create unique custom stickers using Gboard or Google Search.";
$og_image         = "https://emoji-kitchen.net/login-system/uploads/about-us.webp";

$favicon    = !empty($settings['favicon']) ? "https://emoji-kitchen.net/login-system/" . $settings['favicon'] : "https://emoji-kitchen.net/logo.png";
$logo       = !empty($settings['logo'])    ? "https://emoji-kitchen.net/login-system/" . $settings['logo']    : "";
$site_title = $settings['site_title'] ?? $page_title;
$about_image1 = "https://emoji-kitchen.net/login-system/uploads/about.webp";
$about_image2 = "https://emoji-kitchen.net/login-system/uploads/our-vision.webp";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($meta_title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($meta_description) ?>">
  <meta name="robots" content="<?= htmlspecialchars($robots) ?>">
  <link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>">
  <meta name="author" content="Emoji Kitchen">
  <meta name="theme-color" content="#3b82f6">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Emoji Kitchen">
  <meta property="og:url" content="<?= htmlspecialchars($canonical_url) ?>">
  <meta property="og:title" content="<?= htmlspecialchars($og_title) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($og_description) ?>">
  <meta property="og:image" content="<?= htmlspecialchars($og_image) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($og_title) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($og_description) ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars($og_image) ?>">
  <link rel="icon" href="<?= htmlspecialchars($favicon) ?>" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://emoji-kitchen.net/style.css">
  <style>
    .footer { background: var(--primary, black); color: #fff; padding: 20px; font-size: 14px; }
    .footer p { margin: 0; color: #fff; text-align: center; }
    .kitchen-info { padding: 16px 20px; }
    .emoji-section { padding: 24px 20px; }
    .info-container, .emoji-content { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
    .info-container p, .info-container ul, .emoji-content p { text-align: justify; margin-bottom: 6px; }
    .info-container h2 { margin-bottom: 8px; margin-top: 0; }
    .info-container ul { margin-top: 4px; margin-bottom: 6px; }
    @media (max-width: 768px) {
      .kitchen-info { padding: 12px 16px; }
      .emoji-section { padding: 16px 16px; }
      .info-container, .emoji-content { padding: 0 12px; }
    }
    @media (max-width: 480px) {
      .kitchen-info { padding: 10px 10px; }
      .emoji-section { padding: 14px 10px; }
      .info-container, .emoji-content { padding: 0 8px; }
    }
    .content-image {
  width: 100%;
  max-width: 1280px;
  height: 720px;
  object-fit: cover;
  border-radius: 16px;
  margin: 10px auto;
  display: block;
  box-shadow: 0 6px 24px rgba(0,0,0,0.12);
}
@media (max-width: 768px) {
  .content-image { height: 400px; border-radius: 10px; }
}
@media (max-width: 480px) {
  .content-image { height: 200px; border-radius: 8px; }
}
  </style>
</head>
<body>
  <header id="mainHeader">
    <div class="header-container">
      <div class="logo">
        <?php if(!empty($logo)): ?>
        <img src="<?= htmlspecialchars($logo) ?>" alt="Emoji Kitchen" style="height:40px;">
        <?php else: ?>
        <span><?= htmlspecialchars($site_title) ?></span>
        <img src="https://emoji-kitchen.net/logo.png" alt="Emoji Kitchen" onerror="this.style.display='none'">
        <?php endif; ?>
      </div>
      <div class="menu-toggle" id="menuToggle">☰</div>
      <nav class="nav" id="navMenu">
        <ul>
          <li><a href="https://emoji-kitchen.net/">Home</a></li>
          <li><a href="https://emoji-kitchen.net/emoji-combinations/">Kitchen Combos</a></li>
          <li><a href="https://emoji-kitchen.net/stranger-things-emoji/">Stranger Things</a></li>
          <li><a href="https://emoji-kitchen.net/blog/">Blog</a></li>
          <li>
              <div class="language-dropdown">
              <select id="legalSelect" 
      style="background:#000; color:#fff; border:1px solid #fff;  padding:4px 8px; border-radius:4px; cursor:pointer; font-size:15px;"
      onchange="if(this.value) window.location.href=this.value; this.selectedIndex=0;">
                <option value="" style="background:#000; color:#fff;">Privacy Policy</option>
                <option value="https://emoji-kitchen.net/about-us/" style="background:#000; color:#fff;">About Us</option>
                <option value="https://emoji-kitchen.net/contact-us/" style="background:#000; color:#fff;">Contact Us</option>
                <option value="https://emoji-kitchen.net/privacy-policy/" style="background:#000; color:#fff;">Privacy Policy</option>
                <option value="https://emoji-kitchen.net/disclaimer/" style="background:#000; color:#fff;">Disclaimer</option>
             </select>
             </div>
        </li>
          <li>
            <div class="language-dropdown">
              <select id="languageSelect">
                <option value="en">English</option>
                <option value="ur">Urdu</option>
                <option value="ar">Arabic</option>
                <option value="hi">Hindi</option>
              </select>
            </div>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="emoji-section">
      <div class="emoji-content">
        <h1>About Us</h1>
        <p>At <a href="https://emoji-kitchen.net/">emoji-kitchen.net</a>, we are your go-to emoji buffet, serving up the wildest, coolest, and most expressive emojis, symbols, and icons you can find. Our mission? To make sure your digital conversations are never boring again. Whether you want to add some style, show your mood, or just drop the perfect reaction, we have got you covered with the biggest and best emoji collection on the web.</p>
        <p>So why settle for the same old emojis when you can mix, match, and express yourself like never before? Let's get creative!</p>
        <?php if(!empty($about_image1)): ?>
<img src="<?= htmlspecialchars($about_image1) ?>"
     alt="About Emoji Kitchen"
     class="content-image"
     loading="lazy"
     width="1280" height="720">
<?php endif; ?>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>How It All Began</h2>
        <p>It all started with a lightbulb moment. We noticed people were on a never-ending emoji hunt where they were trying to find that one perfect icon to match their moods, crazy thoughts, and over-the-top ideas. We can feel frustration when we want to send an emoji, but none of them truly match what's in our head.</p>
        <p>That's when we thought, "Why not let people create their own emojis?" And just like that, emoji-kitchen.net was born. We built a fun, creative, and game-changing tool where you can mix, match, and design emojis that actually reflect YOU.</p>
        <p>With a burst of creativity, we have cooked up a tool that puts the wildest, wackiest, and most expressive emojis right at your fingertips. No more boring, overused emojis here; you get to mix, match, and create something totally unique. So roll up your sleeves and start stirring up some emoji masterpieces.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>How To Use Our Tool</h2>
        <p>Using our <a href="https://emoji-kitchen.net/">emoji-kitchen.net</a> is as easy as flipping a switch. Just look for the two boxes, pick any two emojis that catch your eye, and bam! A brand-new emoji mashup will appear.</p>
        <p>Hit the big blue dice button, and our tool will randomly whip up an emoji for you. Keep clicking until you find the wow image. The best part? It works on any device: Android, iPhone, you name it. Just create your perfect emoji, tap the copy button, and paste it anywhere to spread the fun.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>What's Our Mission?</h2>
        <p>Our mission is simple: We are here to make sure you have got the latest emojis from Google to express yourself in the most accurate, fun, and creative ways possible. Whether you are chatting, posting on social media, or just having fun, we want to help you say exactly what you mean without words.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Our Vision</h2>
        <p>At Emoji Kitchen, we are on a mission to shake up digital communication. We want to fill your conversations with a ton of new symbols and emojis so you can express every single emotion with style.</p>
        <p>We are working hard to be the #1 spot on Google, where you can find all the coolest and most unique emojis, images, and symbols to shape your emotions and feelings perfectly.</p>
        <?php if(!empty($about_image2)): ?>
<img src="<?= htmlspecialchars($about_image2) ?>"
     alt="Emoji Kitchen Vision"
     class="content-image"
     loading="lazy"
     width="1280" height="720">
<?php endif; ?>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Where Can You Find Us?</h2>
        <p>Aside from browsing through our website, you can catch us on the following social platforms:</p>
        <ul>
          <li><strong>Facebook</strong> – Follow us to like &amp; share our posts.</li>
          <li><strong>Instagram</strong> – Join us for all the behind-the-scenes fun.</li>
          <li><strong>Twitter</strong> – Tweet &amp; stay updated with us in real-time.</li>
          <li><strong>Pinterest</strong> – Pin your favorite emoji creations with us.</li>
          <li><strong>LinkedIn</strong> – Let's get professional but still have fun.</li>
        </ul>
        <p>Come follow us and never miss a beat.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Why Choose Us?</h2>
        <ul>
          <li><strong>Emoji Wonderland:</strong> Thousands of images to express your feelings.</li>
          <li><strong>Super Easy to Use:</strong> Our interface is low-key and simple.</li>
          <li><strong>Always On Trend:</strong> Constantly updating our emoji collection.</li>
          <li><strong>Instant Magic:</strong> Lightning fast — new emoji creation in seconds.</li>
        </ul>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>How Can You Contact Us</h2>
        <p>Got questions? Shoot us an email and we will get back to you as soon as possible.</p>
        <p>📧 <a href="mailto:emojikitchencombo@gmail.com" style="color:#3b82f6;">emojikitchencombo@gmail.com</a></p>
        <p>🌐 <a href="https://emoji-kitchen.net/" style="color:#3b82f6;">https://emoji-kitchen.net/</a></p>
      </div>
    </section>
  </main>

  <footer class="footer">
  <div style="max-width:1100px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding:0 20px;">
    <p style="margin:0;">
      &copy; <?= $current_year ?> <?= htmlspecialchars($site_title) ?>. All Rights Reserved
    </p>
    <div>
      <a href="https://emoji-kitchen.net/privacy-policy/" style="color:#fff; margin:0 10px;">Privacy Policy</a>
      <a href="https://emoji-kitchen.net/disclaimer/" style="color:#fff; margin:0 10px;">Disclaimer</a>
    </div>
    <div>
      <a href="https://www.facebook.com/emojikitchens/" target="_blank" rel="noopener" style="color:#fff; margin:0 8px; font-size:20px;"><i class="fa-brands fa-facebook"></i></a>
      <a href="https://x.com/EmojiKitchens" target="_blank" rel="noopener" style="color:#fff; margin:0 8px; font-size:20px;"><i class="fa-brands fa-x-twitter"></i></a>
      <a href="https://www.linkedin.com/in/emoji-kitchens" target="_blank" rel="noopener" style="color:#fff; margin:0 8px; font-size:20px;"><i class="fa-brands fa-linkedin"></i></a>
    </div>
  </div>
</footer>

  <script>
    const menuToggle = document.getElementById("menuToggle");
    const navMenu = document.getElementById("navMenu");
    menuToggle.addEventListener("click", () => { navMenu.classList.toggle("active"); });

    function googleTranslateElementInit() {
      new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
    }

    const languageSelect = document.getElementById("languageSelect");
    languageSelect.addEventListener("change", function () {
      const lang = this.value;
      const interval = setInterval(() => {
        const googleSelect = document.querySelector(".goog-te-combo");
        if (googleSelect) { googleSelect.value = lang; googleSelect.dispatchEvent(new Event("change")); clearInterval(interval); }
      }, 500);
    });
  </script>

  <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>
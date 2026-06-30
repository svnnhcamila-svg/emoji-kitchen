<?php
$page_title       = "Privacy Policy";
$page_description = "Read the Privacy Policy of Emoji Kitchen to understand how we collect, use, and protect your information.";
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

$robots        = "noindex, follow";
$canonical_url = "https://emoji-kitchen.net/privacy-policy/";
$og_image      = $settings['og_image'] ?? "https://emoji-kitchen.net/emoji.webp";
$favicon       = !empty($settings['favicon']) ? "https://emoji-kitchen.net/login-system/" . $settings['favicon'] : "https://emoji-kitchen.net/logo.png";
$logo          = !empty($settings['logo'])    ? "https://emoji-kitchen.net/login-system/" . $settings['logo']    : "";
$site_title    = $settings['site_title'] ?? "Emoji Kitchen";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title) ?> - Emoji Kitchen</title>
  <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
  <meta name="robots" content="<?= htmlspecialchars($robots) ?>">
  <link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>">
  <meta name="author" content="Emoji Kitchen">
  <meta name="theme-color" content="#3b82f6">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Emoji Kitchen">
  <meta property="og:url" content="<?= htmlspecialchars($canonical_url) ?>">
  <meta property="og:title" content="Privacy Policy - Emoji Kitchen">
  <meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
  <meta property="og:image" content="<?= htmlspecialchars($og_image) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Privacy Policy - Emoji Kitchen">
  <meta name="twitter:description" content="<?= htmlspecialchars($page_description) ?>">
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
    .info-container a { color: #3b82f6; text-decoration: none; }
    .info-container a:hover { text-decoration: underline; }
    .last-updated { font-size: 13px; color: #888; margin-bottom: 8px; display: block; }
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
                              <!-- Legal Pages - Select Dropdown -->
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
        <h1>Privacy Policy</h1>
        <span class="last-updated">Last Updated: May 25, 2026</span>
        <p>Welcome to Emoji Kitchen. Your privacy is important to us. This Privacy Policy explains how we collect, use, and protect your information when you use our website.</p>
        <p>By using our website, you agree to the terms outlined in this Privacy Policy.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Information We Collect</h2>
        <p>We may collect limited information when you visit our website, including:</p>
        <ul>
          <li>Browser type and device information</li>
          <li>IP address</li>
          <li>Pages visited</li>
          <li>Time spent on pages</li>
          <li>Cookies and usage data</li>
        </ul>
        <p>We do not collect personally identifiable information unless you voluntarily contact us through email.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Cookies</h2>
        <p>Our website may use cookies to improve user experience and analyze website traffic. Cookies help us:</p>
        <ul>
          <li>Understand visitor behavior</li>
          <li>Improve website performance</li>
          <li>Provide personalized content and advertisements</li>
        </ul>
        <p>You can disable cookies through your browser settings at any time.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Google AdSense &amp; Third-Party Advertising</h2>
        <p>We may use third-party advertising services such as Google AdSense to display ads on our website. Google and its partners may use cookies to:</p>
        <ul>
          <li>Serve personalized ads</li>
          <li>Measure ad performance</li>
          <li>Improve advertising experience</li>
        </ul>
        <p>Google may use the DoubleClick cookie to show ads based on users' previous visits to this and other websites.</p>
        <p>You can learn more about how Google uses data here: <a href="https://policies.google.com/technologies/partner-sites" target="_blank" rel="noopener">How Google Uses Information From Sites or Apps</a></p>
        <p>Users can opt out of personalized advertising by visiting: <a href="https://adssettings.google.com" target="_blank" rel="noopener">Google Ads Settings</a></p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Third-Party Services</h2>
        <p>We may use third-party tools and services including:</p>
        <ul>
          <li>Google Analytics</li>
          <li>Advertising partners</li>
          <li>Social media integrations</li>
        </ul>
        <p>These services may collect information according to their own privacy policies.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>External Links</h2>
        <p>Our website may contain links to external websites. We are not responsible for the privacy practices or content of third-party sites. Please review their privacy policies separately.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Children's Privacy</h2>
        <p>Our website is not directed toward children under the age of 13. We do not knowingly collect personal information from children. If you believe a child has provided personal information, please contact us immediately.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Data Security</h2>
        <p>We take reasonable steps to protect user information from unauthorized access, misuse, or disclosure. However, no method of online transmission or storage is completely secure.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Copyright &amp; Disclaimer</h2>
        <p>Emoji Kitchen is an independent informational and entertainment website and is not officially affiliated with or endorsed by Google. Google, Gboard, and related trademarks belong to their respective owners.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Changes to This Privacy Policy</h2>
        <p>We may update this Privacy Policy from time to time. Any updates will be posted on this page with a revised "Last Updated" date.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Contact Us</h2>
        <p>If you have any questions regarding this Privacy Policy, you can contact us at:</p>
        <p>📧 <a href="mailto:emojikitchencombo@gmail.com">emojikitchencombo@gmail.com</a></p>
        <p>🌐 <a href="https://emoji-kitchen.net/">https://emoji-kitchen.net/</a></p>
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
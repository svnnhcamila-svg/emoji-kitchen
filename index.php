<?php
$page_title = "Emoji Kitchen - Cook Custom Emojis With Gboard or Google Search";
$page_description = "Spice up your chats with Emoji Kitchen. Mix thousands of emojis to create personalized combos that make your messages stand out. Let the creativity flow!";
$current_year = date('Y');
$settings = [];

// CMS se settings fetch karo
$cms_config = "/home/jennymo1/emoji-kitchen.net/public_html/login-system/config.php";
if(file_exists($cms_config)){
    include $cms_config;
    $settings = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
    $page_title       = $settings['site_title'] ?? $page_title;
    $page_description = $settings['site_description'] ?? $page_description;
    $posts = $conn->query("SELECT * FROM posts WHERE status='published' ORDER BY id DESC LIMIT 3");
} else {
    $posts = null;
}

function is_active($page) {
    $current = basename($_SERVER['PHP_SELF']);
    return ($current === $page) ? 'nav-active' : '';
}

$meta_title       = !empty($settings['meta_title'])       ? $settings['meta_title']       : $page_title;
$meta_description = !empty($settings['meta_description']) ? $settings['meta_description'] : $page_description;

$canonical_url    = $settings['canonical_url']    ?? "https://emoji-kitchen.net/";
$og_title         = $settings['og_title']         ?? "Emoji Kitchen - Cook Custom Emojis With Gboard or Google Search";
$og_description   = $settings['og_description']   ?? "Spice up your chats with Emoji Kitchen. Mix thousands of emojis to create personalized combos that make your messages stand out. Let the creativity flow!";
$og_image         = $settings['og_image']         ?? "https://emoji-kitchen.net/emoji.webp";
$robots           = $settings['robots']           ?? "index, follow";
$favicon = !empty($settings['favicon']) ? "login-system/" . $settings['favicon'] : "logo.png";
$logo    = !empty($settings['logo'])    ? "login-system/" . $settings['logo']    : "";

// ===== DASHBOARD SE IMAGES =====
$feature_image = $settings['feature_image'] ?? "";
if(!empty($feature_image)){
    $og_image = "https://emoji-kitchen.net/login-system/uploads/" . $feature_image;
}

$home_image1 = "https://emoji-kitchen.net/login-system/uploads/Emoji-Kitchen.webp";
$home_image2 = "https://emoji-kitchen.net/login-system/uploads/Emoji-combos.webp";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="google-site-verification" content="acjaxBNHAOIt5Vbi4CNvMuPDH-X8-QMLCAE-f4doQg0" />

  <title><?= htmlspecialchars($meta_title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($meta_description) ?>">
  <meta name="robots"      content="<?= htmlspecialchars($robots) ?>">
  <link rel="canonical"    href="<?= htmlspecialchars($canonical_url) ?>">
  <meta name="author"      content="Emoji Kitchen">
  <meta name="theme-color" content="#3b82f6">

  <meta property="og:type"        content="website">
  <meta property="og:site_name"   content="Emoji Kitchen">
  <meta property="og:url"         content="<?= htmlspecialchars($canonical_url) ?>">
  <meta property="og:title"       content="<?= htmlspecialchars($og_title) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($og_description) ?>">
  <meta property="og:image"       content="<?= htmlspecialchars($og_image) ?>">
  <meta property="og:image:width"  content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale"      content="en_US">

  <meta name="twitter:card"        content="summary_large_image">
  <meta name="twitter:site"        content="@EmojiKitchen">
  <meta name="twitter:title"       content="<?= htmlspecialchars($og_title) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($og_description) ?>">
  <meta name="twitter:image"       content="<?= htmlspecialchars($og_image) ?>">

  <link rel="icon" href="<?= htmlspecialchars($favicon) ?>" type="image/png">
  <link rel="apple-touch-icon" href="<?= htmlspecialchars($favicon) ?>">
  <!-- ===== ARTICLE SCHEMA ===== -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Article",
    "headline": "Emoji Kitchen- Whip Up Wild & Wacky Emoji Mashups",
    "description": "<?= addslashes($meta_description) ?>",
    "image": "<?= htmlspecialchars($og_image) ?>",
    "url": "<?= htmlspecialchars($canonical_url) ?>",
    "datePublished": "2024-01-01",
    "dateModified": "<?= date('Y-m-d') ?>",
    "author": {
      "@type": "Organization",
      "name": "Emoji Kitchen",
      "url": "https://emoji-kitchen.net/"
    },
    "publisher": {
      "@type": "Organization",
      "name": "Emoji Kitchen",
      "url": "https://emoji-kitchen.net/",
      "logo": {
        "@type": "ImageObject",
        "url": "https://emoji-kitchen.net/logo.png"
      }
    },
    "mainEntityOfPage": {
      "@type": "WebPage",
      "@id": "<?= htmlspecialchars($canonical_url) ?>"
    }
  }
  </script>

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "WebSite",
        "@id": "https://emoji-kitchen.net/#website",
        "url": "https://emoji-kitchen.net/",
        "name": "Emoji Kitchen",
        "description": "Spice up your chats with Emoji Kitchen. Mix thousands of emojis to create personalized combos that make your messages stand out. Let the creativity flow!",
        "potentialAction": {
          "@type": "SearchAction",
          "target": "https://emoji-kitchen.net/?s={search_term_string}",
          "query-input": "required name=search_term_string"
        }
      },
      {
        "@type": "WebPage",
        "@id": "https://emoji-kitchen.net/#webpage",
        "url": "https://emoji-kitchen.net/",
        "name": "Emoji Kitchen – Mix & Cook Custom Emojis Online",
        "description": "Use Emoji Kitchen to combine two emojis and create unique custom stickers with Gboard or Google Search.",
        "isPartOf": { "@id": "https://emoji-kitchen.net/#website" },
        "inLanguage": "en-US",
        "dateModified": "2025-02-15",
        "primaryImageOfPage": {
          "@type": "ImageObject",
          "url": "<?= htmlspecialchars(strpos($home_image1, 'http') === 0 ? $home_image1 : 'https://emoji-kitchen.net/' . $home_image1) ?>",
          "caption": "Emoji Kitchen – smile and fire emoji combo example"
        }
      },
      {
        "@type": "FAQPage",
        "mainEntity": [
          {
            "@type": "Question",
            "name": "How often are icons updated in Gboard?",
            "acceptedAnswer": { "@type": "Answer", "text": "New stickers or images are added every few weeks or months, so keep your eyes peeled for fresh mixes to try on our emoji creator dashboard." }
          },
          {
            "@type": "Question",
            "name": "How to access the Emoji Generator?",
            "acceptedAnswer": { "@type": "Answer", "text": "You can easily jump into the Emoji Kitchen app by simply typing Emoji Kitchen into Google's search bar. The emoji dashboard will pop up right at the top of the page." }
          },
          {
            "@type": "Question",
            "name": "What is Emoji Kitchen?",
            "acceptedAnswer": { "@type": "Answer", "text": "Emoji Kitchen is a feature in Gboard and Google Search that lets you combine two different emojis to create a totally new custom sticker or expression that you can share on messaging apps." }
          },
          {
            "@type": "Question",
            "name": "How do I use Emoji Kitchen on Android?",
            "acceptedAnswer": { "@type": "Answer", "text": "Install Gboard from Google Play Store, set it as your default keyboard, open any messaging app, tap the emoji icon next to the space bar, pick two emojis, and Gboard will mix them into a custom sticker." }
          }
        ]
      }
    ]
  }
  </script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">

  <style>
    .popup {
      width: 100%; max-width: 750px; background: #fff;
      border-radius: 16px; padding: 20px; margin-top: 30px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2); transition: all 0.3s ease;
    }
    .tabs { display: flex; justify-content: center; gap: 10px; }
    .tab { padding: 6px 14px; border-radius: 20px; background: #eee; cursor: pointer; }
    #emojiTool { width: 100%; max-width: 750px; margin: auto; padding: 20px; }
    .combine {
      position: fixed; bottom: 0; left: 0; width: 100%;
      background: #ffffff; z-index: 1000;
      box-shadow: 0 -1px 8px rgba(0,0,0,0.15);
      display: flex; justify-content: center; align-items: center;
      gap: 15px; padding: 10px 12px;
    }
    #emojiTool .slot-container {
      display: flex; flex-direction: column; align-items: center; gap: 6px;
      width: 70px; flex-shrink: 0;
    }
    #emojiTool .slot,
    #emojiTool .slot.result {
      width: 70px !important; height: 70px !important; border-radius: 8px !important;
      display: flex !important; justify-content: center !important; align-items: center !important;
      font-size: 30px !important; margin: 0 !important; padding: 0 !important;
      box-sizing: border-box !important; overflow: hidden !important; flex-shrink: 0 !important;
      min-width: 70px !important; max-width: 70px !important;
      min-height: 70px !important; max-height: 70px !important;
    }
    #emojiTool .slot { border: 2.5px dashed #90caf9 !important; background: #f0f8ff !important; }
    #emojiTool .slot.result { border: 2.5px dashed #ff9800 !important; background: #fff8f0 !important; }

    /* Single button (slot 1 & 2) */
    #emojiTool .slot-container > button {
      width: 70px !important; height: 28px; border: none; border-radius: 20px;
      background: transparent; color: #555; cursor: pointer; font-size: 18px;
      display: flex; align-items: center; justify-content: center; padding: 0; margin: 0;
    }
    #emojiTool .slot-container > button:hover { background: #eee; }

    /* Result container — wider to fit 2 buttons side by side */
    #emojiTool .slot-container.result-container {
      width: auto;
      flex-direction: column;
      align-items: center;
      gap: 6px;
    }

    /* Two buttons side by side, no gap */
    #emojiTool .slot-container.result-container .btn-row {
      display: flex;
      flex-direction: row;
      gap: 0;
      align-items: center;
    }

    /* Override width for btn-row buttons only */
    #emojiTool .slot-container.result-container .btn-row button {
      width: 35px !important;
      height: 28px;
      border: none;
      border-radius: 20px;
      background: transparent;
      color: #555;
      cursor: pointer;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0;
      margin: 0;
    }
    #emojiTool .slot-container.result-container .btn-row button:hover { background: #eee; }

    .operator {
      font-size: 28px; color: #333;
      display: flex; align-items: center; justify-content: center;
      user-select: none; padding-bottom: 34px;
    }
    #randomizeFab {
      position: fixed; bottom: 140px; left: 50%; transform: translateX(300px);
      width: 52px; height: 52px; background: #3b82f6; border-radius: 14px;
      display: flex; align-items: center; justify-content: center; cursor: pointer;
      box-shadow: 0 4px 15px rgba(59,130,246,0.5); z-index: 1100;
      transition: box-shadow 0.15s, background 0.15s;
    }
    #randomizeFab:hover { background: #2563eb; box-shadow: 0 6px 20px rgba(59,130,246,0.65); }
    #randomizeFab:active { opacity: 0.85; }

    @media (max-width: 768px) {
      .combine { gap: 10px; padding: 8px 10px; }
      #emojiTool .slot, #emojiTool .slot.result {
        width: 60px !important; height: 60px !important;
        min-width: 60px !important; max-width: 60px !important;
        min-height: 60px !important; max-height: 60px !important;
        font-size: 26px !important;
      }
      #emojiTool .slot-container > button { width: 60px !important; }
      #emojiTool .slot-container.result-container .btn-row button { width: 30px !important; }
      #randomizeFab { transform: translateX(135px); bottom: 130px; }
    }
    @media (max-width: 480px) {
      .combine { gap: 6px; padding: 6px 8px; }
      #emojiTool .slot, #emojiTool .slot.result {
        width: 52px !important; height: 52px !important;
        min-width: 52px !important; max-width: 52px !important;
        min-height: 52px !important; max-height: 52px !important;
        font-size: 22px !important;
      }
      #emojiTool .slot-container > button { width: 52px !important; }
      #emojiTool .slot-container.result-container .btn-row button { width: 26px !important; font-size: 14px; }
      .operator { font-size: 20px; }
      #randomizeFab { transform: translateX(110px); bottom: 120px; width: 44px; height: 44px; }
    }

    button { padding: 6px 10px; margin: 3px; border: none; border-radius: 8px; cursor: pointer; }
    #emojiContainer {
      width: 100%; padding: 12px 10px;
      display: grid; grid-template-columns: repeat(auto-fill, minmax(48px, 1fr)); gap: 10px;
    }
    .emoji { font-size: 2.5rem; cursor: pointer; text-align: center; line-height: 48px; border-radius: 4px; transition: filter 0.15s, opacity 0.15s; }
    .emoji:hover:not(.dimmed) { background: #e2e2e2; }
    .emoji.selected { background: #c0eaff; border-radius: 6px; }
    .emoji.dimmed { opacity: 0.2; filter: grayscale(100%); pointer-events: none; cursor: default; }
    .nav-active { background: rgba(255,255,255,0.15); border-radius: 4px; }
    .blog-section { padding: 40px 20px; max-width: 1100px; margin: 0 auto; }
    .blog-section h2 { font-size: 24px; margin-bottom: 20px; color: #333; }
    .blog-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    .blog-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow: hidden; }
    .blog-card img { width: 100%; height: 180px; object-fit: cover; }
    .blog-card-body { padding: 16px; }
    .blog-card-body h3 { font-size: 16px; margin-bottom: 8px; color: #222; }
    .blog-card-body p { font-size: 13px; color: #666; line-height: 1.6; }
    .blog-card-body .date { font-size: 11px; color: #999; margin-top: 8px; }
    .content-image {
      width: 100%; max-width: 1280px; height: 720px; object-fit: cover;
      border-radius: 16px; margin: 20px auto; display: block;
      box-shadow: 0 6px 24px rgba(0,0,0,0.12);
    }
    @media (max-width: 768px) { .content-image { height: 400px; border-radius: 10px; } }
    @media (max-width: 480px) { .content-image { height: 200px; border-radius: 8px; } }
    /* ===== TABLE OF CONTENTS ===== */
    .toc-box {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      margin: 24px 0;
      max-width: 600px;
      overflow: hidden;
    }
    .toc-toggle {
      width: 100%;
      background: #fff;
      color: #000;
      border: none;
      padding: 14px 20px;
      font-size: 15px;
      font-weight: 600;
      text-align: left;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .toc-toggle:hover { background: #f9fafb; }
    .toc-toggle .toc-arrow {
      font-size: 12px;
      transition: transform 0.3s ease;
    }
    .toc-toggle.open .toc-arrow { transform: rotate(180deg); }
    .toc-body {
      display: none;
      background: #fff;
      padding: 14px 20px 16px 20px;
      border-top: 1px solid #e5e7eb;
    }
    .toc-body.open { display: block; }
    .toc-body ol { margin: 0; padding-left: 20px; }
    .toc-body ol li { margin-bottom: 8px; font-size: 14px; color: #000; }
    .toc-body ol li a { color: #3b82f6; text-decoration: none; }
    .toc-body ol li a:hover { color: #000; text-decoration: underline; }
  </style>
</head>

<body>
  <header id="mainHeader">
    <div class="header-container">
      <div class="logo">
        <?php if(!empty($logo)): ?>
        <a href="https://emoji-kitchen.net/"><img src="<?= htmlspecialchars($logo) ?>" alt="Emoji Kitchen" style="height:40px;"></a>
        <?php else: ?>
        <a href="https://emoji-kitchen.net/" style="text-decoration:none; color:inherit;">
          <span><?= htmlspecialchars($page_title) ?></span>
          <img src="logo.png" alt="Emoji Kitchen" onerror="this.style.display='none'">
        </a>
        <?php endif; ?>
      </div>
      <div class="menu-toggle" id="menuToggle">&#9776;</div>
      <nav class="nav" id="navMenu">
        <ul>
          <li><a href="index.php" class="<?= is_active('index.php') ?>">Home</a></li>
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
    <section class="tool">
      <div id="loadingScreen" style="display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:400px;width:100%;text-align:center;">
        <img src="loading.gif" style="width:80px;height:80px;display:block;margin:0 auto;" alt="Emoji Kitchen Loading">
        <p style="margin-top:12px;font-size:16px;color:#555;font-weight:500;">&#127859; Cooking emojis...</p>
      </div>

      <div class="popup" id="emojiTool" style="display:none;">
        <div class="tabs"></div>

        <div id="randomizeFab" onclick="randomizeBoth()" title="Random emoji combo!" role="button" aria-label="Randomize emoji combination">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="2" y="2" width="9" height="9" rx="2" fill="white" opacity="0.9"/>
            <rect x="13" y="2" width="9" height="9" rx="2" fill="white" opacity="0.9"/>
            <rect x="2" y="13" width="9" height="9" rx="2" fill="white" opacity="0.9"/>
            <rect x="13" y="13" width="9" height="9" rx="2" fill="white" opacity="0.9"/>
            <circle cx="6.5" cy="6.5" r="1.2" fill="#3b82f6"/>
            <circle cx="17.5" cy="6.5" r="1.2" fill="#3b82f6"/>
            <circle cx="6.5" cy="17.5" r="1.2" fill="#3b82f6"/>
            <circle cx="17.5" cy="17.5" r="1.2" fill="#3b82f6"/>
          </svg>
        </div>

        <!-- ✅ FIXED: combine div properly closed -->
        <div class="combine" role="region" aria-label="Emoji combination tool">
          <div class="slot-container">
            <div class="slot" id="e1" aria-label="First emoji slot">?</div>
            <button onclick="randomizeSlot1()" title="Randomize first emoji" aria-label="Randomize first emoji">&#128256;</button>
          </div>
          <div class="operator" aria-hidden="true">+</div>
          <div class="slot-container">
            <div class="slot" id="e2" aria-label="Second emoji slot">?</div>
            <button onclick="randomizeSlot2()" title="Randomize second emoji" aria-label="Randomize second emoji">&#128256;</button>
          </div>
          <div class="operator" aria-hidden="true">=</div>
          <!-- ✅ FIXED: result-container with btn-row, no extra stray divs -->
          <div class="slot-container result-container">
            <div class="slot result" id="result" aria-label="Combined emoji result">?</div>
            <div class="btn-row">
              <button onclick="copyResult()" title="Copy result" aria-label="Copy result emoji">&#128203;</button>
              <button onclick="download()" title="Download result" aria-label="Download result emoji">&#11015;&#65039;</button>
            </div>
          </div>
        </div>

        <div id="emojiContainer" role="list" aria-label="Emoji picker"></div>
      </div>
    </section>

    <section class="emoji-section">
      <div class="emoji-content">
        <h1>Emoji Kitchen- Whip Up Wild &amp; Wacky Emoji Mashups</h1>
        <p>Step into the Emoji Kitchen, a cool feature in Gboard that lets you mix two different emojis to create a brand-new one. Tired of the scrolling, same old, run-of-the-mill emojis that just don't capture your mood? Now's your chance to whip up a totally unique sticker that screams YOU!</p>
        <p>With this wild feature on Gboard, you can mix and match as many<a href="https://emoji-kitchen.net/3d-emoji/">emojis</a> as your heart desires. Create a laughing cactus, a dancing avocado, or whatever crazy combo you can dream up. Save your creations and share them in chats and statuses, turning every message into a mini-masterpiece. Ready to cook up <a href="https://emoji-kitchen.net/stranger-things-emoji/">amazing emoji magic</a>? Let's get mixing images and let your conversation shine.</p>
      </div>
    </section>

    <section>
      <div>
        <table class="emoji-table">
          <tr><th>Emoji Combo</th><th>Description</th></tr>
          <tr><td>Name</td><td>Emoji Kitchen</td></tr>
          <tr><td>Developer</td><td>Google</td></tr>
          <tr><td>Compatibility</td><td>Android devices through Gboard and App Store for iOS devices</td></tr>
          <tr><td>Feature</td><td>Swap &amp; mix different emojis to craft a unique sticker</td></tr>
          <tr><td>Updated on</td><td>12 hours ago</td></tr>
        </table>
      </div>
    </section>
     <!-- TABLE OF CONTENTS -->
        <div class="toc-box">
          <button class="toc-toggle" onclick="this.classList.toggle('open'); document.getElementById('homeTocBody').classList.toggle('open')">
            📋 Table of Contents
            <span class="toc-arrow">▼</span>
          </button>
          <div class="toc-body" id="homeTocBody">
            <ol>
              <li><a href="#emoji-kitchen-mixer">Emoji Kitchen or Emoji Mixer</a></li>
              <li><a href="#device-compatibility">Device Compatibility</a></li>
              <li><a href="#craft-custom-stickers">Craft Your Own Custom Stickers</a></li>
              <li><a href="#decode-custom-emojis">How to Decode Custom Emojis</a></li>
              <li><a href="#traditional-vs-kitchen">Traditional Emoji VS Kitchen Emoji</a></li>
              <li><a href="#tips-emoji-mixer">Tips to Master the Emoji Mixer</a></li>
              <li><a href="#faqs">FAQs</a></li>
              <li><a href="#conclusion">Conclusion</a></li>
            </ol>
          </div>
        </div>
    <section class="kitchen-info">
      <div class="info-container">
        <h2>Emoji Kitchen or Emoji Mixer</h2>
        <p>Blast off into the ultimate emoji playground. Think of it as an emoji mixer where you whip up delightful sticker treats by blending two emojis into a totally fresh creation, no extra downloads needed. Just type <a href="https://emoji-kitchen.net/">emoji kitchen</a> in Google, tap on two random emojis, then hit the magic third box to see your custom sticker come to life.</p>
            <img src="<?= htmlspecialchars($home_image1) ?>" alt="Emoji Mixer – custom sticker creation" class="content-image" loading="lazy" width="1280" height="720">
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Device Compatibility With the Emoji Kitchen App</h2>
        <p>The good news: the fun is available on both Android and iPhone. Android users can get in on the action right from the Google search page or by downloading Gboard or through our website, while iPhone fans can jump on our website, use Google search, or snag the app from the App Store.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Craft Your Own Custom Stickers with Google Emoji Kitchen</h2>
        <p>Experience this cool feature on both Google and Gboard! Try out our fun emoji panel at the top of this blog and start mixing your <a href="https://emoji-kitchen.net/emoji-vs-emoticon/">favorite icons</a> into something uniquely you. Here are the options for using this feature.</p>
      </div>
    </section>

    <section class="emoji-content">
      <div>
        <h3>Use Our Emoji Dashboard</h3>
        <p>Explore a world of emoji fun! Whether you are rocking an Android or an iPhone, our website lets you swap and mix emojis to create your very own expressive masterpiece. Are you feeling creative? Choose your favorite emojis manually, or click the blue dice button for a unique, random mix every time. Once you are happy with your creation, download it and share it with friends to transform your chats into a playground of fun.</p>
      </div>
      <div>
        <h3>Creating Emojis with Google Search on Any Device</h3>
        <p>If you have an Android device, then you have to install Gboard, which is Google's own keyboard.</p>
        <p>Ready to whip up some emoji magic? Here's how..</p>
        <ul>
          <li><strong>1. Search for Emoji Kitchen:</strong> Open Google on your Android or iPhone and type Emoji Kitchen in the search bar.</li>
          <li><strong>2. Get Cooking:</strong> At the top, you will see an emoji panel. Click on Get Cooking to reveal the full emoji panel right on your screen.</li>
          <li><strong>3. Control Buttons:</strong> At the top, you will find a set of handy buttons.
            <ul>
              <li>Combine: Manually choose two emojis to create your very own custom sticker.</li>
              <li>Explore: Browse through different versions of your combo to see all the fun variations.</li>
              <li>Randomize: Let the tool surprise you by mixing two random emojis into a unique sticker.</li>
              <li>Clear All: If you want a fresh start, hit Clear All to remove your creations and begin again.</li>
            </ul>
          </li>
          <li><strong>4. Copy and Share:</strong> Love your creation? Just right-click or tap and hold on mobile to copy your new emoji, and paste it anywhere to share the fun.</li>
        </ul>
        <img src="<?= htmlspecialchars($home_image2) ?>" alt="Emoji Kitchen – Mix and combine emojis" class="content-image" loading="lazy" width="1280" height="720">
        <p>Plus, you can find the same emoji dashboard at the top of this blog to keep the creativity flowing.</p>
      </div>
      <div>
        <h3>Mixing Emojis on the Web for iPhone</h3>
        <ul>
          <li>Since Gboard is not available for iPhones, no worries. You can still have fun mixing emojis using our website or Google Search. Plus, you can download the Emoji Kitchen app from the App Store right here.</li>
          <li>Click on this link to download from the app store.</li>
          <li>With this app, you get the same awesome features as the Gboard version. Pick and mix emojis to create your perfect sticker, or let the tool do the magic with random combos.</li>
          <li>Once you are happy with your sticker, tap the share icon and pick where you want to send it.</li>
        </ul>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>How to Decode Custom Emojis</h2>
        <p>Let your imagination interpret them your way. Custom emojis don't come with an official dictionary, so you will need to get creative.</p>
        <ul>
          <li>Check the Original Emojis – Look at the icons you mixed.</li>
          <li>Think About Their Usual Meanings – Think what each emoji normally stands for.</li>
          <li>Combine the Meanings – The new emoji will usually represent a mash-up of those ideas.</li>
        </ul>
        <p>For example, a fire emoji + a smiley face could mean hot and happy or having fun in the heat.</p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Traditional Emoji VS Kitchen Emoji</h2>
        <h3>Traditional Emoji</h3>
        <ul>
          <li>Regular emojis stick to the rules. They are part of the official Unicode set, which means they work on every device, forever, and are interpreted the same way by everyone. You know the drill &#10084;&#65039;, &#128514;, and &#127881; are always going to mean the same thing no matter where you are.</li>
          <li>Traditional emojis are simple and globally understood by everyone, no matter the device.</li>
          <li>Traditional emojis work on any device, from Android to iPhone.</li>
        </ul>
        <h3>Kitchen Emoji</h3>
        <ul>
          <li>Kitchen emojis are like the wild, creative cousins of the regular emojis. These bad boys don't follow strict Unicode rules because they are not "official" emojis. They're fun, quirky stickers! Since they are made by mixing emojis, they can change and evolve.</li>
          <li>Kitchen emojis are all about mixing and matching to make new, creative stickers; each one could mean something different to you and your friends.</li>
          <li>Kitchen emojis need Gboard on Android, but iPhone users can still join in using Google Search or fun websites like ours.</li>
        </ul>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Tips to Master the Emoji Mixer</h2>
        <p>Want to get the most out of your Emoji Generator? Here are some fun tips.</p>
        <ul>
          <li><strong>Stay Updated</strong> – Keep things fresh by using Gboard or Google Browser regularly.</li>
          <li><strong>Practice Makes Perfect</strong> – The more you mix, the cooler your combos will get.</li>
          <li><strong>Save the Good Ones</strong> – Did you find a rare or fun emoji combo? Save it to use in your chats.</li>
          <li><strong>Mix with Text</strong> – Pair your quirky emoji with some text to make your message stand out.</li>
          <li><strong>Create Your Digital Space</strong> – Using one-of-a-kind emojis grabs attention.</li>
          <li><strong>Mix Opposites</strong> – Try combining opposites like the sun and moon for a magical mashup.</li>
          <li><strong>Use It Everywhere</strong> – Share your emoji masterpieces on WhatsApp, Messenger, or Telegram.</li>
          <li><strong>Seasonal Fun</strong> – Google drops awesome holiday-themed combos.</li>
          <li><strong>Reactions with a Twist</strong> – Skip the usual &#128514; and make your reactions stand out.</li>
        </ul>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>FAQs</h2>
        <div class="faq-item">
          <h3>How often are icons updated in Gboard?</h3>
          <p>New stickers or images are added every few weeks or months, so keep your eyes peeled for fresh mixes to try on our emoji creator dashboard.</p>
        </div>
        <div class="faq-item">
          <h3>How to access the Emoji Generator?</h3>
          <p>You can easily jump into the Emoji Kitchen app by simply typing Emoji Kitchen into Google's search bar. The emoji dashboard will pop up right at the top of the page.</p>
        </div>
        <div class="faq-item">
          <h3>How can I share my Emoji creations?</h3>
          <p>Copy your creations by right-clicking your mouse. Then, just paste it anywhere you like. You can also download it for future use.</p>
        </div>
        <div class="faq-item">
          <h3>Will my friends see the custom Emojis I share?</h3>
          <p>Absolutely! They can see the custom emoji even if they don't have Gboard installed on their phones.</p>
        </div>
        <div class="faq-item">
          <h3>How is the Emoji Mixer different from the Emoji Kitchen?</h3>
          <p>Don't be confused. Emoji Mixer and Emoji Kitchen are the same thing. Some folks call it an emoji generator or emoji mixer, but it's all referring to the same awesome tool.</p>
        </div>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Conclusion</h2>
        <p>Emoji Kitchen on Gboard is a creative playground. Thousands of <a href="https://emoji-kitchen.net/emoji-combinations/">emoji combos</a> and mix-and-match options give your communication a personality makeover. Whether you are texting a friend or sharing with your followers, it can be your secret weapon to spice up your chats and make them stand out. So, fire up Gboard or use our emoji dashboard, get mixing, and add some fun magic to your messages.</p>
      </div>
    </section>

    <?php if($posts && $posts->num_rows > 0): ?>
    <section class="blog-section">
      <h2>Latest Blog Posts</h2>
      <div class="blog-grid">
        <?php while($post = $posts->fetch_assoc()): ?>
        <div class="blog-card">
          <?php if($post['image']): ?>
          <img src="uploads/<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy" width="400" height="180">
          <?php endif; ?>
          <div class="blog-card-body">
            <h3><?= htmlspecialchars($post['title']) ?></h3>
            <p><?= htmlspecialchars(substr(strip_tags($post['content']), 0, 100)) ?>...</p>
            <div class="date"><?= date('M j, Y', strtotime($post['publish_date'])) ?></div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </section>
    <?php endif; ?>

  </main>

  <footer class="footer">
    <div style="max-width:1100px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding:0 20px;">
      <p style="margin:0;">&copy; <?= $current_year ?> <?= htmlspecialchars($site_title) ?>. All Rights Reserved</p>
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

    function randomizeBoth() {
      randomizeSlot1();
      setTimeout(() => randomizeSlot2(), 100);
    }
    // Legal Pages dropdown toggle (mobile)
document.querySelectorAll('li.dropdown > a.dropdown-toggle').forEach(function(toggle) {
  toggle.addEventListener('click', function(e) {
    e.preventDefault();
    const menu = this.nextElementSibling;
    const isOpen = menu.style.display === 'block';
    menu.style.display = isOpen ? 'none' : 'block';
  });
});
  </script>

  <script src="tool.js"></script>
  <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>
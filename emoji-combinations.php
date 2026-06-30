<?php
$page_title       = "Emoji Combinations";
$page_description = "Emoji Combinations let you express your creativity by blending emojis. Stand out in conversations & make your messages memorable with custom emojis!
";
$current_year     = date('Y');
$settings         = [];

$cms_config = "/home/jennymo1/emoji-kitchen.net/public_html/login-system/config.php";
if (file_exists($cms_config)) {
    include $cms_config;
    $settings = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
}

function is_active($page) {
    $current = basename($_SERVER['PHP_SELF']);
    return ($current === $page) ? 'nav-active' : '';
}

$meta_title       = "Emoji Combinations";
$meta_description = "Emoji Combinations let you express your creativity by blending emojis. Stand out in conversations & make your messages memorable with custom emojis!";
$robots           = "index, follow";
$canonical_url    = "https://emoji-kitchen.net/emoji-combinations/";
$og_title         = "Emoji Combinations";
$og_description   = "Emoji Combinations let you express your creativity by blending emojis. Stand out in conversations & make your messages memorable with custom emojis!";
$og_image         = "https://emoji-kitchen.net/login-system/uploads/emoji-combinations.webp";

$favicon    = !empty($settings['favicon']) ? "https://emoji-kitchen.net/login-system/" . $settings['favicon'] : "https://emoji-kitchen.net/logo.png";
$logo       = !empty($settings['logo'])    ? "https://emoji-kitchen.net/login-system/" . $settings['logo']    : "";
$site_title = $settings['site_title'] ?? "Emoji Kitchen";

$page_image     = "https://emoji-kitchen.net/login-system/uploads/emoji-combinations.webp";
$article_image1 = "https://emoji-kitchen.net/login-system/uploads/emoji-combos.webp";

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

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Emoji Kitchen">
  <meta property="og:url" content="<?= htmlspecialchars($canonical_url) ?>">
  <meta property="og:title" content="<?= htmlspecialchars($og_title) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($og_description) ?>">
  <meta property="og:image" content="<?= htmlspecialchars($og_image) ?>">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($og_title) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($og_description) ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars($og_image) ?>">

  <link rel="icon" href="<?= htmlspecialchars($favicon) ?>" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://emoji-kitchen.net/style.css">

  <!-- ===== ARTICLE SCHEMA ===== -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Article",
    "headline": "Express Yourself with Custom Emojis in Google Emoji Kitchen",
    "description": "<?= addslashes($meta_description) ?>",
    "image": "https://emoji-kitchen.net/login-system/uploads/emoji-combinations.webp",
    "url": "<?= $canonical_url ?>",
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
      "@id": "<?= $canonical_url ?>"
    }
  }
  </script>

  <!-- ===== BREADCRUMB SCHEMA ===== -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "https://emoji-kitchen.net/"
      },
      {
        "@type": "ListItem",
        "position": 2,
        "name": "Emoji Combinations",
        "item": "<?= $canonical_url ?>"
      }
    ]
  }
  </script>

  <style>
    .footer {
      background: var(--primary, black);
      color: #fff;
      padding: 20px;
      font-size: 14px;
      font-weight: 500;
    }
    .footer p { margin: 0; color: #fff; text-align: center; }

    .kitchen-info,
    .emoji-section {
      padding: 40px 20px;
    }
    .info-container,
    .emoji-content {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 20px;
    }
    .info-container p,
    .info-container ul,
    .emoji-content p {
      text-align: justify;
    }

    @media (max-width: 768px) {
      .kitchen-info,
      .emoji-section { padding: 24px 16px; }
      .info-container,
      .emoji-content { padding: 0 12px; }
    }
    @media (max-width: 480px) {
      .kitchen-info,
      .emoji-section { padding: 16px 10px; }
      .info-container,
      .emoji-content { padding: 0 8px; }
    }

    /* ===== BREADCRUMBS ===== */
    .breadcrumb {
      background: #f8f9fa;
      padding: 10px 20px;
      font-size: 13px;
      border-bottom: 1px solid #e5e7eb;
    }
    .breadcrumb-inner {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 6px;
    }
    .breadcrumb a {
      color: #3b82f6;
      text-decoration: none;
    }
    .breadcrumb a:hover {
      text-decoration: underline;
    }
    .breadcrumb span.sep {
      color: #9ca3af;
    }
    .breadcrumb span.current {
      color: #6b7280;
    }
    /*---Table of contents----*/

.toc-box {
  background: #fff;
  border-radius: 10px;
  margin: 24px 0;
  max-width: 600px;
  overflow: hidden;
  border: 1px solid #e5e7eb;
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
  border-radius: 10px;
}
.toc-toggle:hover { background: #f9fafb; }
.toc-toggle .toc-arrow {
  font-size: 12px;
  transition: transform 0.3s ease;
}
.toc-toggle.open .toc-arrow {
  transform: rotate(180deg);
}
.toc-body {
  display: none;
  background: #fff;
  padding: 14px 20px 16px 20px;
  border-top: 1px solid #e5e7eb;
}
.toc-body.open { display: block; }
.toc-body ol {
  margin: 0;
  padding-left: 20px;
}
.toc-body ol li {
  margin-bottom: 8px;
  font-size: 14px;
  color: #000;
}
.toc-body ol li a {
  color: #3b82f6;
  text-decoration: none;
}
.toc-body ol li a:hover {
  color: #000;
  text-decoration: underline;
}

    /* ===== CONTENT IMAGE ===== */
    .content-image {
      width: 100%;
      max-width: 1280px;
      height: 720px;
      object-fit: cover;
      border-radius: 16px;
      margin: 16px auto;
      display: block;
      box-shadow: 0 6px 24px rgba(0,0,0,0.12);
    }
    @media (max-width: 768px) {
      .content-image { height: 400px; border-radius: 10px; }
      .toc-box { padding: 16px 18px; }
    }
    @media (max-width: 480px) {
      .content-image { height: 200px; border-radius: 8px; }
      .toc-box { padding: 12px 14px; }
    }
  </style>
</head>

<body>

  <!-- ===== HEADER ===== -->
  <header id="mainHeader">
    <div class="header-container">
      <div class="logo">
        <?php if (!empty($logo)): ?>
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
          <li><a href="https://emoji-kitchen.net/emoji-combinations/" 
          class="nav-active">Kitchen Combos</a></li>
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

  <!-- ===== BREADCRUMBS ===== -->
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <div class="breadcrumb-inner">
      <a href="https://emoji-kitchen.net/">Home</a>
      <span class="sep">›</span>
      <span class="current">Emoji Combinations</span>
    </div>
  </nav>

  <!-- ===== MAIN CONTENT ===== -->
  <main>

    <section class="emoji-section">
      <div class="emoji-content">
        <h1>Express Yourself with Custom Emojis in Google Emoji Kitchen</h1>

        

        <p>
          Have you heard of the Emoji Kitchen, and have you used it to create uncommon emojis by mixing and
          matching <a href="https://emoji-kitchen.net/emoji-vs-emoticon/">standard emojis</a>? Kitchen Emoji is a new feature in Google Gboard that you may call an emoji lab
          or emoji generator, where you can combine any two random emojis to create a brand-new icon that you have
          never seen or imagined before.
        </p>
        <p>
          It's fun to use this feature. Want to try different combinations? Click here to try it on your own. If
          you are not creative enough to discover a unique emoji that hits the mark or do not have enough time
          to try different combinations, don't sweat it. Here, we have plenty of unique options that are formed by
          combining two <a href="https://emoji-kitchen.net/3d-emoji/">emojis</a> from different categories, making them a perfect expression for any mood or
          situation.
        </p>
        <!-- ARTICLE IMAGE 1 -->
        <?php if (!empty($article_image1)): ?>
        <img src="<?= htmlspecialchars($article_image1) ?>"
             alt="How to Explore Custom Emojis Panel"
             class="content-image"
             loading="lazy"
             width="1280" height="720">
        <?php endif; ?>
      </div>
    </section>
    <!-- TABLE OF CONTENTS DROPDOWN -->
<div class="toc-box">
  <button class="toc-toggle" onclick="this.classList.toggle('open'); document.getElementById('tocBody').classList.toggle('open')">
    📋 Table of Contents
    <span class="toc-arrow">▼</span>
  </button>
  <div class="toc-body" id="tocBody">
    <ol>
      <li><a href="#what-are-custom-emojis">What Are Custom Emojis?</a></li>
      <li><a href="#how-to-explore">How to Explore The Customized Emojis Panel</a></li>
      <li><a href="#how-many-emojis">How Many Custom Emojis Are Available?</a></li>
      <li><a href="#why-use">Why Use The Custom Emojis Panel?</a></li>
      <li><a href="#start-exploring">Start Exploring Now!</a></li>
    </ol>
  </div>
</div>

    <section class="kitchen-info">
      <div class="info-container">
        <h2 id="what-are-custom-emojis">What Are Custom Emojis?</h2>
        <p>
          <a href="https://emoji-kitchen.net/stranger-things-emoji/">Custom emojis</a> are different from traditional icons that we find on our devices' text panels or in
          various communication platforms. These are created with Google's Kitchen Emoji feature.
        </p>
        <ul>
          <li>This feature is present in Google Gboard.</li>
          <li>When we type Emoji Kitchen in Google, the panel appears at the top of the page and on our website.</li>
          <li>Click here to discover the unique stickers.</li>
        </ul>
        <p>
          You can use this feature by any of the means and can mix any two emojis to make a new icon that
          expresses emotions, ideas, and reactions in ways that traditional emojis might not fully capture.
          Whether you want to mix a smiley with a heart, a cat with a robot, or a pizza with a ghost, you can try
          hundreds of combinations using this app.
        </p>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2 id="how-to-explore">How to Explore The Customized Emojis Panel</h2>
        <p>
          We have categorized the custom emojis into eight different groups to make it easier for you to find what
          you're looking for:
        </p>
        <ul>
          <li><strong>People &amp; Body</strong> – Express different emotions, gestures, and human-like reactions.</li>
          <li><strong>Smileys &amp; Emotion</strong> – Express different emotions, gestures, and human-like reactions.</li>
          <li><strong>Animals &amp; Nature</strong> – Create hybrid animals or mix nature-related elements for a fresh take on classic emojis.</li>
          <li><strong>Food &amp; Drink</strong> – In this category, the unique stickers are made by merging your favorite snacks, meals, and beverages into fun and quirky combinations.</li>
          <li><strong>Activities</strong> – Highlight your hobbies, sports, and leisure moments with creative emoji blends.</li>
          <li><strong>Travel &amp; Places</strong> – Represent different locations, vehicles, and landmarks imaginatively.</li>
          <li><strong>Flags</strong> – In this category, country flags are customized with unique touches to make them more appealing.</li>
          <li><strong>Symbols</strong> – Symbols and icons are mixed to create new meanings and representations.</li>
          <li><strong>Objects</strong> – Here, everyday items like a spoon, plate, etc, are combined to bring humor and uniqueness to your messages.</li>
        </ul>
        <p>
          In every category, the unique sticker is shown on the top, and the two maker emojis are shown at the
          bottom. You don't have to combine yourself; just watch the emojis and download the one that attracts you
          or is ideal to convey your message.
        </p>

        
      </div>

      <section class="emoji-content">
        <div>
          <h3 id="how-many-emojis">How Many Custom Emojis Are Available?</h3>
          <p>
            We have gathered a collection of 117,990 emoji combinations from the <a href="https://emoji-kitchen.net/">Google Emoji Kitchen</a> app, with
            each category having hundreds of variations. For example:
          </p>
          <ul>
            <li>Animals &amp; Nature: 16,089 unique combinations across 298 pages.</li>
            <li>Food &amp; Drink: 13,355 custom emojis spread over 248 pages.</li>
          </ul>
          <p>
            With so many options, you can personalize your messages and make your conversations more to the
            point. Whether you want to create a goofy animal mashup, a surreal food emoji, or a one-of-a-kind
            expression, there's a perfect emoji combination waiting for you.
          </p>
        </div>
      </section>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2 id="why-use">Why Use The Custom Emojis Panel?</h2>
        <section class="emoji-content">
          <div>
            <h3>Say It with Style</h3>
            <p>
              Words are great, but sometimes, they just don't cut it. Custom emojis let you add in some personality
              and creativity to make your messages stand out!
            </p>
            <h3>No Language Barrier, No Problem</h3>
            <p>
              Emojis are a universal language, so why struggle with words when a simple icon can say it all? Perfect
              for keeping conversations fun and inclusive.
            </p>
            <h3>Spice Up Your Chats</h3>
            <p>
              Regular emojis? Now we're talking about mix and match to create unique expressions that truly capture
              your vibe.
            </p>
            <h3>Less Typing, More Talking</h3>
            <p>
              Why type a whole paragraph when one perfect emoji combo can sum it up instantly? Save time and say it
              better with custom emojis!
            </p>
          </div>
        </section>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2 id="start-exploring">Start Exploring Now!</h2>
        <p>
          With hundreds of custom emojis available in this custom emoji panel, there's an emoji for every vibe.
          Check out the different categories and find the perfect icon or image that speaks volumes without saying
          a word.
        </p>
        <p>
          Tell us which one catches your eye in the comments below!
        </p>
      </div>
    </section>

  </main>

  <!-- ===== FOOTER ===== -->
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

  <!-- ===== SCRIPTS ===== -->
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
        if (googleSelect) {
          googleSelect.value = lang;
          googleSelect.dispatchEvent(new Event("change"));
          clearInterval(interval);
        }
      }, 500);
    });
  </script>

  <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>
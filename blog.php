<?php
$page_title       = "Blog – Emoji Kitchen";
$page_description = "Read the latest articles, tips, and guides about emojis, emoji combinations, and creative ways to express yourself online.";
$current_year     = date('Y');
$settings         = [];

$cms_config = "/home/jennymo1/emoji-kitchen.net/public_html/login-system/config.php";
if (file_exists($cms_config)) {
    include $cms_config;
    $settings = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
}

$meta_title       = "Blog – Emoji Kitchen";
$meta_description = "Read the latest articles, tips, and guides about emojis, emoji combinations, and creative ways to express yourself online.";
$robots           = "noindex, follow";
$canonical_url    = "https://emoji-kitchen.net/blog/";
$og_title         = "Blog – Emoji Kitchen";
$og_description   = "Read the latest articles, tips, and guides about emojis, emoji combinations, and creative ways to express yourself online.";
$og_image         = "https://emoji-kitchen.net/logo.png";

$favicon    = !empty($settings['favicon']) ? "https://emoji-kitchen.net/login-system/" . $settings['favicon'] : "https://emoji-kitchen.net/logo.png";
$logo       = !empty($settings['logo'])    ? "https://emoji-kitchen.net/login-system/" . $settings['logo']    : "";
$site_title = $settings['site_title'] ?? "Emoji Kitchen";

/* ================================================================
   BLOG POSTS ARRAY
   Add or remove posts here. Each post:
     title       – post title
     slug        – URL slug  (e.g. /blog/my-post/)
     image       – featured image path (relative to login-system/uploads/ OR full URL)
     category    – label shown in badge
     author      – author display name
     date        – display date
     date_iso    – machine-readable date for <time>
     excerpt     – short description shown on card
================================================================ */
$posts = [
    [
        "title"    => "Emoji vs Emoticon: What's the Difference and Which Should You Use?",
        "slug"     => "https://emoji-kitchen.net/emoji-vs-emoticon/",
        "image"    => "https://emoji-kitchen.net/login-system/uploads/emoji-vs-emoticon.webp",
        "category" => "EMOJI GUIDE",
        "author"   => "Emoji Kitchen",
        "excerpt"  => "Most people use emoji and emoticon as if they mean the same thing. But the two are fundamentally different in format, technology, and history. Find out which one to use and when.",
    ],

    
    // ── ADD MORE POSTS BELOW THIS LINE ──────────────────────────────
    // [
    //     "title"    => "Your Next Post Title",
    //     "slug"     => "https://emoji-kitchen.net/blog/your-next-post/",
    //     "image"    => "https://emoji-kitchen.net/login-system/uploads/your-image.webp",
    //     "category" => "CATEGORY",
    //     "author"   => "Author Name",
    //     "date"     => "June 20, 2026",
    //     "date_iso" => "2026-06-20",
    //     "excerpt"  => "Short description of the post goes here.",
    // ],
        ["title"    => "Stranger Things Emoji",
        "slug"     => "https://emoji-kitchen.net/stranger-things-emoji/",
        "image"    => "https://emoji-kitchen.net/login-system/uploads/stranger-things-emoji.webp",
        "category" => "EMOJI GUIDE",
        "author"   => "Emoji Kitchen",
        "excerpt"  => "Discover stranger things emoji for every character & quote. Copy, paste & share free Stranger Things symbols and text combos for Hawkins.",
        ],
            ["title"    => "Emoji Combinations",
        "slug"     => "https://emoji-kitchen.net/emoji-combinations/",
        "image"    => "https://emoji-kitchen.net/login-system/uploads/emoji-combinations.webp",
        "category" => "EMOJI GUIDE",
        "author"   => "Emoji Kitchen",
        "excerpt"  => "Emoji Combinations let you express your creativity by blending emojis. Stand out in conversations & make your messages memorable with custom emojis.",
        ],
        [
        "title"    => "Google's 3D Emoji Overhaul: What, When & How Does It Compare",
        "slug"     => "https://emoji-kitchen.net/3d-emoji/",
        "image"    => "https://emoji-kitchen.net/login-system/uploads/3d-emoji.webp",
        "category" => "EMOJI GUIDE",
        "author"   => "Emoji Kitchen",
        "excerpt"  => "Discover Google 3D Emoji, Google's latest emoji redesign featuring realistic 3D styles. Learn features, updates, comparisons, and its impact on digital communication.",
    ]
];

// sort posts newest first (by date_iso)
usort($posts, function($a, $b) {
    return strcmp($b['date_iso'], $a['date_iso']);
});

// Pagination
$posts_per_page = 9;
$total_posts    = count($posts);
$total_pages    = max(1, ceil($total_posts / $posts_per_page));
$current_page   = max(1, min($total_pages, (int)($_GET['page'] ?? 1)));
$offset         = ($current_page - 1) * $posts_per_page;
$paged_posts    = array_slice($posts, $offset, $posts_per_page);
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

  <!-- Blog Page Styles -->
  <style>
    /* ── FOOTER ── */
    .footer {
      background: var(--primary, black);
      color: #fff;
      padding: 20px;
      font-size: 14px;
      font-weight: 500;
    }
    .footer p { margin: 0; color: #fff; text-align: center; }

    /* ── BREADCRUMB ── */
    .breadcrumb {
      background: #f8f9fa;
      padding: 10px 20px;
      font-size: 13px;
      border-bottom: 1px solid #e5e7eb;
    }
    .breadcrumb-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 6px;
    }
    .breadcrumb a { color: #3b82f6; text-decoration: none; }
    .breadcrumb a:hover { text-decoration: underline; }
    .breadcrumb span.sep   { color: #9ca3af; }
    .breadcrumb span.current { color: #6b7280; }

    /* ── BLOG SECTION ── */
    .blog-section {
      padding: 60px 20px;
      background: #f0f4ff;
      min-height: 70vh;
    }
    .blog-container {
      max-width: 1200px;
      margin: 0 auto;
    }
    .blog-heading {
      font-size: 2rem;
      font-weight: 700;
      color: #111827;
      margin-bottom: 8px;
    }
    .blog-subheading {
      color: #6b7280;
      font-size: 1rem;
      margin-bottom: 40px;
    }

    /* ── CARDS GRID ── */
    .blog-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
    }
    @media (max-width: 1024px) { .blog-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px)  { .blog-grid { grid-template-columns: 1fr; } }

    /* ── SINGLE CARD ── */
    .blog-card {
      background: #fff;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 2px 12px rgba(0,0,0,0.07);
      display: flex;
      flex-direction: column;
      transition: transform 0.22s ease, box-shadow 0.22s ease;
      text-decoration: none;
      color: inherit;
    }
    .blog-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.13);
    }

    /* Featured image */
    .blog-card-img {
  width: 100%;
  aspect-ratio: 16 / 9;
  object-fit: cover;
  display: block;
  background: #e5e7eb;;
}
    .blog-card-img-placeholder {
      width: 100%;
      aspect-ratio: 16 / 9;
      background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
    }

    /* Card body */
    .blog-card-body {
      padding: 20px 22px 22px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }

    /* Category badge */
    .blog-card-category {
      display: inline-block;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.08em;
      color: #3b82f6;
      text-transform: uppercase;
      margin-bottom: 10px;
    }

    /* Title */
    .blog-card-title {
      font-size: 1.1rem;
      font-weight: 700;
      color: #111827;
      line-height: 1.45;
      margin-bottom: 12px;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    /* Meta (author + date) */
    .blog-card-meta {
      font-size: 13px;
      color: #6b7280;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 6px;
      flex-wrap: wrap;
    }
    .blog-card-meta .sep { color: #d1d5db; }

    /* Excerpt */
    .blog-card-excerpt {
      font-size: 14px;
      color: #4b5563;
      line-height: 1.6;
      flex: 1;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      margin-bottom: 18px;
    }

    /* Read More */
    .blog-card-readmore {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 700;
      color: #1d4ed8;
      text-decoration: none;
      letter-spacing: 0.03em;
      text-transform: uppercase;
    }
    .blog-card-readmore i {
      font-size: 11px;
      transition: transform 0.2s;
    }
    .blog-card:hover .blog-card-readmore i {
      transform: translateX(4px);
    }

    /* ── PAGINATION ── */
    .blog-pagination {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      margin-top: 48px;
      flex-wrap: wrap;
    }
    .blog-pagination a,
    .blog-pagination span {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      border: 1px solid #e5e7eb;
      color: #374151;
      background: #fff;
      transition: all 0.18s;
    }
    .blog-pagination a:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; }
    .blog-pagination span.active { background: #3b82f6; color: #fff; border-color: #3b82f6; }
    .blog-pagination span.dots { border: none; background: transparent; cursor: default; }

    /* ── EMPTY STATE ── */
    .blog-empty {
      text-align: center;
      padding: 80px 20px;
      color: #6b7280;
    }
    .blog-empty .icon { font-size: 3rem; margin-bottom: 16px; }
    .blog-empty h3 { font-size: 1.3rem; color: #111827; margin-bottom: 8px; }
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

      <div class="menu-toggle" id="menuToggle">&#9776;</div>

      <nav class="nav" id="navMenu">
        <ul>
          <li><a href="https://emoji-kitchen.net/">Home</a></li>
          <li><a href="https://emoji-kitchen.net/emoji-combinations/">Kitchen Combos</a></li>
          <li><a href="https://emoji-kitchen.net/stranger-things-emoji/">Stranger Things</a></li>
          <li><a href="https://emoji-kitchen.net/blog/" class="nav-active">Blog</a></li>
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

  <!-- ===== BREADCRUMB ===== -->
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <div class="breadcrumb-inner">
      <a href="https://emoji-kitchen.net/">Home</a>
      <span class="sep">&rsaquo;</span>
      <span class="current">Blog</span>
    </div>
  </nav>

  <!-- ===== MAIN ===== -->
  <main>
    <section class="blog-section">
      <div class="blog-container">
        <p class="blog-subheading">Latest articles, guides &amp; emoji tips</p>

        <?php if (empty($paged_posts)): ?>
          <div class="blog-empty">
            <div class="icon">&#128196;</div>
            <h3>No posts found</h3>
            <p>Check back soon — new articles are on the way!</p>
          </div>
        <?php else: ?>

          <!-- CARDS GRID -->
          <div class="blog-grid">
            <?php foreach ($paged_posts as $post): ?>
              <a class="blog-card" href="<?= htmlspecialchars($post['slug']) ?>">

                <!-- Featured Image -->
                <?php if (!empty($post['image'])): ?>
                  <img
                    class="blog-card-img"
                    src="<?= htmlspecialchars($post['image']) ?>"
                    alt="<?= htmlspecialchars($post['title']) ?>"
                    loading="lazy"
                    width="600" height="338"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                  >
                  <div class="blog-card-img-placeholder" style="display:none;">&#128247;</div>
                <?php else: ?>
                  <div class="blog-card-img-placeholder">&#128247;</div>
                <?php endif; ?>

                <!-- Body -->
                <div class="blog-card-body">
                  <span class="blog-card-category"><?= htmlspecialchars($post['category']) ?></span>

                  <h2 class="blog-card-title"><?= htmlspecialchars($post['title']) ?></h2>

                  <div class="blog-card-meta">
                    <span>By <?= htmlspecialchars($post['author']) ?></span>
                    <span class="sep">|</span>
                    <time datetime="<?= htmlspecialchars($post['date_iso']) ?>"><?= htmlspecialchars($post['date']) ?></time>
                  </div>

                  <p class="blog-card-excerpt"><?= htmlspecialchars($post['excerpt']) ?></p>

                  <span class="blog-card-readmore">
                    READ MORE <i class="fa-solid fa-arrow-right"></i>
                  </span>
                </div>

              </a>
            <?php endforeach; ?>
          </div>

          <!-- PAGINATION -->
          <?php if ($total_pages > 1): ?>
            <nav class="blog-pagination" aria-label="Blog pagination">

              <?php if ($current_page > 1): ?>
                <a href="?page=<?= $current_page - 1 ?>" aria-label="Previous page">
                  <i class="fa-solid fa-chevron-left"></i>
                </a>
              <?php endif; ?>

              <?php
              $range = 2;
              for ($p = 1; $p <= $total_pages; $p++):
                if ($p === 1 || $p === $total_pages || abs($p - $current_page) <= $range):
                  if ($p === $current_page):
              ?>
                    <span class="active"><?= $p ?></span>
              <?php   elseif ($p < $current_page - $range - 1 || $p > $current_page + $range + 1): ?>
                    <!-- skip (handled by dots below) -->
              <?php   else: ?>
                    <a href="?page=<?= $p ?>"><?= $p ?></a>
              <?php
                  endif;
                elseif ($p === $current_page - $range - 1 || $p === $current_page + $range + 1):
              ?>
                  <span class="dots">&hellip;</span>
              <?php endif; endfor; ?>

              <?php if ($current_page < $total_pages): ?>
                <a href="?page=<?= $current_page + 1 ?>" aria-label="Next page">
                  <i class="fa-solid fa-chevron-right"></i>
                </a>
              <?php endif; ?>

            </nav>
          <?php endif; ?>

        <?php endif; ?>

      </div>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <footer class="footer">
    <div style="max-width:1200px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding:0 20px;">
      <p style="margin:0;">
        &copy; <?= $current_year ?> <?= htmlspecialchars($site_title) ?>. All Rights Reserved
      </p>
      <div>
        <a href="https://emoji-kitchen.net/privacy-policy/" style="color:#fff; margin:0 10px;">Privacy Policy</a>
        <a href="https://emoji-kitchen.net/disclaimer/"     style="color:#fff; margin:0 10px;">Disclaimer</a>
      </div>
      <div>
        <a href="https://www.facebook.com/emojikitchens/" target="_blank" rel="noopener" style="color:#fff; margin:0 8px; font-size:20px;"><i class="fa-brands fa-facebook"></i></a>
        <a href="https://x.com/EmojiKitchens"             target="_blank" rel="noopener" style="color:#fff; margin:0 8px; font-size:20px;"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="https://www.linkedin.com/in/emoji-kitchens" target="_blank" rel="noopener" style="color:#fff; margin:0 8px; font-size:20px;"><i class="fa-brands fa-linkedin"></i></a>
      </div>
    </div>
  </footer>

  <!-- ===== SCRIPTS ===== -->
  <script>
    // Mobile nav toggle
    document.getElementById("menuToggle")
      .addEventListener("click", () => {
        document.getElementById("navMenu").classList.toggle("active");
      });

    // Google Translate
    function googleTranslateElementInit() {
      new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
    }
    document.getElementById("languageSelect")
      .addEventListener("change", function () {
        const lang = this.value;
        const interval = setInterval(() => {
          const sel = document.querySelector(".goog-te-combo");
          if (sel) {
            sel.value = lang;
            sel.dispatchEvent(new Event("change"));
            clearInterval(interval);
          }
        }, 500);
      });
  </script>

  <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>
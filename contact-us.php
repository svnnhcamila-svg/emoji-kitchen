<?php
$page_title       = "Contact Us";
$page_description = "Get in touch with the Emoji Kitchen team. Ask questions, share feedback, or reach out for business inquiries. We're here to help!";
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

$meta_title       = "Contact Us";
$meta_description = "Get in touch with the Emoji Kitchen team. Ask questions, share feedback, or reach out for business inquiries. We're here to help!";
$robots           = "noindex, follow";
$canonical_url    = "https://emoji-kitchen.net/contact-us/";
$og_title         = "Contact Us";
$og_description   = "Get in touch with the Emoji Kitchen team. Ask questions, share feedback, or reach out for business inquiries. We're here to help!";
$og_image         = $settings['og_image'] ?? "https://emoji-kitchen.net/emoji.webp";

$favicon    = !empty($settings['favicon']) ? "https://emoji-kitchen.net/login-system/" . $settings['favicon'] : "https://emoji-kitchen.net/logo.png";
$logo       = !empty($settings['logo'])    ? "https://emoji-kitchen.net/login-system/" . $settings['logo']    : "";
$site_title = $settings['site_title'] ?? $page_title;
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
    .footer {
      background: var(--primary, black);
      color: #fff;
      padding: 20px;
      font-size: 14px;
      font-weight: 500;
    }
    .footer p {
      margin: 0;
      color: #fff;
      text-align: center;
    }
    :root {
      --black: #0d0d0d;
      --white: #ffffff;
      --gray-100: #f5f5f5;
      --gray-200: #e8e8e8;
      --gray-400: #b0b0b0;
      --gray-600: #6b6b6b;
      --gray-800: #2e2e2e;
      --green: #1D9E75;
      --error: #c0392b;
      --font: 'Segoe UI', system-ui, sans-serif;
      --font-main: 'Segoe UI', system-ui, sans-serif;
      --radius-sm: 8px;
      --radius-md: 12px;
      --radius-lg: 16px;
      --transition: 0.2s ease;
    }

    /* ---- Info Cards ---- */
    .contact-section {
      max-width: 860px;
      margin: 0 auto;
      padding: 3rem 2rem;
    }

    .info-cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      margin-bottom: 3rem;
    }

    .info-card {
      background: var(--gray-100);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-md);
      padding: 1.5rem 1rem;
      text-align: center;
      transition: border-color var(--transition), box-shadow var(--transition);
    }

    .info-card:hover {
      border-color: var(--gray-400);
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    }

    .info-icon {
      font-size: 1.4rem;
      color: var(--black);
      margin-bottom: 10px;
    }

    .info-label {
      font-size: 0.72rem;
      color: var(--gray-600);
      text-transform: uppercase;
      letter-spacing: 0.6px;
      margin-bottom: 8px;
      font-family: var(--font);
    }

    .info-value {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--black);
      font-family: var(--font);
    }

    /* ---- Live Chat Button ---- */
    .chat-open-btn {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: var(--black);
      color: var(--white);
      border: none;
      border-radius: 999px;
      padding: 9px 18px;
      font-size: 0.88rem;
      font-weight: 600;
      font-family: var(--font);
      cursor: pointer;
      transition: background var(--transition), transform 0.1s;
    }

    .chat-open-btn:hover { background: var(--gray-800); }
    .chat-open-btn:active { transform: scale(0.97); }

    .status-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--green);
      flex-shrink: 0;
    }

    /* =============================================
       CHAT OVERLAY & POPUP
       ============================================= */
    .chat-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
      z-index: 9999;
      align-items: flex-end;
      justify-content: flex-end;
      padding: 2rem;
      animation: fadeIn 0.2s ease;
    }

    .chat-overlay.open { display: flex; }

    @keyframes fadeIn {
      from { opacity: 0; }
      to   { opacity: 1; }
    }

    .chat-popup {
      background: var(--white);
      border-radius: var(--radius-lg);
      width: 340px;
      overflow: hidden;
      box-shadow: 0 8px 40px rgba(0, 0, 0, 0.18);
      animation: slideUp 0.25s ease;
    }

    @keyframes slideUp {
      from { transform: translateY(20px); opacity: 0; }
      to   { transform: translateY(0);    opacity: 1; }
    }

    .chat-popup-header {
      background: var(--black);
      color: var(--white);
      padding: 14px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .chat-popup-header-left { display: flex; align-items: center; gap: 10px; }

    .chat-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      color: var(--white);
      flex-shrink: 0;
    }

    .chat-popup-title { font-size: 13px; font-weight: 700; font-family: var(--font); }

    .chat-popup-status {
      font-size: 11px;
      color: rgba(255, 255, 255, 0.6);
      display: flex;
      align-items: center;
      gap: 5px;
      margin-top: 2px;
      font-family: var(--font);
    }

    .online-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--green);
      flex-shrink: 0;
    }

    .chat-close-btn {
      background: none;
      border: none;
      color: rgba(255, 255, 255, 0.6);
      font-size: 18px;
      cursor: pointer;
      padding: 4px;
      line-height: 1;
      transition: color var(--transition);
    }

    .chat-close-btn:hover { color: var(--white); }

    .chat-messages {
      height: 260px;
      overflow-y: auto;
      padding: 14px;
      display: flex;
      flex-direction: column;
      gap: 10px;
      background: var(--gray-100);
    }

    .chat-messages::-webkit-scrollbar { width: 4px; }
    .chat-messages::-webkit-scrollbar-thumb { background: var(--gray-400); border-radius: 4px; }

    .chat-msg { display: flex; flex-direction: column; max-width: 84%; }
    .chat-msg.bot  { align-self: flex-start; }
    .chat-msg.user { align-self: flex-end; align-items: flex-end; }

    .chat-bubble {
      padding: 9px 12px;
      border-radius: 12px;
      font-size: 13px;
      line-height: 1.5;
      font-family: var(--font);
      background: var(--white);
      color: var(--black);
      border: 1px solid var(--gray-200);
    }

    .chat-msg.user .chat-bubble {
      background: var(--black);
      color: var(--white);
      border-color: transparent;
    }

    .chat-typing { display: none; padding: 0 14px 8px; background: var(--gray-100); }
    .chat-typing.show { display: block; }

    .typing-inner {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: 12px;
      padding: 9px 13px;
    }

    .typing-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--gray-400);
      animation: typingBounce 1.2s infinite;
      display: inline-block;
    }

    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typingBounce {
      0%, 60%, 100% { transform: translateY(0); }
      30%            { transform: translateY(-5px); }
    }

    .chat-input-area {
      display: flex;
      align-items: flex-end;
      gap: 8px;
      padding: 10px 12px;
      border-top: 1px solid var(--gray-200);
      background: var(--white);
    }

    .chat-input-area textarea {
      flex: 1;
      background: var(--gray-100);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-sm);
      padding: 9px 11px;
      font-size: 13px;
      font-family: var(--font);
      color: var(--black);
      resize: none;
      outline: none;
      min-height: 36px;
      max-height: 90px;
      line-height: 1.45;
      transition: border-color var(--transition);
    }

    .chat-input-area textarea:focus       { border-color: var(--black); }
    .chat-input-area textarea::placeholder { color: var(--gray-400); }
    .chat-input-area textarea:disabled    { opacity: 0.5; cursor: not-allowed; }

    .chat-send-btn {
      width: 36px;
      height: 36px;
      border-radius: var(--radius-sm);
      background: var(--black);
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      color: var(--white);
      font-size: 14px;
      transition: opacity var(--transition), transform 0.1s;
    }

    .chat-send-btn:hover    { opacity: 0.8; }
    .chat-send-btn:active   { transform: scale(0.95); }
    .chat-send-btn:disabled { opacity: 0.3; cursor: not-allowed; }

    /* ---- Form Wrapper ---- */
    .form-wrapper {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      padding: 2.5rem;
    }

    .form-header {
      margin-bottom: 2rem;
      padding-bottom: 1.25rem;
      border-bottom: 1px solid var(--gray-200);
    }

    .form-header h2 { font-size: 1.3rem; font-weight: 700; color: var(--black); margin-bottom: 4px; }
    .form-header p  { font-size: 0.85rem; color: var(--gray-600); }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

    .form-group { display: flex; flex-direction: column; gap: 7px; margin-bottom: 1.25rem; }
    .form-group:last-of-type { margin-bottom: 0; }

    label {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--gray-800);
      display: flex;
      align-items: center;
      gap: 6px;
      font-family: var(--font-main);
    }

    .req-star { color: var(--error); font-size: 0.8rem; }

    .optional-tag {
      font-size: 0.75rem;
      font-weight: 400;
      color: var(--gray-400);
      background: var(--gray-100);
      border: 1px solid var(--gray-200);
      border-radius: 4px;
      padding: 1px 7px;
      margin-left: 4px;
    }

    input[type="text"],
    input[type="email"],
    textarea {
      width: 100%;
      background: var(--gray-100);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-sm);
      padding: 11px 14px;
      font-size: 0.9rem;
      font-family: var(--font-main);
      color: var(--black);
      outline: none;
      transition: border-color var(--transition), background var(--transition), box-shadow var(--transition);
    }

    input[type="text"]::placeholder,
    input[type="email"]::placeholder,
    textarea::placeholder { color: var(--gray-400); }

    input[type="text"]:focus,
    input[type="email"]:focus,
    textarea:focus {
      background: var(--white);
      border-color: var(--black);
      box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.08);
    }

    input.input-error,
    textarea.input-error { border-color: var(--error); background: #fff8f8; }

    textarea { min-height: 130px; resize: vertical; line-height: 1.6; }

    .error-msg { font-size: 0.8rem; color: var(--error); display: none; font-family: var(--font-main); }
    .error-msg.show { display: block; }

    .submit-btn {
      width: 100%;
      margin-top: 1.75rem;
      padding: 13px 24px;
      background: var(--black);
      color: var(--white);
      border: 2px solid var(--black);
      border-radius: var(--radius-sm);
      font-size: 0.95rem;
      font-weight: 600;
      font-family: var(--font-main);
      cursor: pointer;
      letter-spacing: 0.3px;
      transition: background var(--transition), color var(--transition), transform 0.1s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .submit-btn:hover  { background: var(--gray-800); }
    .submit-btn:active { transform: scale(0.99); }

    .success-wrapper {
      display: none;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 4rem 2rem;
      background: var(--gray-100);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
    }

    .success-icon { font-size: 3.5rem; color: var(--black); margin-bottom: 1.25rem; }
    .success-wrapper h2 { font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem; }
    .success-wrapper p  { font-size: 0.95rem; color: var(--gray-600); line-height: 1.6; margin-bottom: 2rem; }

    .back-btn {
      padding: 11px 24px;
      background: transparent;
      color: var(--black);
      border: 1.5px solid var(--black);
      border-radius: var(--radius-sm);
      font-size: 0.9rem;
      font-weight: 600;
      font-family: var(--font-main);
      cursor: pointer;
      transition: background var(--transition), color var(--transition);
    }

    .back-btn:hover { background: var(--black); color: var(--white); }

    /* ---- Responsive ---- */
    @media (max-width: 768px) {
      .info-cards   { grid-template-columns: 1fr; gap: 12px; }
      .form-row     { grid-template-columns: 1fr; gap: 0; }
      .form-wrapper { padding: 1.75rem 1.25rem; }
    }

    @media (max-width: 480px) {
      .chat-overlay { padding: 0; align-items: flex-end; justify-content: center; }
      .chat-popup   { width: 100%; border-radius: var(--radius-lg) var(--radius-lg) 0 0; }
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

  <!-- HERO -->
  <section class="emoji-section">
    <div class="emoji-content">
      <h1>Contact Us</h1>
      <p>
        We'd love to hear from you! Whether you have a question, suggestion, feedback, or want to share your favorite
        emoji combinations, the Emoji Kitchen team is here to help.
      </p>
    </div>
  </section>

  <section class="kitchen-info">
    <div class="info-container">
      <h2>Get in Touch</h2>
      <p>
        If you have any questions or need assistance, feel free to get in touch with us. You can contact us through
        email for detailed inquiries or use our live chat option for quick support and instant responses. Our team is
        always ready to help you and provide the best possible assistance.
      </p>
    </div>
  </section>

  <!-- MAIN -->
  <main class="contact-main">

    <!-- Info Cards -->
    <div class="info-cards">
      <div class="info-card">
        <div class="info-icon"><i class="fa-regular fa-envelope"></i></div>
        <div class="info-label">Email us at</div>
        <div class="info-value">📧 <a href="mailto:emojikitchencombo@gmail.com">emojikitchencombo@gmail.com</a></div>
      </div>
      <div class="info-card">
        <div class="info-icon"><i class="fa-regular fa-comment-dots"></i></div>
        <div class="info-label">Live chat</div>
        <button class="chat-open-btn" id="chatOpenBtn">
          <span class="status-dot"></span>
          <i class="fa-solid fa-robot"></i>
          Live Chat
        </button>
      </div>
      <div class="info-card">
        <div class="info-icon"><i class="fa-solid fa-headset"></i></div>
        <div class="info-label">Support hours</div>
        <div class="info-value">24/7</div>
      </div>
    </div>

    <!-- CHAT POPUP OVERLAY -->
    <div class="chat-overlay" id="chatOverlay">
      <div class="chat-popup" id="chatPopup">
        <div class="chat-popup-header">
          <div class="chat-popup-header-left">
            <div class="chat-avatar"><i class="fa-solid fa-robot"></i></div>
            <div>
              <div class="chat-popup-title">EmojiKitchen Support</div>
              <div class="chat-popup-status">
                <span class="online-dot"></span> Online now
              </div>
            </div>
          </div>
          <button class="chat-close-btn" id="chatCloseBtn" aria-label="Close chat">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="chat-messages" id="chatMessages">
          <div class="chat-msg bot">
            <div class="chat-bubble">Hi! How can I help you today? Ask me anything about EmojiKitchen.</div>
          </div>
        </div>

        <div class="chat-typing" id="chatTyping">
          <div class="typing-inner">
            <span class="typing-dot"></span>
            <span class="typing-dot"></span>
            <span class="typing-dot"></span>
          </div>
        </div>

        <div class="chat-input-area">
          <textarea id="chatInput" placeholder="Type your message..." rows="1"></textarea>
          <button class="chat-send-btn" id="chatSendBtn" aria-label="Send message">
            <i class="fa-solid fa-paper-plane"></i>
          </button>
        </div>
      </div>
    </div>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Follow Us on Social Media</h2>
        <p>
          Follow us on Twitter/X and Facebook to stay updated with the latest emoji combinations, news, and creative
          content from Emoji Kitchens.
        </p>
        <ul>
          <li>🐦 Twitter/X: <a href="https://x.com/EmojiKitchens" target="_blank">https://x.com/EmojiKitchens</a></li>
          <li>📘 Facebook: <a href="https://www.facebook.com/emojikitchens/" target="_blank">https://www.facebook.com/emojikitchens/</a></li>
        </ul>
      </div>
    </section>

    <section class="kitchen-info">
      <div class="info-container">
        <h2>Business &amp; Partnership Inquiries</h2>
        <p>For collaborations, promotions, or business-related inquiries, please contact us at:</p>
        <p>📧 <a href="mailto:emojikitchencombo@gmail.com">emojikitchencombo@gmail.com</a></p>
      </div>
    </section>

    <!-- Contact Form -->
    <div class="form-wrapper" id="formWrapper">
      <div class="form-header">
        <h2>Send us a message</h2>
        <p>Fields marked with <span class="req-star">*</span> are required.</p>
      </div>

      <form id="contactForm" novalidate>
        <div class="form-row">
          <div class="form-group">
            <label for="name">Your Name <span class="req-star">*</span></label>
            <input type="text" id="name" name="name" placeholder="e.g. Olvia Smith" autocomplete="name">
            <span class="error-msg" id="nameError">Please enter your name.</span>
          </div>
          <div class="form-group">
            <label for="email">Your Email <span class="req-star">*</span></label>
            <input type="email" id="email" name="email" placeholder="e.g. olivia@example.com" autocomplete="email">
            <span class="error-msg" id="emailError">Please enter a valid email.</span>
          </div>
        </div>

        <div class="form-group">
          <label for="subject">Subject <span class="req-star">*</span></label>
          <input type="text" id="subject" name="subject" placeholder="What is this about?">
          <span class="error-msg" id="subjectError">Please enter a subject.</span>
        </div>

        <div class="form-group">
          <label for="message">
            Your Message
            <span class="optional-tag">optional</span>
          </label>
          <textarea id="message" name="message" placeholder="Tell us more — we're listening..."></textarea>
        </div>

        <button type="submit" class="submit-btn">
          Send Message &nbsp;<i class="fa-solid fa-paper-plane"></i>
        </button>
      </form>
    </div>

    <!-- Success Message -->
    <div class="success-wrapper" id="successWrapper">
      <div class="success-icon"><i class="fa-solid fa-circle-check"></i></div>
      <h2>Message Sent!</h2>
      <p>Thank you for reaching out. We'll get back to you within 24 hours.</p>
      <button class="back-btn" onclick="resetForm()">Send another message</button>
    </div>

  </main>

  <!-- FOOTER -->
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

  <script src="https://emoji-kitchen.net/livechat.js"></script>

  <script>
    const menuToggle = document.getElementById("menuToggle");
    const navMenu    = document.getElementById("navMenu");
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

    // Form validation & submission
    const form = document.getElementById('contactForm');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      let valid = true;

      const name    = document.getElementById('name');
      const email   = document.getElementById('email');
      const subject = document.getElementById('subject');

      document.querySelectorAll('.error-msg').forEach(el => el.classList.remove('show'));
      document.querySelectorAll('input, textarea').forEach(el => el.classList.remove('input-error'));

      if (!name.value.trim()) {
        document.getElementById('nameError').classList.add('show');
        name.classList.add('input-error');
        valid = false;
      }

      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!email.value.trim() || !emailRegex.test(email.value.trim())) {
        document.getElementById('emailError').classList.add('show');
        email.classList.add('input-error');
        valid = false;
      }

      if (!subject.value.trim()) {
        document.getElementById('subjectError').classList.add('show');
        subject.classList.add('input-error');
        valid = false;
      }

      if (valid) {
        document.getElementById('formWrapper').style.display = 'none';
        document.getElementById('successWrapper').style.display = 'flex';
      }
    });

    function resetForm() {
      form.reset();
      document.getElementById('formWrapper').style.display  = 'block';
      document.getElementById('successWrapper').style.display = 'none';
    }
  </script>

  <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>
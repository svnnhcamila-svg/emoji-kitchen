<?php
include '../config.php';

$slug = $_GET['slug'] ?? '';
if(!$slug) { header("Location: index.php"); exit; }

$stmt = $conn->prepare("SELECT * FROM pages WHERE slug = ? AND status = 'published'");
$stmt->bind_param("s", $slug);
$stmt->execute();
$page = $stmt->get_result()->fetch_assoc();

if(!$page) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page['title']) ?> - Emoji Kitchen</title>
    <?php if(!empty($page['focus_keyword'])): ?>
    <meta name="keywords" content="<?= htmlspecialchars($page['focus_keyword']) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header id="mainHeader">
    <div class="header-container">
        <div class="logo">
            <span>EmojiKitchen</span>
            <img src="logo.png" alt="Emoji Kitchen">
        </div>
        <div class="menu-toggle" id="menuToggle">☰</div>
        <nav class="nav" id="navMenu">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="kitchencombos.php">Kitchen Combos</a></li>
                <li><a href="page.php?slug=about-us">About Us</a></li>
                <li><a href="page.php?slug=contact-us">Contact Us</a></li>
                <li><a href="blog.php">Blog</a></li>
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
    <section>
        <?php if(!empty($page['image'])): ?>
        <div class="kitchen-images">
            <img src="uploads/<?= htmlspecialchars($page['image']) ?>"
                 alt="<?= htmlspecialchars($page['alt_text'] ?? $page['title']) ?>">
        </div>
        <?php endif; ?>

        <h1><?= htmlspecialchars($page['title']) ?></h1>

        <div style="margin-top:16px;line-height:1.8;">
            <?= $page['content'] ?>
        </div>

        <?php if(!empty($page['publish_date'])): ?>
        <p style="font-size:12px;color:#999;margin-top:20px;">
            Published: <?= date('F d, Y', strtotime($page['publish_date'])) ?>
        </p>
        <?php endif; ?>
    </section>
</main>

<footer class="footer">
    <p>© 2026 Emoji Kitchen. All Rights Reserved</p>
</footer>

<script>
    const menuToggle = document.getElementById("menuToggle");
    const navMenu = document.getElementById("navMenu");
    menuToggle.addEventListener("click", () => {
        navMenu.classList.toggle("active");
    });

    const languageSelect = document.getElementById("languageSelect");
    languageSelect.addEventListener("change", function() {
        const lang = this.value;
        const interval = setInterval(() => {
            const googleSelect = document.querySelector(".goog-te-combo");
            if(googleSelect){
                googleSelect.value = lang;
                googleSelect.dispatchEvent(new Event("change"));
                clearInterval(interval);
            }
        }, 500);
    });
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>s
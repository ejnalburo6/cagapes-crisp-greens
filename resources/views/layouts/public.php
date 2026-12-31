<?php
/** @var string $pageTitle */
/** @var string $content */
$pageTitle = $pageTitle ?? "CAGAPE'S CRISP Greens | The Little Backyard Farm";
$content = $content ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#193829">
    <meta name="description" content="CAGAPE'S CRISP Greens — The Little Backyard Farm in Panabo City, growing fresh greens with care.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="/assets/css/app.css">
    <script src="/assets/js/app.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="/" aria-label="CAGAPE'S CRISP Greens home">
            <span class="brand-mark" aria-hidden="true">C</span>
            <span class="brand-copy"><strong>CAGAPE'S CRISP Greens</strong><small>The Little Backyard Farm</small></span>
        </a>
        <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="primary-navigation" aria-label="Toggle navigation">
            <span aria-hidden="true">☰</span>
        </button>
        <nav class="nav-links" id="primary-navigation" data-nav-menu aria-label="Main navigation">
            <a href="/our-story">Our Story</a>
            <a href="/our-farm">Our Farm</a>
            <a href="/growing-process">How We Grow</a>
            <a href="/recognitions">Recognitions</a>
            <a href="/gallery">Gallery</a>
            <a href="/shop" class="button button--small">Shop Greens</a>
        </nav>
    </div>
</header>
<main><?= $content ?></main>
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-title">CAGAPE'S CRISP Greens</div>
                <p>Small Beginnings. Meaningful Growth. Fresh Harvests.</p>
            </div>
            <div>
                <div class="footer-title">Explore</div>
                <div class="footer-links"><a href="/our-story">Our Story</a><a href="/growing-process">Growing Process</a><a href="/shop">Shop Greens</a><a href="/visit-our-farm">Visit the Farm</a></div>
            </div>
            <div>
                <div class="footer-title">Find the Farm</div>
                <p>Purok 1-C, Barangay New Malitbog, Panabo City, Davao del Norte, Philippines, 8105.</p>
                <p>Beside New Malitbog Covered Court. Visits by appointment.</p>
            </div>
        </div>
        <div class="footer-bottom"><span>© <?= date('Y') ?> CAGAPE'S CRISP Greens. All rights reserved.</span><span>Grown with care in Panabo City.</span></div>
    </div>
</footer>
</body>
</html>

<?php
require_once __DIR__ . '/helpers.php';
$pageTitle = $pageTitle ?? 'A little closer to the Himalayas';
$pageDescription = $pageDescription ?? 'Explore NepalStay rooms in Pokhara, Nepal, compare room details and nightly rates, and check availability for your dates.';
$robots = $robots ?? 'noindex, nofollow';
$canonicalUrl = isset($canonicalPath) && str_starts_with($robots, 'index')
    ? ns_site_url((string) $canonicalPath)
    : null;
$socialImage = ns_site_url('/Assets/images/bg-1600.webp');
$activeNav = $activeNav ?? '';
$isSignedIn = isset($_SESSION['user_id']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0C1713">
    <meta name="description" content="<?= ns_e($pageDescription) ?>">
    <meta name="robots" content="<?= ns_e($robots) ?>">
    <title><?= ns_e($pageTitle) ?> — NepalStay</title>
    <?php if ($canonicalUrl !== null): ?><link rel="canonical" href="<?= ns_e($canonicalUrl) ?>"><?php endif; ?>
    <meta property="og:site_name" content="NepalStay">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_NP">
    <meta property="og:title" content="<?= ns_e($pageTitle) ?> | NepalStay">
    <meta property="og:description" content="<?= ns_e($pageDescription) ?>">
    <meta property="og:image" content="<?= ns_e($socialImage) ?>">
    <?php if ($canonicalUrl !== null): ?><meta property="og:url" content="<?= ns_e($canonicalUrl) ?>"><?php endif; ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= ns_e($pageTitle) ?> | NepalStay">
    <meta name="twitter:description" content="<?= ns_e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= ns_e($socialImage) ?>">
    <?php if (!empty($preloadImage)): ?><link rel="preload" as="image" href="/Assets/images/bg-1024.webp" imagesrcset="/Assets/images/bg-640.webp 640w, /Assets/images/bg-1024.webp 1024w, /Assets/images/bg-1600.webp 1600w" imagesizes="100vw" type="image/webp" fetchpriority="high"><?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"></noscript>
    <style>
        :root{--ink:#111E19;--muted:#58655F;--paper:#FAF9F6;--white:#fff;--line:#E3E0D7;--sage:#F2F0EA;--gold:#9A743B;--serif:'Fraunces',Georgia,serif;--sans:'Plus Jakarta Sans',Arial,sans-serif}
        *,*:before,*:after{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--paper);color:var(--ink);font:15px/1.65 var(--sans)}h1,h2{font-family:var(--serif);text-wrap:balance}a{color:inherit;text-decoration:none}img{display:block;max-width:100%;object-fit:cover}.shell{width:min(1180px,calc(100% - 64px));margin-inline:auto}.site-header{position:sticky;z-index:20;top:0;height:76px;background:#FAF9F6E8;border-bottom:1px solid var(--line);backdrop-filter:blur(16px)}.nav-shell{height:100%;width:min(1320px,calc(100% - 48px));margin:auto;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:26px}.brand{display:inline-flex;align-items:center;gap:10px;white-space:nowrap;font-weight:700}.brand .icon{color:var(--gold)}.site-nav{display:flex;align-items:center;gap:28px}.site-nav>a{white-space:nowrap}.nav-actions{justify-self:end;display:flex;align-items:center;gap:20px}.button{background:#163329;color:#fff}.home-hero{position:relative;min-height:610px;display:flex;align-items:center;overflow:hidden;background:#0C1713;color:#fff}.home-hero>picture{position:absolute;inset:0;z-index:-1}.home-hero>picture img{width:100%;height:100%}.home-hero:after{position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,#0C1713E8 0%,#0C1713A8 48%,#0C171333 100%);content:""}.hero-content{padding-block:70px 110px}.stay-search{display:grid;grid-template-columns:1fr 1fr .8fr 1.1fr;align-items:end;gap:24px;padding:24px;background:#fff;border:1px solid var(--line);box-shadow:0 20px 55px #111E1920}.rooms-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:32px}
        @media(max-width:900px){.shell{width:calc(100% - 40px)}.site-header{height:64px}.nav-shell{width:calc(100% - 36px);display:flex;justify-content:space-between}.site-nav{display:none;position:absolute;top:63px;left:0;right:0;background:var(--paper);padding:20px}.site-nav.open{display:flex;flex-direction:column;align-items:stretch}.menu-toggle{display:flex}.rooms-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.stay-search{grid-template-columns:1fr 1fr}.home-hero{min-height:555px}}
        @media(max-width:640px){.shell{width:calc(100% - 36px)}.brand{font-size:20px}.home-hero{min-height:555px}.rooms-grid{grid-template-columns:1fr}.stay-search{grid-template-columns:1fr}.home-hero:after{background:linear-gradient(90deg,#0C1713E8,#0C1713A0)}}
    </style>
    <style>
        .nav-shell{display:flex;justify-content:space-between}.brand{flex:1}.site-nav{position:relative;display:flex;flex:2;justify-content:center;gap:clamp(16px,2.1vw,30px);padding-right:245px}.nav-actions{position:absolute;right:0;justify-self:auto}.menu-toggle{display:none}
        .home-hero>picture{z-index:0}.home-hero:after{z-index:1}.hero-content{position:relative;z-index:2}.hero-bottom{z-index:2}
        .search-wrap{position:relative;z-index:5;margin-top:-48px}.surface{background:#fff;border:1px solid var(--line);border-radius:1px;padding:32px}.room-photo{aspect-ratio:4/3;overflow:hidden}.room-photo picture{display:block;width:100%;height:100%}.room-photo img{width:100%;height:100%}
        @media(max-width:900px){.nav-shell{width:calc(100% - 40px)}.site-nav{position:absolute;top:63px;right:0;left:0;display:none;flex:none;padding:18px 22px 22px;background:var(--paper);border-bottom:1px solid var(--line)}.site-nav.open{display:flex;flex-direction:column;align-items:stretch}.menu-toggle{display:flex}.nav-actions{position:static;justify-content:space-between;margin-top:12px;padding-top:18px;border-top:1px solid var(--line)}.rooms-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.stay-search{grid-template-columns:1fr 1fr}.home-hero{min-height:555px}}
        @media(max-width:640px){.shell{width:calc(100% - 36px)}.brand{font-size:20px}.home-hero{min-height:555px}.rooms-grid{grid-template-columns:1fr}.stay-search{grid-template-columns:1fr}.search-wrap{margin-top:-24px}.hero-bottom{bottom:62px}.surface{padding:22px}}
    </style>
    <link rel="preload" as="style" href="/Assets/CSS/style.css?v=20261210" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="/Assets/CSS/style.css?v=20261210"></noscript>
    <script src="/Assets/JS/site.js?v=20261210" defer></script>
</head>
<body class="<?= ns_e($pageClass ?? '') ?>">
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <div class="nav-shell">
        <a class="brand" href="/" aria-label="NepalStay home"><?= ns_icon('mountain') ?><span>NepalStay</span></a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation"><span></span><span></span><span class="sr-only">Open navigation</span></button>
        <nav class="site-nav" id="site-navigation" aria-label="Main navigation">
            <?php foreach (['home' => ['/', 'Home'], 'rooms' => ['/rooms', 'Our rooms'], 'about' => ['/about', 'Our story'], 'contact' => ['/contact', 'Contact']] as $key => [$url, $label]): ?>
                <a href="<?= $url ?>" <?= $activeNav === $key ? 'aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
            <div class="nav-actions">
                <a class="nav-account" href="<?= $isSignedIn ? '/profile' : '/login' ?>"><?= ns_icon('user') ?><span><?= $isSignedIn ? 'My account' : 'Sign in' ?></span></a>
                <a class="button button-small" href="/booking">Book a stay <?= ns_icon('arrow') ?></a>
            </div>
        </nav>
    </div>
</header>

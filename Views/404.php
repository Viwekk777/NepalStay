<?php
$pageTitle = 'Page not found';
$pageDescription = 'The page you requested could not be found.';
$robots = 'noindex, nofollow';
require __DIR__ . '/partials/header.php';
?>
<main id="main" class="shell">
    <header class="page-heading">
        <p class="eyebrow">404 · Page not found</p>
        <h1>We couldn’t find that page.</h1>
        <p>It may have moved, or the address may be incorrect. Explore the available rooms or return to the homepage.</p>
        <a class="button" href="/rooms">Explore rooms <?= ns_icon('arrow') ?></a>
    </header>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>

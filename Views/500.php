<?php
$pageTitle = 'Something went wrong';
$pageDescription = 'NepalStay could not complete this request. Please try again later.';
$robots = 'noindex, nofollow';
require __DIR__ . '/partials/header.php';
?>
<main id="main" class="shell">
    <header class="page-heading">
        <p class="eyebrow">A temporary problem</p>
        <h1>We couldn’t load this page.</h1>
        <p>Please try again shortly, or return to the homepage.</p>
        <a class="button" href="/">Return home <?= ns_icon('arrow') ?></a>
    </header>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>

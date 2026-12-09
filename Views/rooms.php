<?php
$pageTitle = 'Rooms in Pokhara, Nepal';
$pageDescription = 'Browse NepalStay rooms in Pokhara, Nepal. Compare room details, guest capacity and listed nightly rates, then check availability for your travel dates.';
$canonicalPath = '/rooms';
$robots = $robots ?? 'index, follow';
$activeNav = 'rooms';
require __DIR__ . '/partials/header.php';
?>
<main id="main" class="shell"><header class="page-heading"><p class="eyebrow">The stay collection · Pokhara, Nepal</p><h1>Explore rooms in Pokhara, Nepal.</h1><p>Compare room details, guest capacity and listed nightly rates. Choose your dates to check availability.</p></header><div class="listing-search"><?php require __DIR__.'/partials/errors.php'; require __DIR__.'/partials/search-form.php'; ?></div><div class="listing-meta"><span><?= count($rooms ?? []) ?> <?= empty($checkIn) ? 'rooms to explore' : 'rooms available for your search' ?></span><?php if(!empty($checkIn)): ?><a class="text-link" href="/rooms">View all rooms</a><?php else: ?><span>Prices in NPR · per night</span><?php endif; ?></div><section class="rooms-grid" style="padding-bottom:65px" aria-label="Room collection"><?php foreach($rooms ?? [] as $room) require __DIR__.'/partials/room-card.php'; ?></section><?php if(empty($rooms)): ?><div class="empty-state" style="margin-bottom:65px"><?= ns_icon('calendar') ?><h2>No rooms are available</h2><p>Try different dates or a different number of guests to find your stay.</p><a class="button button-outline" href="/rooms">Explore all rooms</a></div><?php endif; ?></main><?php require __DIR__.'/partials/footer.php'; ?>
<?php
$pageTitle = $room['title'] . ' in Pokhara, Nepal';
$pageDescription = sprintf(
        'View %s in Pokhara, Nepal, including room details, guest capacity for up to %d guests and its listed nightly rate. Check availability for your dates.',
        $room['title'],
        (int)$capacity
);
$canonicalPath = '/room?' . http_build_query(['room_id' => (int)$room['id']]);
$robots = 'index, follow';
$activeNav = 'rooms';
require __DIR__ . '/partials/header.php';
$roomImages = $images ?: [['image_path' => '/Assets/images/DoubleSuite.webp']];
$amenityItems = is_array($amenities) ? $amenities : preg_split('/[,\n]+/', (string)$amenities);
$mainImage = ns_image_details($roomImages[0]['image_path']);
?>
    <main id="main" class="shell">
        <header class="page-heading">
            <div class="crumb"><a href="/rooms">Our rooms</a><span>/</span><span><?= ns_e($room['title']) ?></span>
            </div>
            <div class="detail-title-row">
                <div><p class="eyebrow">A space of your own · Up to <?= (int)$capacity ?> guests</p>
                    <h1><?= ns_e($title) ?></h1></div>
                <p class="detail-price"><strong>NPR <?= ns_money($price) ?></strong> per night</p></div>
        </header>
        <div class="detail-gallery"><img class="detail-main-image" src="<?= ns_e($mainImage['src']) ?>"
                                         <?= count($roomImages) === 1 && $mainImage['srcset'] !== '' ? 'srcset="' . ns_e($mainImage['srcset']) . '" sizes="' . ns_e($mainImage['sizes']) . '"' : '' ?>
                                         width="<?= (int)$mainImage['width'] ?>" height="<?= (int)$mainImage['height'] ?>"
                                         alt="<?= ns_e($title) ?>" fetchpriority="high" decoding="sync"><?php if (count($roomImages) > 1): ?>
                <div class="gallery-thumbs"><?php foreach ($roomImages as $i => $im): ?>
                    <?php $thumbImage = ns_image_details($im['image_path']); ?>
                    <button type="button" data-gallery-image="<?= ns_e($im['image_path']) ?>"
                            aria-label="View room photo <?= $i + 1 ?>"aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
                    <img src="<?= ns_e($thumbImage['src']) ?>" <?= $thumbImage['srcset'] !== '' ? 'srcset="' . ns_e($thumbImage['srcset']) . '" sizes="96px"' : '' ?>
                         width="<?= (int)$thumbImage['width'] ?>" height="<?= (int)$thumbImage['height'] ?>" alt=""
                         loading="lazy" decoding="async"></button><?php endforeach; ?></div><?php endif; ?>
        </div>
        <div class="detail-layout">
            <section class="detail-copy"><p class="eyebrow">Settle in</p>
                <h2>Make yourself at home.</h2>
                <p><?= nl2br(ns_e($room['description'])) ?></p>
                <h3>Room details</h3>
                <ul class="amenities">
                    <li><?= ns_icon('user') ?> Up to <?= (int)$capacity ?>guests
                    </li><?php foreach ($amenityItems as $item): if (trim((string)$item) === '') continue; ?>
                        <li><?= ns_icon('check') ?> <?= ns_e(trim((string)$item)) ?></li><?php endforeach; ?></ul>
                <div class="info-note"><strong>A clear next step</strong>Choose your dates, then add your guest details.
                    Your reservation status is shown after submission.
                </div>
            </section>
            <aside class="surface reservation-panel"><h2>A stay to look forward to.</h2>
                <p>Choose your dates to start your reservation.</p>
                <form action="/booking" method="GET" class="form-grid" data-date-form><input type="hidden"
                                                                                             name="room_id"
                                                                                             value="<?= (int)$room['id'] ?>">
                    <div class="field"><label for="detail-in">Check-in</label><input id="detail-in" type="date"
                                                                                     name="check_in"
                                                                                     value="<?= ns_e(ns_input($_GET, 'check_in')) ?>"
                                                                                     min="<?= date('Y-m-d') ?>" required
                                                                                     data-check-in></div>
                    <div class="field"><label for="detail-out">Check-out</label><input id="detail-out" type="date"
                                                                                       name="check_out"
                                                                                       value="<?= ns_e(ns_input($_GET, 'check_out')) ?>"
                                                                                       min="<?= date('Y-m-d') ?>"
                                                                                       required data-check-out></div>
                    <div class="field span-full"><label for="detail-guests">Guests</label><input id="detail-guests"
                                                                                                 type="number"
                                                                                                 name="num_guests"
                                                                                                 value="<?= max(1, (int)ns_input($_GET, 'num_guests', '1')) ?>"
                                                                                                 min="1"
                                                                                                 max="<?= (int)$capacity ?>"
                                                                                                 required><small>Space
                            for up to <?= (int)$capacity ?> guests.</small></div>
                    <button class="button span-full" type="submit">Continue to
                        reservation <?= ns_icon('arrow') ?></button>
                </form>
            </aside>
        </div>
    </main>
    <script type="application/ld+json"><?= json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                        [
                                '@type' => 'ListItem',
                                'position' => 1,
                                'name' => 'Home',
                                'item' => ns_site_url('/'),
                        ],
                        [
                                '@type' => 'ListItem',
                                'position' => 2,
                                'name' => 'Rooms in Pokhara',
                                'item' => ns_site_url('/rooms'),
                        ],
                        [
                                '@type' => 'ListItem',
                                'position' => 3,
                                'name' => (string)$room['title'],
                                'item' => ns_site_url($canonicalPath),
                        ],
                ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<?php require __DIR__ . '/partials/footer.php'; ?>
<?php
$pageTitle = 'About NepalStay in Pokhara';
$pageDescription = 'Learn about NepalStay, a room-booking website for stays in Pokhara, Nepal. Explore available rooms, compare details, and plan your dates.';
$canonicalPath = '/about';
$robots = 'index, follow';
$activeNav = 'about';
require __DIR__ . '/partials/header.php';
?>
    <main id="main">
    <section class="shell about-hero">
        <div><p class="eyebrow">The NepalStay feeling</p>
            <h1>Go somewhere.<br>Feel at home.</h1>
            <p>Travel is more than the places we see. It is the way a morning feels, the conversations we remember, and
                the comfort of having somewhere to return to.</p>
            <p>NepalStay brings that idea to your time in Pokhara: a place to settle in, slow down, and make the journey
                your own.</p></div>
        <picture>
            <source srcset="/Assets/images/bg-640.webp 640w, /Assets/images/bg-1024.webp 1024w, /Assets/images/bg-1600.webp 1600w" sizes="(max-width: 640px) 100vw, 50vw" type="image/webp">
            <img src="/Assets/images/bg.jpg" alt="Green hills and distant mountain peaks" width="1920" height="960" fetchpriority="high" decoding="async"></picture>
    </section>
    <section class="story-section section">
        <div class="shell">
            <div class="section-heading">
                <div><p class="eyebrow">What we care about</p>
                    <h2>Simple things.<br>Thoughtfully considered.</h2></div>
            </div>
            <div class="values-grid">
                <div><span class="value-number">01 / A sense of place</span>
                    <h3>Rooted in Nepal</h3>
                    <p>Let Pokhara set the pace. Leave space in your plans for the landscape, the neighbourhood, and the
                        unexpected.</p></div>
                <div><span class="value-number">02 / Room to be yourself</span>
                    <h3>Your own rhythm</h3>
                    <p>Whether you are travelling together or taking a moment alone, choose a room that fits your
                        journey.</p></div>
                <div><span class="value-number">03 / A clearer journey</span>
                    <h3>Less to figure out</h3>
                    <p>Explore room details, compare prices, check dates, and see your reservation status in one
                        place.</p></div>
            </div>
        </div>
    </section>
    <section class="shell section">
        <div class="destination-banner">
            <div><p class="eyebrow">Come find your place</p>
                <h2>Every good journey<br>starts with a little curiosity.</h2></div>
            <a class="button button-light" href="/rooms">Explore the rooms <?= ns_icon('arrow') ?></a></div>
    </section></main><?php require __DIR__ . '/partials/footer.php'; ?>
<?php $pageTitle = 'Welcome back.';
require __DIR__ . '/partials/header.php'; ?>
    <main id="main" class="auth-layout">
    <aside class="auth-visual"><picture><source srcset="/Assets/images/bg-640.webp 640w, /Assets/images/bg-1024.webp 1024w, /Assets/images/bg-1600.webp 1600w" sizes="(max-width: 900px) 100vw, 50vw" type="image/webp"><img src="/Assets/images/bg.jpg" width="1920" height="960" alt="A peaceful Himalayan setting" fetchpriority="high" decoding="async"></picture>
        <div><p class="eyebrow">Your NepalStay</p>
            <h2>Good to have you back.</h2>
            <p>Make room for new places, familiar comforts, and moments worth keeping.</p></div>
    </aside>
    <section class="auth-content">
        <div class="auth-content-inner"><p class="eyebrow">Your next stay awaits</p>
            <h1>Welcome back.</h1>
            <p class="auth-intro">Sign in to see your reservations and manage your
                details.</p><?php require __DIR__ . '/partials/errors.php'; ?>
            <form class="form-grid" action="/login" method="POST">
                <div class="field span-full"><label for="email">Email address</label><input id="email" name="email"
                                                                                            type="email"
                                                                                            autocomplete="email"
                                                                                            value="<?= ns_e(ns_input($old ?? [], 'email')) ?>"
                                                                                            required></div>
                <div class="field span-full"><label for="password">Password</label>
                    <div class="password-wrap"><input id="password" name="password" type="password"
                                                      autocomplete="current-password" required>
                        <button type="button" class="password-toggle" data-toggle-password="password"
                                aria-pressed="false">Show
                        </button>
                    </div>
                </div>
                <div class="span-full" style="text-align:right"><a class="text-link" href="/forgot-password">Forgot
                        password?</a></div>
                <button class="button span-full" type="submit">Sign in <?= ns_icon('arrow') ?></button>
            </form>
            <p class="auth-switch">New to NepalStay? <a href="/register">Create an account</a></p></div>
    </section></main><?php require __DIR__ . '/partials/footer.php'; ?>
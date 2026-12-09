<?php $pageTitle = 'Create your account';
require __DIR__ . '/partials/header.php'; ?>
    <main id="main" class="auth-layout">
    <aside class="auth-visual"><picture><source srcset="/Assets/images/bg-640.webp 640w, /Assets/images/bg-1024.webp 1024w, /Assets/images/bg-1600.webp 1600w" sizes="(max-width: 900px) 100vw, 50vw" type="image/webp"><img src="/Assets/images/bg.jpg" width="1920" height="960" alt="A peaceful Himalayan setting" fetchpriority="high" decoding="async"></picture>
        <div><p class="eyebrow">Your NepalStay</p>
            <h2>A little closer to your next escape.</h2>
            <p>Make room for new places, familiar comforts, and moments worth keeping.</p></div>
    </aside>
    <section class="auth-content">
        <div class="auth-content-inner"><p class="eyebrow">Join the journey</p>
            <h1>Create your account</h1>
            <p class="auth-intro">Keep your future reservations together. We will email you a code to verify your
                account.</p><?php require __DIR__ . '/partials/errors.php'; ?>
            <form class="form-grid" action="/register" method="POST">
                <div class="field span-full"><label for="name">Full name</label><input id="name" name="name"
                                                                                       autocomplete="name"
                                                                                       value="<?= ns_e(ns_input($old ?? [], 'name')) ?>"
                                                                                       required></div>
                <div class="field span-full"><label for="phone">Phone number</label><input id="phone" name="phone"
                                                                                           type="tel" autocomplete="tel"
                                                                                           value="<?= ns_e(ns_input($old ?? [], 'phone')) ?>"
                                                                                           required></div>
                <div class="field span-full"><label for="email">Email address</label><input id="email" name="email"
                                                                                            type="email"
                                                                                            autocomplete="email"
                                                                                            value="<?= ns_e(ns_input($old ?? [], 'email')) ?>"
                                                                                            required></div>
                <div class="field span-full"><label for="password">Password</label>
                    <div class="password-wrap"><input id="password" name="password" type="password"
                                                      autocomplete="new-password" required minlength="8"
                                                      aria-describedby="password-help">
                        <button type="button" class="password-toggle" data-toggle-password="password"
                                aria-pressed="false">Show
                        </button>
                    </div>
                    <small id="password-help">Use 8+ characters with uppercase and lowercase letters, a number, and a
                        special character. No spaces.</small></div>
                <div class="field span-full"><label for="password_confirmation">Confirm password</label><input
                            id="password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password" minlength="8" required></div>
                <button class="button span-full" type="submit">Create account <?= ns_icon('arrow') ?></button>
            </form>
            <p class="auth-switch">Already have an account? <a href="/login">Sign in</a></p></div>
    </section></main><?php require __DIR__ . '/partials/footer.php'; ?>
<?php
/**
 * T&C Banking - About page.
 * Frontend only: static company information, no forms and no data.
 */

$pageTitle  = 'About';
$activePage = 'about';

require_once __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/about.css">

<div class="container about-page">

    <!-- ============ Intro ============ -->
    <section class="about-intro" aria-labelledby="about-heading">
        <p class="about-label">About T&amp;C Banking</p>
        <h1 class="about-title" id="about-heading">Banking that is clear, calm and secure</h1>
        <p class="about-lede">T&amp;C Banking brings everyday accounts, transfers, cards and loans together in one place, so you always know where you stand.</p>
    </section>

    <!-- ============ Our story ============ -->
    <section class="about-section about-story" aria-labelledby="about-story-heading">
        <h2 class="about-h2" id="about-story-heading">Our story</h2>
        <div class="about-story__body">
            <p>T&amp;C Banking was created around a simple idea: managing money should feel straightforward. We bring everyday banking together in one place, so you can see your balances, move money and plan ahead with confidence.</p>
            <p>Every screen is designed to be clear and easy to use on any device. We show you what things cost before you commit, and we keep our language plain, so there is nothing to decode and nothing hidden.</p>
        </div>
    </section>

    <!-- ============ Values ============ -->
    <section class="about-section" aria-labelledby="about-values-heading">
        <h2 class="about-h2" id="about-values-heading">What we stand for</h2>
        <div class="about-values">

            <article class="about-card">
                <span class="about-card__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                </span>
                <h3 class="about-card__title">Security</h3>
                <p class="about-card__text">Protecting your information and your money comes first in every decision we make.</p>
            </article>

            <article class="about-card">
                <span class="about-card__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </span>
                <h3 class="about-card__title">Transparency</h3>
                <p class="about-card__text">Clear terms and no surprises. You see the figures before you agree to anything.</p>
            </article>

            <article class="about-card">
                <span class="about-card__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 12h16"/>
                        <path d="M14 6l6 6-6 6"/>
                    </svg>
                </span>
                <h3 class="about-card__title">Simplicity</h3>
                <p class="about-card__text">Everyday tasks should take a few steps, not a few screens.</p>
            </article>

            <article class="about-card">
                <span class="about-card__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a8 8 0 0 1-11.5 7.2L4 20l1-4.5A8 8 0 1 1 21 12z"/>
                    </svg>
                </span>
                <h3 class="about-card__title">Support</h3>
                <p class="about-card__text">Help should be easy to find and easy to understand when you need it.</p>
            </article>

        </div>
    </section>

    <!-- ============ Closing call to action ============ -->
    <section class="about-section about-cta" aria-labelledby="about-cta-heading">
        <h2 class="about-h2" id="about-cta-heading">Questions about T&amp;C Banking?</h2>
        <p class="about-cta__text">Get in touch and we will point you in the right direction.</p>
        <a class="about-cta__btn" href="<?= BASE_URL ?>contact.php">Contact us</a>
        <p class="about-cta__note">This website is a demonstration. No real accounts or transactions are involved.</p>
    </section>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
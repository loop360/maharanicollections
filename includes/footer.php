</main>

<!-- Trust Pillars Strip -->
<section class="mc-trust">
    <div class="mc-container mc-trust__grid">
        <div class="mc-trust__item">
            <div class="mc-trust__icon">✦</div>
            <h3>Handloom Authenticity</h3>
            <p>Directly sourced from master weavers in Varanasi, Kanchipuram &amp; Jaipur.</p>
        </div>
        <div class="mc-trust__item">
            <div class="mc-trust__icon">✧</div>
            <h3>Express US Dispatch</h3>
            <p>Ready-to-ship favorites leave our warehouse within 24–48 business hours.</p>
        </div>
        <div class="mc-trust__item">
            <div class="mc-trust__icon">◇</div>
            <h3>Custom Video Sizing</h3>
            <p>Complimentary blouse tailoring guidance with our bridal stylists.</p>
        </div>
        <div class="mc-trust__item">
            <div class="mc-trust__icon">❖</div>
            <h3>Heirloom Packaging</h3>
            <p>Every garment arrives pressed inside a breathable muslin keepsake bag.</p>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="mc-footer">
    <div class="mc-container">
        <div class="mc-footer__top">
            <div class="mc-footer__brand-col">
                <a href="index.php" class="mc-brand mc-brand--light" aria-label="<?= e(SITE_NAME) ?> Home">
                    <img src="assets/images/logo-maharani.png" alt="<?= e(SITE_NAME) ?> By Pinal Patel" class="mc-brand__logo" width="302" height="113">
                </a>
                <p class="mc-footer__desc">
                    Celebrating the poetry of Indian textiles for contemporary wardrobes worldwide. Heritage silks, bridal zardozi, and modern silhouettes curated with quiet refinement.
                </p>
                <form class="mc-newsletter" id="mcNewsletterForm">
                    <label for="mcNewsletterEmail" class="sr-only">Email address</label>
                    <input type="email" id="mcNewsletterEmail" placeholder="Join the private preview list" required>
                    <button type="submit">Join</button>
                </form>
                <p class="mc-footer__note">Receive early access to AARA drops &amp; bridal trunk shows.</p>
                <div class="mc-social-row" aria-label="Social media links">
                    <a href="<?= e(mc_whatsapp_url($MC_SETTINGS ?? [])) ?>" target="_blank" rel="noopener noreferrer" class="mc-social-btn mc-social-btn--wa" aria-label="WhatsApp" title="WhatsApp">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.02c-.24.68-1.42 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.38-.14-.2-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1.01-2.41.26-.29.58-.36.77-.36.19 0 .38 0 .55.01.18.01.42-.07.65.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.2-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.13.59.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.27 2.3 1.42.29.14.46.12.63-.07.17-.2.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.69-.17 1.37z"/></svg>
                    </a>
                    <a href="<?= e($MC_SETTINGS['instagram_url'] ?? 'https://www.instagram.com/maharanicollections/') ?>" target="_blank" rel="noopener noreferrer" class="mc-social-btn mc-social-btn--ig" aria-label="Instagram" title="Instagram">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="<?= e($MC_SETTINGS['youtube_url'] ?? 'https://www.youtube.com/@maharanicollections') ?>" target="_blank" rel="noopener noreferrer" class="mc-social-btn mc-social-btn--yt" aria-label="YouTube" title="YouTube">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                    </a>
                </div>
            </div>

            <div class="mc-footer__col">
                <h4>Shop Categories</h4>
                <ul>
                    <li><a href="collection.php?category=sarees">Silk &amp; Pre-Draped Sarees</a></li>
                    <li><a href="collection.php?category=lehengas">Bridal &amp; Festive Lehengas</a></li>
                    <li><a href="collection.php?category=salwar-suits">Salwar Suits &amp; Anarkalis</a></li>
                    <li><a href="collection.php?category=indo-western">Indo-Western Gowns</a></li>
                    <li><a href="collection.php?category=cord-sets">Co-Ord Sets</a></li>
                    <li><a href="collection.php?category=mens">Menswear</a></li>
                    <li><a href="collection.php?category=accessories">Jewellery &amp; Potlis</a></li>
                </ul>
            </div>

            <div class="mc-footer__col">
                <h4>Curated Edits</h4>
                <ul>
                    <li><a href="collection.php?collection=aara">AARA Signature Edit</a></li>
                    <li><a href="collection.php?collection=bridal">The Royal Bridal Edit</a></li>
                    <li><a href="collection.php?collection=navaratri">Navaratri Specials</a></li>
                    <li><a href="collection.php?tag=Ready+to+Ship">Ready to Ship</a></li>
                    <li><a href="collection.php?sort=newest">New Arrivals</a></li>
                </ul>
            </div>

            <div class="mc-footer__col">
                <h4>Client Concierge</h4>
                <ul>
                    <li><a href="collection.php">Track Your Order</a></li>
                    <li><a href="#" class="js-open-size-guide">Sizing &amp; Tailoring Guide</a></li>
                    <li><a href="#shipping">Shipping &amp; Returns</a></li>
                    <li><a href="#appointments">Book a Stylist Call</a></li>
                    <li class="mc-footer__contact"><?= e(SITE_EMAIL) ?></li>
                    <li class="mc-footer__contact"><?= e(SITE_PHONE) ?></li>
                </ul>
            </div>
        </div>

        <div class="mc-footer__bottom">
            <p>© <?= date('Y') ?> <?= e(SITE_NAME) ?> (<?= e(SITE_DOMAIN) ?>). Redesigned storefront prototype.</p>
            <div class="mc-footer__payments" aria-label="Accepted payment methods">
                <span>Visa</span>
                <span>Mastercard</span>
                <span>Amex</span>
                <span>Shop Pay</span>
                <span>PayPal</span>
            </div>
        </div>
    </div>
</footer>

<?php require_once __DIR__ . '/modals.php'; ?>

<?php if (isset($MC_SETTINGS) && ($MC_SETTINGS['whatsapp_enabled'] ?? '1') === '1'): ?>
<div class="mc-social-float" aria-label="Quick social links">
    <a href="<?= e(mc_whatsapp_url($MC_SETTINGS)) ?>" class="mc-float-btn mc-float-btn--wa" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" title="WhatsApp">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.02c-.24.68-1.42 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.38-.14-.2-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1.01-2.41.26-.29.58-.36.77-.36.19 0 .38 0 .55.01.18.01.42-.07.65.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.2-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.13.59.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.27 2.3 1.42.29.14.46.12.63-.07.17-.2.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.69-.17 1.37z"/></svg>
    </a>
    <a href="<?= e($MC_SETTINGS['instagram_url'] ?? 'https://www.instagram.com/maharanicollections/') ?>" class="mc-float-btn mc-float-btn--ig" target="_blank" rel="noopener noreferrer" aria-label="Follow on Instagram" title="Instagram">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
    </a>
    <a href="<?= e($MC_SETTINGS['youtube_url'] ?? 'https://www.youtube.com/@maharanicollections') ?>" class="mc-float-btn mc-float-btn--yt" target="_blank" rel="noopener noreferrer" aria-label="Watch on YouTube" title="YouTube">
        <svg width="21" height="21" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
    </a>
</div>
<?php endif; ?>

<script>
    window.MC_CATALOG = <?= json_encode($PRODUCTS, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    window.MC_NAV_INDEX = <?= json_encode($NAV_INDEX ?? [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    window.MC_FREE_SHIPPING_USD = <?= (int)FREE_SHIPPING_THRESHOLD_USD ?>;
</script>
<script src="assets/js/app.js"></script>
</body>
</html>

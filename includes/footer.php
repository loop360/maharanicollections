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

<script>
    window.MC_CATALOG = <?= json_encode($PRODUCTS, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    window.MC_NAV_INDEX = <?= json_encode($NAV_INDEX ?? [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    window.MC_FREE_SHIPPING_USD = <?= (int)FREE_SHIPPING_THRESHOLD_USD ?>;
</script>
<script src="assets/js/app.js"></script>
</body>
</html>

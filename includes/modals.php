<?php
/**
 * Maharani Collections — Drawers, Search Overlay, Quick View & Size Guide Modals
 */
?>

<!-- Backdrop Overlay -->
<div class="mc-backdrop" id="mcBackdrop" hidden></div>

<!-- Shopping Bag / Cart Slide-Out Drawer -->
<aside class="mc-drawer mc-drawer--right" id="mcCartDrawer" aria-hidden="true" aria-label="Shopping bag">
    <div class="mc-drawer__head">
        <h3>Your Shopping Bag <span class="mc-drawer__count" id="mcCartDrawerCount">(0)</span></h3>
        <button type="button" class="mc-icon-btn" data-close-drawer="mcCartDrawer" aria-label="Close bag">✕</button>
    </div>

    <div class="mc-shipping-bar" id="mcShippingBar">
        <p id="mcShippingMsg">Add <strong data-price-usd="<?= FREE_SHIPPING_THRESHOLD_USD ?>">$<?= FREE_SHIPPING_THRESHOLD_USD ?></strong> more for complimentary US Express Shipping.</p>
        <div class="mc-shipping-bar__track">
            <div class="mc-shipping-bar__fill" id="mcShippingFill" style="width: 0%;"></div>
        </div>
    </div>

    <div class="mc-drawer__body" id="mcCartItems">
        <div class="mc-empty-state">
            <span class="mc-empty-state__icon">❖</span>
            <h4>Your bag is currently empty</h4>
            <p>Explore heirloom silks, bridal lehengas, and festive silhouettes curated for your next celebration.</p>
            <a href="collection.php" class="mc-btn mc-btn--primary">Explore Collections</a>
        </div>
    </div>

    <div class="mc-drawer__foot" id="mcCartFooter" hidden>
        <div class="mc-cart-subtotal">
            <span>Estimated Subtotal</span>
            <strong id="mcCartSubtotal">$0</strong>
        </div>
        <p class="mc-drawer__note">Taxes, custom blouse tailoring notes &amp; express shipping calculated at checkout.</p>
        <button type="button" class="mc-btn mc-btn--primary mc-btn--full" id="mcCheckoutBtn">Proceed to Checkout</button>
        <button type="button" class="mc-btn mc-btn--outline mc-btn--full" data-close-drawer="mcCartDrawer">Continue Shopping</button>
    </div>
</aside>

<!-- Wishlist Slide-Out Drawer -->
<aside class="mc-drawer mc-drawer--right" id="mcWishDrawer" aria-hidden="true" aria-label="Saved wishlist">
    <div class="mc-drawer__head">
        <h3>Saved Favorites <span class="mc-drawer__count" id="mcWishDrawerCount">(0)</span></h3>
        <button type="button" class="mc-icon-btn" data-close-drawer="mcWishDrawer" aria-label="Close wishlist">✕</button>
    </div>
    <div class="mc-drawer__body" id="mcWishItems"></div>
</aside>

<!-- Instant Live Search Overlay -->
<div class="mc-search-overlay" id="mcSearchOverlay" hidden aria-hidden="true" role="dialog" aria-label="Search products">
    <div class="mc-search-overlay__inner">
        <div class="mc-search-overlay__top">
            <div class="mc-search-input-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="20" y1="20" x2="16.2" y2="16.2"></line>
                </svg>
                <input type="search" id="mcSearchInput" placeholder="Search sarees, Kanjivaram, velvet lehenga, Kundan..." autocomplete="off">
            </div>
            <button type="button" class="mc-icon-btn" id="mcSearchClose" aria-label="Close search">✕</button>
        </div>

        <div class="mc-search-chips">
            <span>Popular:</span>
            <button type="button" class="mc-chip js-search-chip" data-q="Kanjivaram">Kanjivaram</button>
            <button type="button" class="mc-chip js-search-chip" data-q="Pre-Draped">Pre-Draped</button>
            <button type="button" class="mc-chip js-search-chip" data-q="Bridal">Bridal</button>
            <button type="button" class="mc-chip js-search-chip" data-q="Navaratri">Navaratri</button>
            <button type="button" class="mc-chip js-search-chip" data-q="Kundan">Kundan</button>
        </div>

        <div class="mc-search-results" id="mcSearchResults"></div>
    </div>
</div>

<!-- Quick View Modal -->
<div class="mc-modal" id="mcQuickViewModal" hidden aria-hidden="true" role="dialog" aria-label="Quick view product">
    <div class="mc-modal__dialog mc-modal__dialog--lg">
        <button type="button" class="mc-modal__close" data-close-modal="mcQuickViewModal" aria-label="Close quick view">✕</button>
        <div class="mc-qv-grid" id="mcQuickViewContent"></div>
    </div>
</div>

<!-- Size & Tailoring Guide Modal -->
<div class="mc-modal" id="mcSizeGuideModal" hidden aria-hidden="true" role="dialog" aria-label="Size and tailoring guide">
    <div class="mc-modal__dialog">
        <button type="button" class="mc-modal__close" data-close-modal="mcSizeGuideModal" aria-label="Close size guide">✕</button>
        <p class="mc-eyebrow">Tailoring Reference</p>
        <h3 class="mc-modal__title">Size &amp; Custom Fit Guide</h3>
        <p class="mc-modal__sub">All measurements are in inches. Every lehenga and silk saree blouse can be custom-stitched at no extra consultation charge.</p>
        <div class="mc-table-wrap">
            <table class="mc-table">
                <thead>
                    <tr>
                        <th>Size</th>
                        <th>Bust</th>
                        <th>Waist</th>
                        <th>Hip</th>
                        <th>US Equivalent</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>XS (32)</td><td>32"</td><td>26"</td><td>35"</td><td>0–2</td></tr>
                    <tr><td>S (34)</td><td>34"</td><td>28"</td><td>37"</td><td>4–6</td></tr>
                    <tr><td>M (36)</td><td>36"</td><td>30"</td><td>39"</td><td>6–8</td></tr>
                    <tr><td>L (38)</td><td>38"</td><td>32"</td><td>41"</td><td>10–12</td></tr>
                    <tr><td>XL (40)</td><td>40"</td><td>34"</td><td>43"</td><td>12–14</td></tr>
                    <tr><td>XXL (42)</td><td>42"</td><td>36"</td><td>45"</td><td>14–16</td></tr>
                </tbody>
            </table>
        </div>
        <div class="mc-callout">
            <strong>Need Custom Measurements?</strong>
            <p>Select <em>"Custom Fit"</em> on any product page. Our bridal stylist will email you a 3-minute guided measurement form &amp; optional WhatsApp/video fitting slot.</p>
        </div>
    </div>
</div>

<!-- Find Store Modal -->
<div class="mc-modal" id="mcStoreModal" hidden aria-hidden="true" role="dialog" aria-label="Find a store">
    <div class="mc-modal__dialog">
        <button type="button" class="mc-modal__close" data-close-modal="mcStoreModal" aria-label="Close store locator">✕</button>
        <p class="mc-eyebrow">Boutique Locations</p>
        <h3 class="mc-modal__title">Find a Store</h3>
        <p class="mc-modal__sub">Visit our flagship showroom or book a private 1-on-1 video styling appointment from anywhere in the world.</p>
        <div class="mc-store-list">
            <div class="mc-store-card">
                <h4>Dallas Flagship Boutique</h4>
                <p>1425 Heritage Plaza, Suite 210, Irving, TX 75063</p>
                <p class="mc-store-card__meta">Tue–Sun · 11:00 AM – 7:30 PM CST · <?= e(SITE_PHONE) ?></p>
            </div>
            <div class="mc-store-card">
                <h4>Virtual Bridal Studio</h4>
                <p>Live WhatsApp &amp; Zoom draping walkthroughs with custom blouse sizing.</p>
                <p class="mc-store-card__meta">By appointment · <?= e(SITE_EMAIL) ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification Container -->
<div class="mc-toasts" id="mcToasts" aria-live="polite"></div>

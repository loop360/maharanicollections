<?php
/**
 * Maharani Collections — Redesigned Product Detail Page (PDP)
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$id = $_GET['id'] ?? $PRODUCTS[0]['id'];
$product = get_product_by_id($id) ?? $PRODUCTS[0];

$pageTitle = $product['name'] . ' — ' . SITE_NAME;
$pageDescription = $product['description'];
$bodyClass = 'page-product';

$related = array_values(array_filter(
    $PRODUCTS,
    fn($p) => $p['id'] !== $product['id'] && ($p['category'] === $product['category'] || $p['collection'] === $product['collection'])
));
$related = array_slice($related, 0, 4);

require_once __DIR__ . '/includes/header.php';
?>

<!-- Breadcrumb -->
<div class="mc-container mc-pdp-crumb-wrap">
    <nav class="mc-breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <a href="collection.php?category=<?= urlencode($product['category']) ?>"><?= e($product['category_label']) ?></a>
        <span>/</span>
        <span><?= e($product['name']) ?></span>
    </nav>
</div>

<!-- Main Product Detail Section -->
<section class="mc-section mc-section--pdp">
    <div class="mc-container mc-pdp">
        <!-- Left: Gallery -->
        <div class="mc-pdp__gallery">
            <div class="mc-pdp__thumbs" role="list">
                <?php foreach ($product['gallery'] as $idx => $img): ?>
                    <button type="button" class="mc-pdp__thumb <?= $idx === 0 ? 'is-active' : '' ?> js-pdp-thumb" data-src="<?= e($img) ?>" aria-label="View image <?= $idx + 1 ?>">
                        <img src="<?= e($img) ?>" alt="<?= e($product['name']) ?> view <?= $idx + 1 ?>">
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="mc-pdp__stage">
                <?php if (!empty($product['badge'])): ?>
                    <span class="mc-badge"><?= e($product['badge']) ?></span>
                <?php endif; ?>
                <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" id="mcPdpMainImg">
            </div>
        </div>

        <!-- Right: Product Info & Purchase Box -->
        <div class="mc-pdp__info">
            <div class="mc-pdp__top-meta">
                <span class="mc-eyebrow"><?= e($product['category_label']) ?> · <?= e($product['fabric']) ?></span>
                <span class="mc-pdp__sku">SKU: <?= e($product['sku']) ?></span>
            </div>

            <h1 class="mc-pdp__title"><?= e($product['name']) ?></h1>

            <div class="mc-pdp__rating-row">
                <span class="mc-stars" aria-label="Rated <?= e((string)$product['rating']) ?> out of 5">★★★★★</span>
                <strong><?= number_format((float)$product['rating'], 1) ?></strong>
                <a href="#reviews" class="mc-pdp__rev-link"><?= (int)$product['reviews'] ?> verified reviews</a>
            </div>

            <div class="mc-pdp__price-row">
                <span class="mc-pdp__price" data-price-usd="<?= (float)$product['price_usd'] ?>"><?= format_usd((float)$product['price_usd']) ?></span>
                <?php if ($product['compare_usd']): ?>
                    <span class="mc-price-compare mc-price-compare--lg" data-price-usd="<?= (float)$product['compare_usd'] ?>"><?= format_usd((float)$product['compare_usd']) ?></span>
                    <span class="mc-save-pill">Save <?= (int)round((($product['compare_usd'] - $product['price_usd']) / $product['compare_usd']) * 100) ?>%</span>
                <?php endif; ?>
            </div>

            <p class="mc-pdp__desc"><?= e($product['description']) ?></p>

            <!-- Color Swatch -->
            <div class="mc-pdp__option">
                <div class="mc-pdp__option-head">
                    <span>Color</span>
                    <strong><?= e($product['color']) ?></strong>
                </div>
                <div class="mc-color-swatches">
                    <span class="mc-swatch mc-swatch--lg is-active" style="background-color: <?= e($product['color_hex']) ?>;" title="<?= e($product['color']) ?>"></span>
                </div>
            </div>

            <!-- Size Selector -->
            <div class="mc-pdp__option">
                <div class="mc-pdp__option-head">
                    <span>Size / Tailoring Option</span>
                    <button type="button" class="mc-link-btn js-open-size-guide">Size &amp; Custom Fit Guide</button>
                </div>
                <div class="mc-size-grid" id="mcPdpSizeGrid">
                    <?php foreach ($product['sizes'] as $i => $size): ?>
                        <button type="button" class="mc-size-pill <?= $i === 0 ? 'is-active' : '' ?> js-pdp-size" data-size="<?= e($size) ?>">
                            <?= e($size) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Add to Bag Row -->
            <div class="mc-pdp__cta-row">
                <div class="mc-qty">
                    <button type="button" id="mcQtyMinus" aria-label="Decrease quantity">−</button>
                    <input type="text" id="mcQtyInput" value="1" readonly aria-label="Quantity">
                    <button type="button" id="mcQtyPlus" aria-label="Increase quantity">+</button>
                </div>
                <button type="button" class="mc-btn mc-btn--primary mc-btn--lg mc-pdp__add js-pdp-add" data-id="<?= e($product['id']) ?>">
                    Add to Bag
                </button>
                <button type="button" class="mc-btn mc-btn--icon-outline js-toggle-wish" data-id="<?= e($product['id']) ?>" aria-label="Save to wishlist">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </button>
            </div>

            <!-- Dispatch & Delivery Estimator -->
            <div class="mc-delivery-card">
                <div class="mc-delivery-card__row">
                    <span class="mc-delivery-dot"></span>
                    <span><strong><?= e($product['dispatch']) ?></strong> · Complimentary muslin heirloom bag included</span>
                </div>
                <form class="mc-zip-form" id="mcZipForm">
                    <input type="text" id="mcZipInput" placeholder="Enter US ZIP or Indian PIN code" maxlength="10" required>
                    <button type="submit">Check</button>
                </form>
                <p class="mc-zip-result" id="mcZipResult" hidden></p>
            </div>

            <!-- Accordion Details -->
            <div class="mc-accordions">
                <details open>
                    <summary>Craftsmanship &amp; Set Details</summary>
                    <ul>
                        <?php foreach ($product['details'] as $detail): ?>
                            <li><?= e($detail) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
                <details>
                    <summary>Sizing, Alterations &amp; Stylist Call</summary>
                    <p>Need custom sleeve length, blouse neckline, or exact waist tailoring? Select <strong>Custom Fit</strong> above and our bridal team will send a quick measurement guide within 2 hours of checkout.</p>
                </details>
                <details>
                    <summary>Shipping, Duties &amp; Easy Returns</summary>
                    <p>Free US Express shipping on orders over $<?= FREE_SHIPPING_THRESHOLD_USD ?>. Unworn, unstitched items are eligible for effortless 14-day exchanges or store credit.</p>
                </details>
            </div>
        </div>
    </div>
</section>

<!-- Matching Accessories (Cross-Selling: Jewellery & Bags) -->
<?php
$matchingAccessories = array_values(array_filter(
    $PRODUCTS,
    fn($p) => $p['id'] !== $product['id'] && (
        in_array($p['category'], ['jewellery', 'bags', 'accessories'], true)
        || in_array('jewellery', $p['alt_categories'] ?? [], true)
        || in_array('bags', $p['alt_categories'] ?? [], true)
    )
));
$matchingAccessories = array_slice($matchingAccessories, 0, 4);
?>
<?php if (!empty($matchingAccessories)): ?>
<section class="mc-section">
    <div class="mc-container">
        <?= render_section_header(
            'Matching Accessories',
            'Frequently Bought Together',
            'Pair this look with handcrafted Kundan jewellery, jhumkas, and embroidered potli bags.',
            'Shop Jewellery & Bags',
            'collection.php?category=jewellery'
        ) ?>
        <div class="mc-product-grid">
            <?php foreach ($matchingAccessories as $acc): ?>
                <?= render_product_card($acc) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Related / Complete the Look -->
<section class="mc-section mc-section--ivory">
    <div class="mc-container">
        <?= render_section_header(
            'Complete the Look',
            'You May Also Love',
            'Paired styles crafted in complementary weaves and heirloom palettes.',
            'Browse All',
            'collection.php'
        ) ?>
        <div class="mc-product-grid">
            <?php foreach ($related as $item): ?>
                <?= render_product_card($item) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Reviews Anchor Section -->
<section class="mc-section" id="reviews">
    <div class="mc-container">
        <?= render_section_header(
            'Verified Voices',
            'Client Reviews'
        ) ?>
        <div class="mc-testimonials-grid">
            <?php foreach ($TESTIMONIALS as $t): ?>
                <blockquote class="mc-testimonial">
                    <div class="mc-testimonial__stars">★★★★★</div>
                    <p class="mc-testimonial__quote">“<?= e($t['quote']) ?>”</p>
                    <footer class="mc-testimonial__meta">
                        <strong><?= e($t['author']) ?></strong>
                        <span><?= e($t['location']) ?> · Verified Buyer</span>
                    </footer>
                </blockquote>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

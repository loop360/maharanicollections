<?php
/**
 * Maharani Collections — Redesigned Collection & Multi-Facet Filter Page
 */
$pageTitle = 'Shop All Collections — Maharani Collections';
$bodyClass = 'page-collection';
require_once __DIR__ . '/includes/header.php';

$initCategory = $_GET['category'] ?? '';
$initCollection = $_GET['collection'] ?? '';
$initOccasion = $_GET['occasion'] ?? '';
$initFabric = $_GET['fabric'] ?? '';
$initTag = $_GET['tag'] ?? '';

$headingTitle = 'All Collections';
$headingSub = 'Explore handcrafted sarees, bridal lehengas, Anarkali suits, Indo-Western couture, menswear, and Kundan accessories.';

if ($initCategory && ($catObj = get_category_by_slug($initCategory))) {
    $headingTitle = $catObj['name'];
    $headingSub = $catObj['subtitle'];
} elseif ($initCollection === 'navaratri') {
    $headingTitle = 'Navaratri Specials';
    $headingSub = 'Mirror-work chaniya cholis, vibrant co-ord sets, and joyful Garba silhouettes ready to ship.';
} elseif ($initCollection === 'aara') {
    $headingTitle = 'The AARA Signature Edit';
    $headingSub = 'Contemporary elegance crafted in luminous tissue silk, pearl trims, and draped georgettes.';
} elseif ($initCollection === 'bridal') {
    $headingTitle = 'The Royal Bridal Edit';
    $headingSub = 'Heirloom zardozi lehengas, GI-certified Banarasi weaves, and coordinated Kundan bridal jewellery.';
} elseif ($initOccasion) {
    $headingTitle = ucfirst($initOccasion) . ' Edit';
    $headingSub = 'Curated silhouettes tailored for unforgettable ' . strtolower($initOccasion) . ' celebrations.';
} elseif ($initTag) {
    $headingTitle = $initTag;
    $headingSub = 'Handpicked pieces tagged "' . $initTag . '" from our seasonal archive.';
}

$allFabrics = array_values(array_unique(array_column($PRODUCTS, 'fabric')));
sort($allFabrics);
$allOccasions = array_values(array_unique(array_column($PRODUCTS, 'occasion')));
sort($allOccasions);
$allColors = array_values(array_unique(array_column($PRODUCTS, 'color')));
sort($allColors);
?>

<!-- Collection Hero Banner -->
<section class="mc-col-hero">
    <div class="mc-container">
        <nav class="mc-breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <span><?= e($headingTitle) ?></span>
        </nav>
        <h1 class="mc-col-hero__title"><?= e($headingTitle) ?></h1>
        <p class="mc-col-hero__sub"><?= e($headingSub) ?></p>
    </div>
</section>

<!-- Collection Body: Sidebar Filters + Grid -->
<section class="mc-section mc-section--compact">
    <div class="mc-container">
        <!-- Toolbar -->
        <div class="mc-col-toolbar">
            <div class="mc-col-toolbar__left">
                <button type="button" class="mc-btn mc-btn--outline mc-btn--sm mc-filter-mobile-btn" id="mcFilterToggle">
                    ☰ Filters
                </button>
                <span class="mc-col-count" id="mcResultCount"><?= count($PRODUCTS) ?> pieces</span>
                <div class="mc-active-chips" id="mcActiveChips"></div>
            </div>

            <div class="mc-col-toolbar__right">
                <label class="mc-sort-select" for="mcSortSelect">
                    <span>Sort by</span>
                    <select id="mcSortSelect">
                        <option value="featured">Featured</option>
                        <option value="price-asc">Price: Low to High</option>
                        <option value="price-desc">Price: High to Low</option>
                        <option value="rating">Highest Rated</option>
                    </select>
                </label>
            </div>
        </div>

        <div class="mc-col-layout"
             data-init-category="<?= e($initCategory) ?>"
             data-init-collection="<?= e($initCollection) ?>"
             data-init-occasion="<?= e($initOccasion) ?>"
             data-init-fabric="<?= e($initFabric) ?>"
             data-init-tag="<?= e($initTag) ?>">

            <!-- Faceted Filter Sidebar -->
            <aside class="mc-filters" id="mcFilterPanel" aria-label="Filter products">
                <div class="mc-filters__head">
                    <h3>Refine By</h3>
                    <button type="button" class="mc-link-btn" id="mcClearFilters">Reset All</button>
                </div>

                <!-- Category Filter -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Category</h4>
                    <div class="mc-filter-list">
                        <?php foreach ($CATEGORIES as $cat): ?>
                            <label class="mc-check">
                                <input type="checkbox" class="js-filter-input" data-facet="category" value="<?= e($cat['slug']) ?>">
                                <span><?= e($cat['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Occasion Filter -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Occasion</h4>
                    <div class="mc-filter-list">
                        <?php foreach ($allOccasions as $occ): ?>
                            <label class="mc-check">
                                <input type="checkbox" class="js-filter-input" data-facet="occasion" value="<?= e($occ) ?>">
                                <span><?= e($occ) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Fabric Filter -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Fabric &amp; Craft</h4>
                    <div class="mc-filter-list">
                        <?php foreach ($allFabrics as $fab): ?>
                            <label class="mc-check">
                                <input type="checkbox" class="js-filter-input" data-facet="fabric" value="<?= e($fab) ?>">
                                <span><?= e($fab) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Price Range Filter -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Max Price</h4>
                    <input type="range" id="mcPriceRange" min="100" max="900" step="25" value="900" class="mc-range">
                    <div class="mc-range-meta">
                        <span>$100</span>
                        <strong id="mcPriceRangeLabel">Up to $900</strong>
                    </div>
                </div>

                <!-- Quick Toggles -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Availability</h4>
                    <label class="mc-check">
                        <input type="checkbox" class="js-filter-input" data-facet="tag" value="Ready to Ship">
                        <span>Ready to Ship (48h)</span>
                    </label>
                    <label class="mc-check">
                        <input type="checkbox" class="js-filter-input" data-facet="tag" value="Handloom">
                        <span>GI Handloom Heritage</span>
                    </label>
                </div>

                <button type="button" class="mc-btn mc-btn--primary mc-btn--full mc-filter-apply-mobile" id="mcFilterClose">
                    View Results
                </button>
            </aside>

            <!-- Product Results Grid -->
            <div class="mc-col-main">
                <div class="mc-product-grid mc-product-grid--3" id="mcCollectionGrid">
                    <?php foreach ($PRODUCTS as $prod): ?>
                        <?= render_product_card($prod) ?>
                    <?php endforeach; ?>
                </div>

                <div class="mc-empty-state mc-empty-state--inline" id="mcColEmpty" hidden>
                    <span class="mc-empty-state__icon">✧</span>
                    <h4>No styles match your current filters</h4>
                    <p>Try widening your price range or clearing a category filter to explore more heirloom pieces.</p>
                    <button type="button" class="mc-btn mc-btn--primary" id="mcEmptyReset">Reset All Filters</button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

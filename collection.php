<?php
/**
 * Maharani Collections — Redesigned Collection & Multi-Facet Filter Page
 */
$pageTitle = 'Shop All Collections — Maharani Collections';
$bodyClass = 'page-collection';
require_once __DIR__ . '/includes/header.php';

$initCategory = $_GET['category'] ?? '';
$initSubcategory = $_GET['subcategory'] ?? '';
$initCollection = $_GET['collection'] ?? '';
$initOccasion = $_GET['occasion'] ?? '';
$initFabric = $_GET['fabric'] ?? '';
$initColor = $_GET['color'] ?? '';
$initTag = $_GET['tag'] ?? '';
$initMinPrice = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$initMaxPrice = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (int)$_GET['max_price'] : 0;
$initShopper = $_GET['shopper'] ?? '';
$initSale = ($_GET['sale'] ?? '') === '1';
$initBrowse = $_GET['browse'] ?? '';

$headingTitle = 'All Collections';
$headingSub = 'Explore handcrafted sarees, bridal lehengas, Anarkali suits, Indo-Western couture, blouses, dupattas, menswear, and Kundan accessories.';

if ($initSubcategory && isset($NAV_INDEX['subcategories'][$initSubcategory])) {
    $headingTitle = $NAV_INDEX['subcategories'][$initSubcategory]['title'];
    $headingSub = $NAV_INDEX['subcategories'][$initSubcategory]['subtitle'];
} elseif ($initCategory && $initMaxPrice > 0 && ($catObj = get_category_by_slug($initCategory))) {
    $headingTitle = $catObj['name'] . ' Under $' . $initMaxPrice;
    $headingSub = 'Curated ' . strtolower($catObj['name']) . ' priced thoughtfully at or under $' . $initMaxPrice . '.';
} elseif ($initCategory && ($catObj = get_category_by_slug($initCategory))) {
    $headingTitle = $catObj['name'];
    $headingSub = $catObj['subtitle'];
} elseif ($initSale) {
    $headingTitle = 'Sale & Discount';
    $headingSub = 'Limited-time markdowns on selected sarees, lehengas, salwar suits, and festive accessories.';
} elseif ($initCollection && isset($NAV_INDEX['collections'][$initCollection])) {
    $headingTitle = $NAV_INDEX['collections'][$initCollection]['title'];
    $headingSub = $NAV_INDEX['collections'][$initCollection]['subtitle'];
} elseif ($initOccasion) {
    $headingTitle = ucfirst($initOccasion) . ' Edit';
    $headingSub = 'Curated silhouettes tailored for unforgettable ' . strtolower($initOccasion) . ' celebrations.';
} elseif ($initColor) {
    $headingTitle = $initColor . ' Edit';
    $headingSub = 'Handpicked ensembles styled in timeless ' . strtolower($initColor) . ' tones.';
} elseif ($initFabric) {
    $headingTitle = $initFabric . ' Edit';
    $headingSub = 'Authentic silhouettes crafted in ' . strtolower($initFabric) . '.';
} elseif ($initBrowse === 'occasion') {
    $headingTitle = 'Shop by Occasion';
    $headingSub = 'Select a celebration to discover curated bridal, reception, sangeet, and festive ensembles.';
} elseif ($initBrowse === 'colour') {
    $headingTitle = 'Shop by Colour';
    $headingSub = 'Explore palettes ranging from heirloom crimson and emerald to luminous ivory gold.';
} elseif ($initBrowse === 'fabric') {
    $headingTitle = 'Shop by Fabric';
    $headingSub = 'Browse pure Kanjivaram, Banarasi, Chanderi, velvet, georgette, raw silk, and tissue weaves.';
} elseif ($initBrowse === 'budget') {
    $headingTitle = 'Shop by Budget';
    $headingSub = 'Filter handcrafted Indian couture effortlessly across everyday, festive, and bridal price tiers.';
} elseif ($initShopper) {
    $shopperLabel = ucwords(str_replace('-', ' ', $initShopper));
    $headingTitle = 'Shop for ' . $shopperLabel;
    $headingSub = 'Curated silhouettes tailored specially for ' . strtolower($shopperLabel) . ' styling.';
} elseif ($initMinPrice > 0 && $initMaxPrice > 0) {
    $headingTitle = '$' . $initMinPrice . ' – $' . $initMaxPrice;
    $headingSub = 'Handcrafted Indian couture curated within the $' . $initMinPrice . ' to $' . $initMaxPrice . ' price range.';
} elseif ($initMinPrice > 0) {
    $headingTitle = 'Luxury ($' . $initMinPrice . '+)';
    $headingSub = 'Heirloom bridal and handloom pieces priced at $' . $initMinPrice . ' and above.';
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
$allEmbroidery = [];
$allSizes = [];
foreach ($PRODUCTS as $prodItem) {
    foreach (($prodItem['embroidery'] ?? []) as $emb) {
        $allEmbroidery[$emb] = true;
    }
    foreach (($prodItem['sizes'] ?? []) as $sz) {
        $shortSz = trim((string)preg_replace('/\s*\(.*?\)/', '', $sz));
        if ($shortSz !== '') {
            $allSizes[$shortSz] = true;
        }
    }
}
$allEmbroidery = array_keys($allEmbroidery);
sort($allEmbroidery);
$allSizes = array_keys($allSizes);
$filterCategories = $ALL_FILTER_CATEGORIES ?? $CATEGORIES;
$allSubcategories = $NAV_INDEX['subcategories'] ?? [];
?>

<!-- Collection Hero Banner -->
<section class="mc-col-hero">
    <div class="mc-container">
        <nav class="mc-breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <span id="mcColCrumb"><?= e($headingTitle) ?></span>
        </nav>
        <h1 class="mc-col-hero__title" id="mcColTitle"><?= e($headingTitle) ?></h1>
        <p class="mc-col-hero__sub" id="mcColSub"><?= e($headingSub) ?></p>
    </div>
</section>

<!-- Collection Body: Sidebar Filters + Grid -->
<section class="mc-section mc-section--compact">
    <div class="mc-container">
        <!-- Guided Quick-Browse Strip (used by Shop by Occasion / Colour / Fabric / Budget) -->
        <div class="mc-browse-strip" id="mcBrowseStrip" hidden></div>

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
                <label class="mc-sort-select" for="mcPageSize">
                    <span>Show</span>
                    <select id="mcPageSize">
                        <option value="6">6 / page</option>
                        <option value="9" selected>9 / page</option>
                        <option value="12">12 / page</option>
                    </select>
                </label>
                <label class="mc-sort-select" for="mcSortSelect">
                    <span>Sort by</span>
                    <select id="mcSortSelect">
                        <option value="featured">Recommended</option>
                        <option value="newest">Newest</option>
                        <option value="bestselling">Bestselling</option>
                        <option value="popularity">Popularity</option>
                        <option value="price-asc">Price: Low to High</option>
                        <option value="price-desc">Price: High to Low</option>
                    </select>
                </label>
            </div>
        </div>

        <div class="mc-col-layout"
             data-init-category="<?= e($initCategory) ?>"
             data-init-subcategory="<?= e($initSubcategory) ?>"
             data-init-collection="<?= e($initCollection) ?>"
             data-init-occasion="<?= e($initOccasion) ?>"
             data-init-fabric="<?= e($initFabric) ?>"
             data-init-color="<?= e($initColor) ?>"
             data-init-tag="<?= e($initTag) ?>"
             data-init-shopper="<?= e($initShopper) ?>"
             data-init-min-price="<?= $initMinPrice > 0 ? $initMinPrice : '' ?>"
             data-init-max-price="<?= $initMaxPrice > 0 ? $initMaxPrice : '' ?>"
             data-init-sale="<?= $initSale ? '1' : '' ?>"
             data-init-browse="<?= e($initBrowse) ?>">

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
                        <?php foreach ($filterCategories as $cat): ?>
                            <label class="mc-check">
                                <input type="checkbox" class="js-filter-input" data-facet="category" value="<?= e($cat['slug']) ?>">
                                <span><?= e($cat['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Subcategory Filter -->
                <?php if (!empty($allSubcategories)): ?>
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Subcategory</h4>
                    <select id="mcSubcategorySelect" class="mc-filter-select" aria-label="Filter by subcategory">
                        <option value="">All Subcategories</option>
                        <?php foreach ($allSubcategories as $subSlug => $subMeta): ?>
                            <option value="<?= e($subSlug) ?>" <?= $initSubcategory === $subSlug ? 'selected' : '' ?>>
                                <?= e($subMeta['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <!-- Size Filter -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Size</h4>
                    <div class="mc-filter-chips">
                        <?php foreach ($allSizes as $sz): ?>
                            <label class="mc-chip-check">
                                <input type="checkbox" class="js-filter-input" data-facet="size" value="<?= e($sz) ?>">
                                <span><?= e($sz) ?></span>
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

                <!-- Colour Filter -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Colour</h4>
                    <div class="mc-filter-list">
                        <?php foreach ($allColors as $col): ?>
                            <label class="mc-check">
                                <input type="checkbox" class="js-filter-input" data-facet="color" value="<?= e($col) ?>">
                                <span><?= e($col) ?></span>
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

                <!-- Embroidery / Work Filter -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Embroidery &amp; Work</h4>
                    <div class="mc-filter-list">
                        <?php foreach ($allEmbroidery as $emb): ?>
                            <label class="mc-check">
                                <input type="checkbox" class="js-filter-input" data-facet="embroidery" value="<?= e($emb) ?>">
                                <span><?= e($emb) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Discount Filter -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Discount</h4>
                    <select id="mcDiscountSelect" class="mc-filter-select" aria-label="Minimum discount">
                        <option value="0">Any</option>
                        <option value="1">On Sale (Any %)</option>
                        <option value="10">10% Off or more</option>
                        <option value="15">15% Off or more</option>
                    </select>
                </div>

                <!-- Rating Filter -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Rating</h4>
                    <select id="mcRatingSelect" class="mc-filter-select" aria-label="Minimum rating">
                        <option value="0">All Ratings</option>
                        <option value="4.5">4.5 ★ &amp; up</option>
                        <option value="4.8">4.8 ★ &amp; up</option>
                        <option value="5.0">5.0 ★ only</option>
                    </select>
                </div>

                <!-- Quick Toggles -->
                <div class="mc-filter-group">
                    <h4 class="mc-filter-group__title">Availability &amp; Tailoring</h4>
                    <label class="mc-check">
                        <input type="checkbox" class="js-filter-input" data-facet="tag" value="Ready to Ship">
                        <span>Ready to Ship (48h)</span>
                    </label>
                    <label class="mc-check">
                        <input type="checkbox" id="mcMadeToOrderToggle">
                        <span>Made to Order</span>
                    </label>
                    <label class="mc-check">
                        <input type="checkbox" id="mcCustomStitchToggle">
                        <span>Custom Stitching Available</span>
                    </label>
                    <label class="mc-check">
                        <input type="checkbox" class="js-filter-input" data-facet="tag" value="Handloom">
                        <span>GI Handloom Heritage</span>
                    </label>
                    <label class="mc-check">
                        <input type="checkbox" id="mcSaleOnlyToggle">
                        <span>Sale &amp; Discounted</span>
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

                <!-- Pagination -->
                <nav class="mc-pagination" id="mcPagination" aria-label="Product pagination" hidden></nav>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

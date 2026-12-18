<?php
/**
 * Maharani Collections — Redesigned Editorial Homepage
 */
$pageTitle = 'Maharani Collections — Heirloom Indian Couture & Modern Ethnic Wear';
$bodyClass = 'page-home';
require_once __DIR__ . '/includes/header.php';

$bestsellers = array_slice($PRODUCTS, 0, 8);
$signatureEdit = array_values(array_filter($PRODUCTS, fn($p) => in_array($p['id'], ['mc-saree-01', 'mc-lehenga-02', 'mc-indo-01', 'mc-jewel-01'], true)));
?>

<!-- 1. Cinematic Hero Video / Multi-Slide Banner -->
<section class="mc-hero mc-hero-slider" id="mcHeroSlider" aria-roledescription="carousel" aria-label="Featured campaigns">
    <div class="mc-hero-slides">
        <?php foreach ($HERO_SLIDES as $idx => $slide): ?>
            <div class="mc-hero-slide <?= $idx === 0 ? 'is-active' : '' ?>" data-slide-index="<?= $idx ?>" aria-hidden="<?= $idx === 0 ? 'false' : 'true' ?>">
                <div class="mc-hero__bg">
                    <?php if (!empty($slide['video'])): ?>
                        <video class="mc-hero__video" autoplay muted loop playsinline poster="<?= e($slide['image']) ?>" style="object-position: <?= e($slide['position']) ?>;">
                            <source src="<?= e($slide['video']) ?>" type="video/mp4">
                        </video>
                    <?php else: ?>
                        <img src="<?= e($slide['image']) ?>" alt="<?= e($slide['title'] . ' ' . $slide['title_em']) ?>" class="mc-hero__img" style="object-position: <?= e($slide['position']) ?>;">
                    <?php endif; ?>
                    <div class="mc-hero__scrim"></div>
                </div>

                <div class="mc-container mc-hero__content">
                    <div class="mc-hero__copy">
                        <p class="mc-eyebrow mc-eyebrow--light"><?= e($slide['eyebrow']) ?></p>
                        <?php if ($idx === 0): ?>
                            <h1 class="mc-hero__title">
                                <?= e($slide['title']) ?><br>
                                <em><?= e($slide['title_em']) ?></em>
                            </h1>
                        <?php else: ?>
                            <h2 class="mc-hero__title">
                                <?= e($slide['title']) ?><br>
                                <em><?= e($slide['title_em']) ?></em>
                            </h2>
                        <?php endif; ?>
                        <p class="mc-hero__sub"><?= e($slide['sub']) ?></p>
                        <div class="mc-hero__actions">
                            <a href="<?= e($slide['cta_primary_url']) ?>" class="mc-btn mc-btn--gold"><?= e($slide['cta_primary_label']) ?></a>
                            <a href="<?= e($slide['cta_secondary_url']) ?>" class="mc-btn mc-btn--ghost-light"><?= e($slide['cta_secondary_label']) ?></a>
                        </div>
                        <div class="mc-hero__stats">
                            <div>
                                <strong>500+</strong>
                                <span>Artisanal Silhouettes</span>
                            </div>
                            <div>
                                <strong>48 hrs</strong>
                                <span>Express US Dispatch</span>
                            </div>
                            <div>
                                <strong>4.9 ★</strong>
                                <span>Verified Client Rating</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Prev / Next Controls -->
    <button type="button" class="mc-hero-arrow mc-hero-arrow--prev" id="mcHeroPrev" aria-label="Previous slide">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
    </button>
    <button type="button" class="mc-hero-arrow mc-hero-arrow--next" id="mcHeroNext" aria-label="Next slide">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
    </button>

    <!-- Bottom Progress Bar Indicators + Play/Pause -->
    <div class="mc-container mc-hero-controls">
        <div class="mc-hero-progress-nav" role="tablist" aria-label="Choose hero slide">
            <?php foreach ($HERO_SLIDES as $idx => $slide): ?>
                <button type="button" class="mc-hero-prog-btn <?= $idx === 0 ? 'is-active' : '' ?>" data-hero-go="<?= $idx ?>" role="tab" aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>">
                    <span class="mc-hero-prog-label"><?= e($slide['tab']) ?></span>
                    <span class="mc-hero-prog-track"><span class="mc-hero-prog-fill"></span></span>
                </button>
            <?php endforeach; ?>
        </div>

        <button type="button" class="mc-hero-pause" id="mcHeroPause" aria-label="Pause slideshow" title="Pause / Play">
            <span class="mc-hero-pause__icon" id="mcHeroPauseIcon">❚❚</span>
        </button>
    </div>
</section>

<!-- 1.5 Featured Spotlight Stacked Coverflow Carousel -->
<section class="mc-coverflow-section" aria-label="Featured looks showcase">
    <div class="mc-container">
        <div class="mc-cf-head">
            <p class="mc-eyebrow">Featured Edit</p>
            <h2 class="mc-section-head__title">Signature Spotlight</h2>
        </div>

        <div class="mc-coverflow" id="mcCoverflow" tabindex="0" aria-roledescription="carousel" aria-label="Featured collection carousel">
            <button type="button" class="mc-cf-arrow mc-cf-arrow--prev" id="mcCfPrev" aria-label="Previous look">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>

            <div class="mc-cf-track">
                <?php
                $spotlightProducts = array_slice($PRODUCTS, 0, 7);
                foreach ($spotlightProducts as $idx => $item):
                    $itemUrl = 'product.php?id=' . urlencode($item['id']);
                ?>
                    <article class="mc-cf-card" data-cf-index="<?= $idx ?>" data-pos="hidden">
                        <img src="<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>" draggable="false">
                        <div class="mc-cf-card__overlay">
                            <p class="mc-cf-card__title"><?= e($item['name']) ?></p>
                            <a href="<?= e($itemUrl) ?>" class="mc-cf-card__btn">View</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <button type="button" class="mc-cf-arrow mc-cf-arrow--next" id="mcCfNext" aria-label="Next look">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
        </div>

        <div class="mc-cf-dots" id="mcCfDots" aria-label="Carousel slide indicators"></div>
    </div>
</section>

<!-- 2. Shop by Category Editorial Strip -->
<section class="mc-section">
    <div class="mc-container">
        <?= render_section_header(
            'Curated Wardrobe',
            'Shop by Category',
            'From ceremonial silks woven on pit looms to effortless modern fusion ensembles.',
            'View All Collections',
            'collection.php'
        ) ?>

        <div class="mc-cat-grid">
            <?php foreach (array_slice($CATEGORIES, 0, 6) as $cat): ?>
                <a href="collection.php?category=<?= urlencode($cat['slug']) ?>" class="mc-cat-card">
                    <div class="mc-cat-card__media">
                        <img src="<?= e($cat['image']) ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
                    </div>
                    <div class="mc-cat-card__body">
                        <div class="mc-cat-card__row">
                            <h3><?= e($cat['name']) ?></h3>
                            <span><?= (int)$cat['count'] ?></span>
                        </div>
                        <p><?= e($cat['subtitle']) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. Curated Bestsellers Grid with Category Quick-Tabs -->
<section class="mc-section mc-section--ivory">
    <div class="mc-container">
        <div class="mc-section-head mc-section-head--stack-mobile">
            <div>
                <p class="mc-eyebrow">Most Coveted</p>
                <h2 class="mc-section-head__title">Signature Pieces &amp; Bestsellers</h2>
            </div>
            <div class="mc-filter-tabs" role="tablist" aria-label="Filter bestsellers">
                <button type="button" class="mc-tab is-active js-home-tab" data-filter="all">All</button>
                <button type="button" class="mc-tab js-home-tab" data-filter="sarees">Sarees</button>
                <button type="button" class="mc-tab js-home-tab" data-filter="lehengas">Lehengas</button>
                <button type="button" class="mc-tab js-home-tab" data-filter="salwar-suits">Suits</button>
                <button type="button" class="mc-tab js-home-tab" data-filter="indo-western">Indo-Western</button>
                <button type="button" class="mc-tab js-home-tab" data-filter="accessories">Jewellery</button>
            </div>
        </div>

        <div class="mc-product-grid" id="mcHomeProductGrid">
            <?php foreach ($bestsellers as $prod): ?>
                <div class="mc-grid-item" data-category="<?= e($prod['category']) ?>">
                    <?= render_product_card($prod) ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mc-center-cta">
            <a href="collection.php" class="mc-btn mc-btn--outline">Explore Full Catalog (<?= count($PRODUCTS) ?> Curated Styles)</a>
        </div>
    </div>
</section>

<!-- 4. Split Editorial Spotlight: Dual Campaign Banners -->
<section class="mc-section">
    <div class="mc-container">
        <div class="mc-dual-banners">
            <a href="collection.php?collection=aara" class="mc-editorial-tile">
                <img src="assets/images/prod-indowestern.jpg" alt="AARA Modern Couture Edit" loading="lazy">
                <div class="mc-editorial-tile__overlay">
                    <p class="mc-eyebrow mc-eyebrow--light">Capsule Edit</p>
                    <h3>The AARA Edit</h3>
                    <p>Pre-draped tissue sarees &amp; champagne cape gowns built for effortless cocktail glamour.</p>
                    <span class="mc-link-arrow mc-link-arrow--light">Shop AARA →</span>
                </div>
            </a>

            <a href="collection.php?category=accessories" class="mc-editorial-tile">
                <img src="assets/images/prod-jewellery.jpg" alt="Kundan Bridal Jewellery & Potlis" loading="lazy">
                <div class="mc-editorial-tile__overlay">
                    <p class="mc-eyebrow mc-eyebrow--light">Finishing Touches</p>
                    <h3>Jewellery &amp; Potlis</h3>
                    <p>Antique gold uncut Kundan chokers, pearl jhumkas, and hand-beaded raw silk clutches.</p>
                    <span class="mc-link-arrow mc-link-arrow--light">Shop Accessories →</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- 5. Heritage Craftsmanship Story Section -->
<section class="mc-craft-band" id="appointments">
    <div class="mc-craft-band__media">
        <img src="assets/images/editorial-craft.jpg" alt="Master Indian artisan weaving antique gold zari on Banarasi silk loom" loading="lazy">
    </div>
    <div class="mc-craft-band__content">
        <p class="mc-eyebrow mc-eyebrow--gold">Our Craft Philosophy</p>
        <h2>Every thread carries <em>a generation of artistry.</em></h2>
        <p>
            Unlike fast-fashion ethnic marketplaces, every Maharani Collections heirloom is commissioned directly with weaving clusters across Kanchipuram, Varanasi, and Jaipur. From hand-checked zari purity to complimentary video sizing consultations, we bring the warmth of a flagship bridal atelier directly to your home.
        </p>
        <div class="mc-craft-band__highlights">
            <div>
                <strong>21 Days</strong>
                <span>Avg. loom time per Kanjivaram</span>
            </div>
            <div>
                <strong>1-on-1</strong>
                <span>Virtual bridal styling</span>
            </div>
        </div>
        <div class="mc-craft-band__actions">
            <a href="collection.php?tag=Handloom" class="mc-btn mc-btn--gold">Explore Handloom Edit</a>
            <button type="button" class="mc-btn mc-btn--ghost-light js-open-size-guide">Tailoring &amp; Fit Guide</button>
        </div>
    </div>
</section>

<!-- 6. Shop by Occasion Curated Row -->
<section class="mc-section">
    <div class="mc-container">
        <?= render_section_header(
            'Dress the Moment',
            'Shop by Occasion',
            'Thoughtfully edited silhouettes tailored to every wedding ritual and festive evening.'
        ) ?>

        <div class="mc-occasion-grid">
            <a href="collection.php?occasion=Bridal" class="mc-occasion-card">
                <img src="assets/images/hero-bridal.jpg" alt="Bridal Ceremonies" loading="lazy">
                <div class="mc-occasion-card__scrim"></div>
                <div class="mc-occasion-card__text">
                    <span>The Ceremony</span>
                    <h3>Bridal Couture</h3>
                </div>
            </a>
            <a href="collection.php?occasion=Reception" class="mc-occasion-card">
                <img src="assets/images/prod-indowestern.jpg" alt="Cocktail & Reception" loading="lazy">
                <div class="mc-occasion-card__scrim"></div>
                <div class="mc-occasion-card__text">
                    <span>Evening Soirée</span>
                    <h3>Reception &amp; Cocktail</h3>
                </div>
            </a>
            <a href="collection.php?occasion=Festive" class="mc-occasion-card">
                <img src="assets/images/prod-saree-kanjivaram.jpg" alt="Festive & Navaratri" loading="lazy">
                <div class="mc-occasion-card__scrim"></div>
                <div class="mc-occasion-card__text">
                    <span>Garba &amp; Puja</span>
                    <h3>Festive &amp; Navaratri</h3>
                </div>
            </a>
            <a href="collection.php?category=mens" class="mc-occasion-card">
                <img src="assets/images/prod-mens.jpg" alt="Groomsmen & Menswear" loading="lazy">
                <div class="mc-occasion-card__scrim"></div>
                <div class="mc-occasion-card__text">
                    <span>Coordinated Dressing</span>
                    <h3>Groomsmen &amp; Men</h3>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- 7. Client Voices / Testimonials -->
<section class="mc-section mc-section--ivory">
    <div class="mc-container">
        <?= render_section_header(
            'Client Stories',
            'Cherished Across Every Celebration'
        ) ?>

        <div class="mc-testimonials-grid">
            <?php foreach ($TESTIMONIALS as $t): ?>
                <blockquote class="mc-testimonial">
                    <div class="mc-testimonial__stars" aria-label="5 out of 5 stars">★★★★★</div>
                    <p class="mc-testimonial__quote">“<?= e($t['quote']) ?>”</p>
                    <footer class="mc-testimonial__meta">
                        <strong><?= e($t['author']) ?></strong>
                        <span><?= e($t['location']) ?> · <?= e($t['item']) ?></span>
                    </footer>
                </blockquote>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
/**
 * Maharani Collections — Shared Header & Mega-Menu
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/components.php';
require_once __DIR__ . '/marketing.php';

$MC_SETTINGS = mc_get_settings();
$pageTitle = $pageTitle ?? ($MC_SETTINGS['seo_default_title'] ?: SITE_NAME . ' — ' . SITE_TAGLINE);
$pageDescription = $pageDescription ?? ($MC_SETTINGS['seo_default_description'] ?: 'Discover heirloom Kanjivaram & Banarasi sarees, bridal lehengas, Anarkali suits, Indo-Western couture, and Kundan jewellery.');
$pageKeywords = $MC_SETTINGS['seo_keywords'] ?? '';
$ogImage = $MC_SETTINGS['seo_og_image'] ?? 'assets/images/hero-bridal.jpg';
$ga4Id = trim((string)($MC_SETTINGS['ga4_measurement_id'] ?? ''));
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <?php if ($pageKeywords !== ''): ?>
        <meta name="keywords" content="<?= e($pageKeywords) ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <script type="application/ld+json">
        <?= json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'ClothingStore',
            'name' => SITE_NAME,
            'description' => $pageDescription,
            'url' => 'https://' . SITE_DOMAIN,
            'email' => SITE_EMAIL,
            'telephone' => SITE_PHONE,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>
    <?php if ($ga4Id !== '' && preg_match('/^G-[A-Z0-9]+$/i', $ga4Id)): ?>
    <!-- Google Analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga4Id) ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', <?= json_encode($ga4Id) ?>);
    </script>
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= (int)@filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body class="<?= e($bodyClass) ?>">

<!-- Announcement Bar -->
<div class="mc-announcement">
    <div class="mc-container mc-announcement__inner">
        <p class="mc-announcement__text">
            Complimentary US Express Shipping on orders over <span data-price-usd="<?= FREE_SHIPPING_THRESHOLD_USD ?>">$<?= FREE_SHIPPING_THRESHOLD_USD ?></span>
            <span class="mc-dot">•</span>
            <a href="collection.php?collection=navaratri">Shop the Navaratri &amp; Bridal Edit</a>
        </p>
        <div class="mc-announcement__tools">
            <label class="mc-currency" aria-label="Select currency">
                <select id="mcCurrencySelect">
                    <option value="USD">USD ($)</option>
                    <option value="INR">INR (₹)</option>
                </select>
            </label>
        </div>
    </div>
</div>

<!-- Sticky Main Header -->
<header class="mc-header" id="mcHeader">
    <div class="mc-container mc-header__inner">
        <!-- Mobile Menu Toggle -->
        <button type="button" class="mc-icon-btn mc-mobile-toggle" id="mcMobileMenuOpen" aria-label="Open menu">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>

        <!-- Brand Wordmark -->
        <a href="index.php" class="mc-brand" aria-label="<?= e(SITE_NAME) ?> Home">
            <img src="assets/images/logo-maharani.png" alt="<?= e(SITE_NAME) ?> By Pinal Patel" class="mc-brand__logo" width="302" height="113">
        </a>

        <!-- Desktop Navigation & Advanced Mega-Menu -->
        <nav class="mc-nav" aria-label="Primary navigation">
            <ul class="mc-nav__list">
                <?php foreach ($NAV_MENU as $item): ?>
                    <?php
                    $sections = $item['sections'] ?? [];
                    $featuredProds = [];
                    foreach (($item['featured_products'] ?? []) as $fp) {
                        $prodObj = get_product_by_id($fp['product_id']);
                        if ($prodObj) {
                            $featuredProds[] = $prodObj;
                        }
                    }
                    $promo = $item['promo'] ?? [];
                    $hasMega = !empty($sections);
                    $catImageSections = array_values(array_filter($sections, fn($s) => ($s['section_type'] ?? '') === 'category-images'));
                    $otherSections = array_values(array_filter($sections, fn($s) => ($s['section_type'] ?? '') !== 'category-images'));
                    $facetCols = [1 => [], 2 => [], 3 => [], 4 => []];
                    foreach ($otherSections as $sec) {
                        $ci = max(1, min(4, (int)($sec['column_index'] ?? 1)));
                        $facetCols[$ci][] = $sec;
                    }
                    ?>
                    <li class="mc-nav__item <?= $hasMega ? 'has-mega' : '' ?>" data-menu-slug="<?= e($item['slug']) ?>">
                        <a href="<?= e($item['url']) ?>" class="mc-nav__link"<?= $hasMega ? ' aria-haspopup="true" aria-expanded="false"' : '' ?>>
                            <?= e($item['label']) ?>
                            <?php if ($hasMega): ?>
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            <?php endif; ?>
                        </a>

                        <?php if ($hasMega): ?>
                            <div class="mc-mega mc-mega--advanced" data-mega-panel="<?= e($item['slug']) ?>">
                                <div class="mc-container">
                                    <!-- Interactive Facet Tab Bar -->
                                    <div class="mc-mega-tabs" role="tablist" aria-label="<?= e($item['label']) ?> menu sections">
                                        <button type="button" class="mc-mega-tab is-active" data-mega-tab="all" role="tab" aria-selected="true">All</button>
                                        <?php foreach ($sections as $sec): ?>
                                            <button type="button" class="mc-mega-tab" data-mega-tab="<?= e($sec['slug']) ?>" role="tab" aria-selected="false">
                                                <?= e($sec['name']) ?>
                                            </button>
                                        <?php endforeach; ?>
                                        <a href="<?= e($item['url']) ?>" class="mc-mega-tab-cta">View All <?= e(ucfirst(strtolower($item['label']))) ?> →</a>
                                    </div>

                                    <div class="mc-mega-adv__layout">
                                        <!-- Left: Category Image Cards + Organized Facets -->
                                        <div class="mc-mega-adv__main">
                                            <?php foreach ($catImageSections as $sec): ?>
                                                <div class="mc-mega-adv__cats" data-mega-section="<?= e($sec['slug']) ?>">
                                                    <div class="mc-mega-adv__sec-head">
                                                        <h4 class="mc-mega__heading"><?= e($sec['name']) ?></h4>
                                                    </div>
                                                    <div class="mc-mega-cat-grid">
                                                        <?php foreach ($sec['links'] as $link): ?>
                                                            <a href="<?= e($link['url']) ?>" class="mc-mega-cat-card">
                                                                <span class="mc-mega-cat-card__img">
                                                                    <img src="<?= e($link['image'] ?: 'assets/images/prod-saree-kanjivaram.jpg') ?>" alt="<?= e($link['label']) ?>" loading="lazy">
                                                                    <?php if (!empty($link['badge'])): ?>
                                                                        <span class="mc-mega__tag mc-mega__tag--<?= e($link['badge']) ?> mc-mega-cat-card__badge"><?= e($link['badge'] === 'hot' ? 'Popular' : ucfirst($link['badge'])) ?></span>
                                                                    <?php endif; ?>
                                                                </span>
                                                                <span class="mc-mega-cat-card__label"><?= e($link['label']) ?></span>
                                                            </a>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>

                                            <div class="mc-mega-adv__facets">
                                                <?php for ($ci = 1; $ci <= 4; $ci++): ?>
                                                    <?php if (empty($facetCols[$ci])) continue; ?>
                                                    <div class="mc-mega-adv__col">
                                                        <?php foreach ($facetCols[$ci] as $sec): ?>
                                                            <?php $st = $sec['section_type'] ?? 'list'; ?>
                                                            <div class="mc-mega__group" data-mega-section="<?= e($sec['slug']) ?>">
                                                                <h4 class="mc-mega__heading"><?= e($sec['name']) ?></h4>

                                                                <?php if ($st === 'swatches'): ?>
                                                                    <ul class="mc-mega-swatches">
                                                                        <?php foreach ($sec['links'] as $link): ?>
                                                                            <li>
                                                                                <a href="<?= e($link['url']) ?>" class="mc-mega-swatch">
                                                                                    <span class="mc-mega-swatch__dot" style="background: <?= e($link['color_hex'] ?: '#7C1D28') ?>;"></span>
                                                                                    <span><?= e($link['label']) ?></span>
                                                                                </a>
                                                                            </li>
                                                                        <?php endforeach; ?>
                                                                    </ul>
                                                                <?php elseif ($st === 'chips'): ?>
                                                                    <div class="mc-mega__chips">
                                                                        <?php foreach ($sec['links'] as $link): ?>
                                                                            <a href="<?= e($link['url']) ?>" class="mc-mega__chip"><?= e($link['label']) ?></a>
                                                                        <?php endforeach; ?>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <ul class="mc-mega__list">
                                                                        <?php foreach ($sec['links'] as $link): ?>
                                                                            <?php $b = $link['badge'] ?? ''; ?>
                                                                            <li>
                                                                                <a href="<?= e($link['url']) ?>" class="<?= $b === 'sale' ? 'mc-mega__link--sale' : ($b === 'value' ? 'mc-mega__link--value' : '') ?>">
                                                                                    <span><?= e($link['label']) ?></span>
                                                                                    <?php if ($b === 'new'): ?>
                                                                                        <span class="mc-mega__tag mc-mega__tag--new">New</span>
                                                                                    <?php elseif ($b === 'hot'): ?>
                                                                                        <span class="mc-mega__tag mc-mega__tag--hot">Fast</span>
                                                                                    <?php elseif ($b === 'sale'): ?>
                                                                                        <span class="mc-mega__tag mc-mega__tag--sale">Sale</span>
                                                                                    <?php endif; ?>
                                                                                </a>
                                                                            </li>
                                                                        <?php endforeach; ?>
                                                                    </ul>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endfor; ?>
                                            </div>
                                        </div>

                                        <!-- Right Showcase Rail: Promotional Banner + Featured Products -->
                                        <aside class="mc-mega-adv__rail">
                                            <?php if (!empty($promo['title'])): ?>
                                                <a href="<?= e($promo['cta_url'] ?: $item['url']) ?>" class="mc-mega-promo">
                                                    <img src="<?= e($promo['image'] ?: 'assets/images/hero-bridal.jpg') ?>" alt="<?= e($promo['title']) ?>" loading="lazy">
                                                    <span class="mc-mega-promo__scrim"></span>
                                                    <?php if (!empty($promo['badge'])): ?>
                                                        <span class="mc-mega-promo__badge"><?= e($promo['badge']) ?></span>
                                                    <?php endif; ?>
                                                    <span class="mc-mega-promo__body">
                                                        <?php if (!empty($promo['eyebrow'])): ?>
                                                            <span class="mc-mega-promo__eyebrow"><?= e($promo['eyebrow']) ?></span>
                                                        <?php endif; ?>
                                                        <strong class="mc-mega-promo__title"><?= e($promo['title']) ?></strong>
                                                        <?php if (!empty($promo['sub'])): ?>
                                                            <span class="mc-mega-promo__sub"><?= e($promo['sub']) ?></span>
                                                        <?php endif; ?>
                                                        <span class="mc-mega-promo__cta"><?= e($promo['cta_label'] ?: 'Explore Edit') ?> →</span>
                                                    </span>
                                                </a>
                                            <?php endif; ?>

                                            <?php if (!empty($featuredProds)): ?>
                                                <div class="mc-mega-prods">
                                                    <p class="mc-mega__sublabel">Featured Pieces</p>
                                                    <div class="mc-mega-prods__list">
                                                        <?php foreach (array_slice($featuredProds, 0, 3) as $fp): ?>
                                                            <a href="product.php?id=<?= urlencode($fp['id']) ?>" class="mc-mega-prod">
                                                                <img src="<?= e($fp['image']) ?>" alt="<?= e($fp['name']) ?>" loading="lazy">
                                                                <span class="mc-mega-prod__info">
                                                                    <span class="mc-mega-prod__name"><?= e($fp['name']) ?></span>
                                                                    <span class="mc-mega-prod__meta">
                                                                        <strong data-price-usd="<?= (float)$fp['price_usd'] ?>"><?= format_usd((float)$fp['price_usd']) ?></strong>
                                                                        <?php if (!empty($fp['compare_usd'])): ?>
                                                                            <del data-price-usd="<?= (float)$fp['compare_usd'] ?>"><?= format_usd((float)$fp['compare_usd']) ?></del>
                                                                        <?php endif; ?>
                                                                    </span>
                                                                </span>
                                                            </a>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </aside>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <li class="mc-nav__item">
                    <button type="button" class="mc-nav__link mc-nav__store js-open-store-modal" aria-label="Find Store">
                        <svg class="mc-store-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 10l1.5-5h11L17 10"></path>
                            <path d="M3 10v9a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-9"></path>
                            <path d="M3 10a2.3 2.3 0 0 0 4.6 0 2.3 2.3 0 0 0 4.6 0 2.3 2.3 0 0 0 4.8 0"></path>
                            <rect x="6" y="14" width="3.5" height="6"></rect>
                            <circle cx="18.5" cy="7.5" r="3"></circle>
                            <path d="M18.5 10.5c1.8-1.9 3-3.5 3-5a3 3 0 0 0-6 0c0 1.5 1.2 3.1 3 5z" fill="var(--bg)" stroke="currentColor"></path>
                            <circle cx="18.5" cy="5.5" r="0.9" fill="currentColor" stroke="none"></circle>
                        </svg>
                        <span>Find Store</span>
                    </button>
                </li>
            </ul>
        </nav>

        <!-- Utility Actions -->
        <div class="mc-header__actions">
            <button type="button" class="mc-icon-btn" id="mcSearchOpen" aria-label="Search catalog">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="20" y1="20" x2="16.2" y2="16.2"></line>
                </svg>
            </button>
            <button type="button" class="mc-icon-btn mc-action-badge" id="mcWishOpen" aria-label="Open wishlist">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                <span class="mc-count" id="mcWishCount" hidden>0</span>
            </button>
            <button type="button" class="mc-icon-btn mc-action-badge" id="mcCartOpen" aria-label="Open shopping bag">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <span class="mc-count" id="mcCartCount" hidden>0</span>
            </button>
        </div>
    </div>

    <!-- Secondary Category Navigation Strip -->
    <div class="mc-subnav" aria-label="Category quick links">
        <div class="mc-container mc-subnav__inner">
            <?php foreach ($SUB_NAV_MENU as $sub): ?>
                <?php
                $badgeClass = '';
                if (($sub['badge'] ?? '') === 'red') {
                    $badgeClass = ' mc-subnav__pill mc-subnav__pill--red';
                } elseif (($sub['badge'] ?? '') === 'dark') {
                    $badgeClass = ' mc-subnav__pill mc-subnav__pill--dark';
                }
                ?>
                <a href="<?= e($sub['url']) ?>" class="mc-subnav__link<?= $badgeClass ?>">
                    <?= e($sub['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<aside class="mc-drawer mc-drawer--left" id="mcMobileDrawer" aria-hidden="true">
    <div class="mc-drawer__head">
        <a href="index.php" class="mc-brand mc-brand--drawer" aria-label="<?= e(SITE_NAME) ?> Home">
            <img src="assets/images/logo-maharani.png" alt="<?= e(SITE_NAME) ?> By Pinal Patel" class="mc-brand__logo" width="302" height="113">
        </a>
        <button type="button" class="mc-icon-btn" data-close-drawer="mcMobileDrawer" aria-label="Close menu">✕</button>
    </div>
    <div class="mc-drawer__body">
        <nav class="mc-mobile-nav">
            <?php foreach ($NAV_MENU as $mIdx => $item): ?>
                <?php
                $mSections = $item['sections'] ?? [];
                $mPromo = $item['promo'] ?? [];
                $mProds = [];
                foreach (($item['featured_products'] ?? []) as $fp) {
                    $prodObj = get_product_by_id($fp['product_id']);
                    if ($prodObj) {
                        $mProds[] = $prodObj;
                    }
                }
                ?>
                <?php if (!empty($mSections)): ?>
                    <details class="mc-mobile-acc"<?= $mIdx === 0 ? ' open' : '' ?>>
                        <summary class="mc-mobile-acc__summary"><?= e($item['label']) ?></summary>
                        <div class="mc-mobile-acc__body">
                            <?php if (!empty($mPromo['title'])): ?>
                                <a href="<?= e($mPromo['cta_url'] ?: $item['url']) ?>" class="mc-mobile-promo">
                                    <img src="<?= e($mPromo['image']) ?>" alt="<?= e($mPromo['title']) ?>" loading="lazy">
                                    <span class="mc-mobile-promo__scrim"></span>
                                    <span class="mc-mobile-promo__body">
                                        <strong><?= e($mPromo['title']) ?></strong>
                                        <span><?= e($mPromo['cta_label'] ?: 'Explore') ?> →</span>
                                    </span>
                                </a>
                            <?php endif; ?>

                            <?php foreach ($mSections as $sec): ?>
                                <details class="mc-mobile-subacc">
                                    <summary class="mc-mobile-subacc__summary"><?= e($sec['name']) ?></summary>
                                    <div class="mc-mobile-subacc__links <?= ($sec['section_type'] ?? '') === 'category-images' ? 'mc-mobile-cat-thumbs' : '' ?>">
                                        <?php foreach ($sec['links'] as $link): ?>
                                            <?php if (($sec['section_type'] ?? '') === 'category-images'): ?>
                                                <a href="<?= e($link['url']) ?>" class="mc-mobile-cat-thumb">
                                                    <img src="<?= e($link['image'] ?: 'assets/images/prod-saree-kanjivaram.jpg') ?>" alt="<?= e($link['label']) ?>" loading="lazy">
                                                    <span><?= e($link['label']) ?></span>
                                                </a>
                                            <?php elseif (($sec['section_type'] ?? '') === 'swatches'): ?>
                                                <a href="<?= e($link['url']) ?>" class="mc-mega-swatch">
                                                    <span class="mc-mega-swatch__dot" style="background: <?= e($link['color_hex'] ?: '#7C1D28') ?>;"></span>
                                                    <span><?= e($link['label']) ?></span>
                                                </a>
                                            <?php else: ?>
                                                <a href="<?= e($link['url']) ?>" class="<?= ($link['badge'] ?? '') === 'sale' ? 'mc-mobile-nav__accent' : '' ?>">
                                                    <?= e($link['label']) ?>
                                                </a>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </details>
                            <?php endforeach; ?>

                            <?php if (!empty($mProds)): ?>
                                <div class="mc-mobile-prods">
                                    <p class="mc-mega__sublabel">Featured</p>
                                    <div class="mc-mobile-prods__scroll">
                                        <?php foreach ($mProds as $fp): ?>
                                            <a href="product.php?id=<?= urlencode($fp['id']) ?>" class="mc-mobile-prod-card">
                                                <img src="<?= e($fp['image']) ?>" alt="<?= e($fp['name']) ?>" loading="lazy">
                                                <span class="mc-mobile-prod-card__name"><?= e($fp['name']) ?></span>
                                                <strong data-price-usd="<?= (float)$fp['price_usd'] ?>"><?= format_usd((float)$fp['price_usd']) ?></strong>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </details>
                <?php else: ?>
                    <a href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
            <a href="#" class="js-open-store-modal">Find Store</a>
            <hr class="mc-mobile-sep">
            <?php foreach ($SUB_NAV_MENU as $sub): ?>
                <a href="<?= e($sub['url']) ?>" class="<?= !empty($sub['badge']) ? 'mc-mobile-nav__accent' : '' ?>">
                    <?= e($sub['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="mc-mobile-meta">
            <p><strong>Need Sizing Help?</strong></p>
            <p><?= e(SITE_PHONE) ?></p>
            <p><?= e(SITE_EMAIL) ?></p>
        </div>
    </div>
</aside>

<main>

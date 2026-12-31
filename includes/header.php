<?php
/**
 * Maharani Collections — Shared Header & Mega-Menu
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/components.php';

$pageTitle = $pageTitle ?? SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDescription = $pageDescription ?? 'Discover heirloom Kanjivaram & Banarasi sarees, bridal lehengas, Anarkali suits, Indo-Western couture, and Kundan jewellery curated for modern celebrations.';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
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

        <!-- Desktop Navigation & Mega-Menu -->
        <nav class="mc-nav" aria-label="Primary navigation">
            <ul class="mc-nav__list">
                <?php foreach ($NAV_MENU as $item): ?>
                    <?php $hasMega = !empty($item['columns']); ?>
                    <li class="mc-nav__item <?= $hasMega ? 'has-mega' : '' ?>">
                        <a href="<?= e($item['url'] ?? 'collection.php?category=' . urlencode($item['slug'])) ?>" class="mc-nav__link">
                            <?= e($item['label']) ?>
                            <?php if ($hasMega): ?>
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            <?php endif; ?>
                        </a>

                        <?php if ($hasMega): ?>
                            <?php if (($item['layout'] ?? '') === 'women-mega'): ?>
                                <?php
                                $groupedCols = [1 => [], 2 => [], 3 => [], 4 => []];
                                $collectionGroup = null;
                                foreach ($item['columns'] as $grp) {
                                    if (($grp['group_type'] ?? 'category') === 'collection') {
                                        $collectionGroup = $grp;
                                    } else {
                                        $ci = (int)($grp['column_index'] ?? 1);
                                        $ci = max(1, min(4, $ci));
                                        $groupedCols[$ci][] = $grp;
                                    }
                                }
                                ?>
                                <div class="mc-mega mc-mega--women">
                                    <div class="mc-container mc-mega-women__grid">
                                        <?php for ($ci = 1; $ci <= 4; $ci++): ?>
                                            <div class="mc-mega-women__col">
                                                <?php foreach ($groupedCols[$ci] as $grp): ?>
                                                    <div class="mc-mega__group">
                                                        <h4 class="mc-mega__heading">
                                                            <a href="<?= e($grp['url']) ?>"><?= e($grp['heading']) ?></a>
                                                        </h4>
                                                        <ul>
                                                            <?php foreach ($grp['links'] as $link): ?>
                                                                <li>
                                                                    <a href="<?= e($link['url']) ?>" class="<?= ($link['badge'] ?? '') === 'value' ? 'mc-mega__link--value' : '' ?>">
                                                                        <?= e($link['label']) ?>
                                                                    </a>
                                                                </li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endfor; ?>

                                        <?php if ($collectionGroup): ?>
                                            <div class="mc-mega-women__rail">
                                                <h4 class="mc-mega__heading">
                                                    <a href="<?= e($collectionGroup['url']) ?>"><?= e($collectionGroup['heading']) ?></a>
                                                </h4>
                                                <?php
                                                $editorialLinks = [];
                                                $shopByLinks = [];
                                                foreach ($collectionGroup['links'] as $link) {
                                                    if (($link['filter_type'] ?? '') === 'browse') {
                                                        $shopByLinks[] = $link;
                                                    } else {
                                                        $editorialLinks[] = $link;
                                                    }
                                                }
                                                ?>
                                                <ul class="mc-mega__rail-list">
                                                    <?php foreach ($editorialLinks as $link): ?>
                                                        <?php $b = $link['badge'] ?? ''; ?>
                                                        <li>
                                                            <a href="<?= e($link['url']) ?>" class="<?= $b === 'sale' ? 'mc-mega__link--sale' : '' ?>">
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

                                                <?php if (!empty($shopByLinks)): ?>
                                                    <div class="mc-mega__shopby">
                                                        <p class="mc-mega__sublabel">Quick Browse</p>
                                                        <div class="mc-mega__chips">
                                                            <?php foreach ($shopByLinks as $link): ?>
                                                                <a href="<?= e($link['url']) ?>" class="mc-mega__chip"><?= e(str_replace('Shop by ', '', $link['label'])) ?></a>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>

                                                <a href="collection.php" class="mc-mega__all-link">View All Women’s Styles <span>→</span></a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="mc-mega">
                                    <div class="mc-container mc-mega__grid">
                                        <div class="mc-mega__cols">
                                            <?php foreach ($item['columns'] as $col): ?>
                                                <div class="mc-mega__col">
                                                    <h4 class="mc-mega__heading"><?= e($col['heading']) ?></h4>
                                                    <ul>
                                                        <?php foreach ($col['links'] as $link): ?>
                                                            <li><a href="<?= e($link['url']) ?>"><?= e($link['label']) ?></a></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <a href="<?= e('collection.php?category=' . urlencode($item['slug'])) ?>" class="mc-mega__feature">
                                            <div class="mc-mega__feature-img">
                                                <img src="<?= e($item['featured_image']) ?>" alt="<?= e($item['featured_title']) ?>" loading="lazy">
                                            </div>
                                            <div class="mc-mega__feature-meta">
                                                <strong><?= e($item['featured_title']) ?></strong>
                                                <span><?= e($item['featured_sub']) ?> →</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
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
            <details class="mc-mobile-acc" open>
                <summary class="mc-mobile-acc__summary">WOMEN</summary>
                <div class="mc-mobile-acc__body">
                    <a href="collection.php" class="mc-mobile-acc__all">View All Women’s Styles →</a>
                    <?php foreach ($WOMEN_NAV_GROUPS as $grp): ?>
                        <details class="mc-mobile-subacc">
                            <summary class="mc-mobile-subacc__summary"><?= e($grp['heading']) ?></summary>
                            <div class="mc-mobile-subacc__links">
                                <a href="<?= e($grp['url']) ?>" class="mc-mobile-subacc__viewall">All <?= e($grp['heading']) ?></a>
                                <?php foreach ($grp['links'] as $link): ?>
                                    <a href="<?= e($link['url']) ?>" class="<?= ($link['badge'] ?? '') === 'sale' ? 'mc-mobile-nav__accent' : '' ?>">
                                        <?= e($link['label']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </details>
            <a href="collection.php?category=mens">MEN</a>
            <a href="collection.php?collection=aara">LUXE</a>
            <a href="collection.php?collection=bridal">BRIDAL</a>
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

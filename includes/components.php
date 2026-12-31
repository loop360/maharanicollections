<?php
/**
 * Maharani Collections — Reusable UI Components
 */

function render_product_card(array $product): string
{
    $id = e($product['id']);
    $name = e($product['name']);
    $cat = e($product['category_label']);
    $gallery = !empty($product['gallery']) ? $product['gallery'] : [$product['image']];
    $img = e($gallery[0]);
    $secondaryImg = e($gallery[1] ?? $gallery[0]);
    $priceUsd = (float)$product['price_usd'];
    $compareUsd = !empty($product['compare_usd']) ? (float)$product['compare_usd'] : null;
    $discountPct = ($compareUsd && $compareUsd > $priceUsd)
        ? (int)round((($compareUsd - $priceUsd) / $compareUsd) * 100)
        : 0;

    $rawBadge = (string)($product['badge'] ?? '');
    $badgeClass = 'mc-badge';
    if (stripos($rawBadge, 'new') !== false) {
        $badgeClass .= ' mc-badge--new';
    } elseif (stripos($rawBadge, 'bestseller') !== false) {
        $badgeClass .= ' mc-badge--bestseller';
    } elseif (stripos($rawBadge, 'limited') !== false || stripos($rawBadge, 'heirloom') !== false || stripos($rawBadge, 'signature') !== false) {
        $badgeClass .= ' mc-badge--limited';
    }
    $badge = $rawBadge !== '' ? '<span class="' . $badgeClass . '">' . e($rawBadge) . '</span>' : '';
    $discountBadge = $discountPct > 0
        ? '<span class="mc-discount-pill">' . $discountPct . '% OFF</span>'
        : '';

    $colorHex = e($product['color_hex']);
    $colorName = e($product['color']);
    $url = 'product.php?id=' . urlencode($product['id']);
    $rating = number_format((float)$product['rating'], 1);
    $reviews = (int)$product['reviews'];
    $dispatch = e((string)($product['dispatch'] ?? 'Ships in 3–5 business days'));
    $isReady = in_array('Ready to Ship', $product['tags'] ?? [], true);
    $readyHtml = $isReady
        ? '<span class="mc-status-rts">● Ready to Ship</span>'
        : '<span class="mc-status-mto">Made to Order</span>';

    $sizes = $product['sizes'] ?? [];
    $shortSizes = array_slice($sizes, 0, 5);
    $sizesHtml = '';
    if (!empty($shortSizes)) {
        $sizeSpans = array_map(function ($s) {
            $label = preg_replace('/\s*\(.*?\)/', '', (string)$s);
            return '<span class="mc-card__size">' . e($label) . '</span>';
        }, $shortSizes);
        $extra = count($sizes) > 5 ? '<span class="mc-card__size mc-card__size--more">+' . (count($sizes) - 5) . '</span>' : '';
        $sizesHtml = '<div class="mc-card__sizes" aria-label="Available sizes">' . implode('', $sizeSpans) . $extra . '</div>';
    }

    $galleryDotsHtml = '';
    if (count($gallery) > 1) {
        $dots = [];
        foreach ($gallery as $idx => $gImg) {
            $activeCls = $idx === 0 ? ' is-active' : '';
            $dots[] = '<button type="button" class="mc-card__dot js-card-gallery-dot' . $activeCls . '" data-src="' . e($gImg) . '" aria-label="Show image ' . ($idx + 1) . ' for ' . $name . '"></button>';
        }
        $galleryDotsHtml = '<div class="mc-card__dots">' . implode('', $dots) . '</div>';
    }

    $priceFormatted = format_usd($priceUsd);
    $compareHtml = $compareUsd
        ? '<span class="mc-price-compare" data-price-usd="' . $compareUsd . '">' . format_usd($compareUsd) . '</span>'
        : '';

    return <<<HTML
    <article class="mc-card" data-product-id="{$id}">
        <div class="mc-card__media">
            <a href="{$url}" class="mc-card__image-link" aria-label="{$name}">
                <img src="{$img}" alt="{$name}" class="mc-card__img mc-card__img--primary" loading="lazy">
                <img src="{$secondaryImg}" alt="{$name} alternate view" class="mc-card__img mc-card__img--hover" loading="lazy">
            </a>
            {$badge}
            {$galleryDotsHtml}
            <button type="button" class="mc-card__wish js-toggle-wish" data-id="{$id}" aria-label="Save {$name} to wishlist">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <div class="mc-card__quick-actions">
                <button type="button" class="mc-btn mc-btn--ghost-light mc-btn--sm js-quick-view" data-id="{$id}">Quick View</button>
                <button type="button" class="mc-btn mc-btn--primary mc-btn--sm js-quick-add" data-id="{$id}">Add to Bag</button>
            </div>
        </div>
        <div class="mc-card__body">
            <div class="mc-card__meta">
                <span class="mc-card__cat">{$cat}</span>
                <span class="mc-card__rating" aria-label="Rated {$rating} out of 5">
                    ★ {$rating} <span class="mc-card__rev">({$reviews})</span>
                </span>
            </div>
            <h3 class="mc-card__title">
                <a href="{$url}">{$name}</a>
            </h3>
            <div class="mc-card__footer">
                <div class="mc-card__price-wrap">
                    <span class="mc-price" data-price-usd="{$priceUsd}">{$priceFormatted}</span>
                    {$compareHtml}
                    {$discountBadge}
                </div>
                <span class="mc-swatch-inline" title="{$colorName}">
                    <span class="mc-swatch" style="background-color: {$colorHex};"></span>
                </span>
            </div>
            {$sizesHtml}
            <div class="mc-card__shipping">
                {$readyHtml}
                <span class="mc-card__dispatch">{$dispatch}</span>
            </div>
        </div>
    </article>
HTML;
}

function render_section_header(string $eyebrow, string $title, string $subtitle = '', string $ctaLabel = '', string $ctaUrl = ''): string
{
    $subHtml = $subtitle ? '<p class="mc-section-head__sub">' . e($subtitle) . '</p>' : '';
    $ctaHtml = ($ctaLabel && $ctaUrl)
        ? '<a href="' . e($ctaUrl) . '" class="mc-link-arrow">' . e($ctaLabel) . ' <span>→</span></a>'
        : '';

    return <<<HTML
    <div class="mc-section-head">
        <div>
            <p class="mc-eyebrow">{$eyebrow}</p>
            <h2 class="mc-section-head__title">{$title}</h2>
            {$subHtml}
        </div>
        {$ctaHtml}
    </div>
HTML;
}

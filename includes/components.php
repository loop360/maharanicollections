<?php
/**
 * Maharani Collections — Reusable UI Components
 */

function render_product_card(array $product): string
{
    $id = e($product['id']);
    $name = e($product['name']);
    $cat = e($product['category_label']);
    $img = e($product['image']);
    $secondaryImg = e($product['gallery'][1] ?? $product['image']);
    $priceUsd = (float)$product['price_usd'];
    $compareUsd = $product['compare_usd'] ? (float)$product['compare_usd'] : null;
    $badge = !empty($product['badge']) ? '<span class="mc-badge">' . e($product['badge']) . '</span>' : '';
    $colorHex = e($product['color_hex']);
    $colorName = e($product['color']);
    $url = 'product.php?id=' . urlencode($product['id']);
    $rating = number_format((float)$product['rating'], 1);
    $reviews = (int)$product['reviews'];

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
                </div>
                <span class="mc-swatch" title="{$colorName}" style="background-color: {$colorHex};"></span>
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

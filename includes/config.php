<?php
/**
 * Maharani Collections — Global Configuration
 * Ready for XAMPP at http://localhost/maharanicollections/
 */

define('SITE_NAME', 'Maharani Collections');
define('SITE_TAGLINE', 'Timeless Indian Couture & Handloom Heritage');
define('SITE_DOMAIN', 'www.maharanicollections.com');
define('SITE_EMAIL', 'concierge@maharanicollections.com');
define('SITE_PHONE', '+1 (469) 555-0194');
define('FREE_SHIPPING_THRESHOLD_USD', 199);

/**
 * Determine base URL dynamically so assets and links work
 * regardless of whether deployed at / or /maharanicollections/
 */
function base_url(string $path = ''): string
{
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $base = rtrim($scriptDir, '/');
    // Keep base pointing to project root if called from subdirectories
    if ($base === '/includes') {
        $base = '';
    }
    $cleanPath = ltrim($path, '/');
    return ($base === '' ? '' : $base) . ($cleanPath === '' ? '/' : '/' . $cleanPath);
}

/**
 * Safe HTML escaping helper
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Format USD price cleanly (client-side JS handles live USD/INR toggling)
 */
function format_usd(float $amount): string
{
    return '$' . number_format($amount, 0);
}

/**
 * Get current active script name for nav highlight
 */
function active_page(): string
{
    return basename($_SERVER['PHP_SELF'] ?? 'index.php');
}

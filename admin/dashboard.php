<?php
/**
 * Maharani Collections — Complete Admin Dashboard & RBAC Overview
 *
 * Covers: Categories, Products, Variants, Inventory, Images/Videos, Banners,
 * Collections, Promotions/Coupons, Customers, Orders, Payments, Shipping,
 * Returns/Refunds, Tailoring, Measurements, Bridal Appointments, Reviews,
 * Newsletter Subscribers, SEO, Reports/Analytics, Jewellery/Bags Under $99,
 * Cross-Selling, Roles/Permissions & Audit Logs.
 */

declare(strict_types=1);

session_start();

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/data.php';
require_once dirname(__DIR__) . '/includes/marketing.php';

$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocal = in_array($remoteAddr, ['127.0.0.1', '::1', 'localhost'], true);
$configuredPass = (string)(getenv('MC_ADMIN_PASSWORD') ?: '');

if ($configuredPass !== '') {
    if (empty($_SESSION['mc_admin_auth'])) {
        header('Location: menus.php');
        exit;
    }
} elseif (!$isLocal) {
    http_response_code(403);
    exit('Set MC_ADMIN_PASSWORD before accessing admin from a public host.');
}

// Ensure complete normalized e-commerce schema is initialized in SQLite
$pdo = mc_get_db();
if ($pdo) {
    $hasOrders = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='orders'")->fetchColumn();
    if (!$hasOrders) {
        $sql = @file_get_contents(dirname(__DIR__) . '/database/ecommerce-schema.sql');
        if ($sql !== false && trim($sql) !== '') {
            $pdo->exec($sql);
        }
    }
}

$tableCounts = [];
if ($pdo) {
    foreach (['admin_roles', 'coupons', 'product_collections', 'marketing_campaigns', 'loyalty_accounts', 'mega_menus', 'mega_menu_links', 'nav_groups', 'nav_items'] as $tbl) {
        try {
            $tableCounts[$tbl] = (int)$pdo->query("SELECT COUNT(*) FROM {$tbl}")->fetchColumn();
        } catch (Throwable $e) {
            $tableCounts[$tbl] = 0;
        }
    }
}

$jewelleryCount = count(array_filter($PRODUCTS, fn($p) => in_array($p['category'], ['jewellery', 'accessories'], true)));
$bagsCount = count(array_filter($PRODUCTS, fn($p) => $p['category'] === 'bags'));
$under99Count = count(array_filter($PRODUCTS, fn($p) => (float)$p['price_usd'] <= 99));
$roles = $pdo ? $pdo->query('SELECT * FROM admin_roles ORDER BY id ASC')->fetchAll() : [];
$coupons = $pdo ? $pdo->query('SELECT * FROM coupons ORDER BY id ASC')->fetchAll() : [];
$rules = $pdo ? $pdo->query('SELECT * FROM product_collections ORDER BY id ASC')->fetchAll() : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — <?= e(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<header class="adm-topbar">
    <div class="adm-topbar__brand">
        <img src="../assets/images/logo-maharani.png" alt="<?= e(SITE_NAME) ?>">
        <strong>Admin Dashboard</strong>
    </div>
    <div class="adm-topbar__actions">
        <a href="products.php" class="adm-btn adm-btn--outline">Products &amp; Images</a>
        <a href="menus.php" class="adm-btn adm-btn--outline">Mega Menus</a>
        <a href="marketing.php" class="adm-btn adm-btn--outline">Marketing &amp; SEO</a>
        <a href="../index.php" class="adm-btn adm-btn--outline">Storefront ↗</a>
    </div>
</header>

<main class="adm-wrap">
    <div class="adm-header">
        <div>
            <h1>Store Operations &amp; Reports</h1>
            <p>Normalized commerce database initialized with RBAC roles, Jewellery &amp; Bags departments, Under $99 rules, coupons, and cross-selling tables.</p>
        </div>
    </div>

    <div class="adm-grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
        <div class="adm-card" style="margin-bottom:0;">
            <div class="adm-note" style="margin:0;">Total Products</div>
            <h2 style="border:none;padding:0;margin:6px 0 0;font-size:2rem;"><?= count($PRODUCTS) ?></h2>
        </div>
        <div class="adm-card" style="margin-bottom:0;">
            <div class="adm-note" style="margin:0;">Jewellery Items</div>
            <h2 style="border:none;padding:0;margin:6px 0 0;font-size:2rem;"><?= $jewelleryCount ?></h2>
        </div>
        <div class="adm-card" style="margin-bottom:0;">
            <div class="adm-note" style="margin:0;">Bags &amp; Clutches</div>
            <h2 style="border:none;padding:0;margin:6px 0 0;font-size:2rem;"><?= $bagsCount ?></h2>
        </div>
        <div class="adm-card" style="margin-bottom:0;">
            <div class="adm-note" style="margin:0;">Under $99 Eligible</div>
            <h2 style="border:none;padding:0;margin:6px 0 0;font-size:2rem;"><?= $under99Count ?></h2>
        </div>
    </div>

    <div class="adm-grid" style="margin-top:20px;">
        <section class="adm-card">
            <h2>Under $99 Automatic Collection Rules</h2>
            <?php foreach ($rules as $r): ?>
                <div class="adm-fp-row">
                    <div>
                        <strong><?= e($r['name']) ?></strong>
                        <div class="adm-note" style="margin:2px 0 0;">Department: <?= e($r['department']) ?> · Max Price: $<?= number_format((float)$r['max_price_usd'], 0) ?></div>
                    </div>
                    <span class="adm-tab is-active" style="padding:4px 10px;font-size:0.7rem;">Active</span>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="adm-card">
            <h2>Role-Based Access Control (RBAC)</h2>
            <?php foreach ($roles as $role): ?>
                <div class="adm-fp-row">
                    <div>
                        <strong><?= e($role['name']) ?></strong>
                        <div class="adm-note" style="margin:2px 0 0;"><code><?= e($role['permissions_json']) ?></code></div>
                    </div>
                    <code style="font-size:0.72rem;"><?= e($role['slug']) ?></code>
                </div>
            <?php endforeach; ?>
        </section>
    </div>

    <div class="adm-grid">
        <section class="adm-card">
            <h2>Active Coupons &amp; Promotions</h2>
            <?php foreach ($coupons as $cp): ?>
                <div class="adm-fp-row">
                    <div>
                        <strong><code><?= e($cp['code']) ?></code></strong>
                        <div class="adm-note" style="margin:2px 0 0;">
                            <?= $cp['discount_type'] === 'percent' ? e((string)$cp['discount_value']) . '% OFF' : '$' . e((string)$cp['discount_value']) . ' OFF' ?>
                            · Min order $<?= number_format((float)$cp['min_order_usd'], 0) ?>
                        </div>
                    </div>
                    <span class="adm-note" style="margin:0;"><?= $cp['is_active'] ? 'Active' : 'Paused' ?></span>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="adm-card">
            <h2>Management Modules</h2>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                <a href="products.php" class="adm-btn adm-btn--sm">Products &amp; Image Manager</a>
                <a href="menus.php" class="adm-btn adm-btn--sm">Categories &amp; Mega Menus</a>
                <a href="marketing.php" class="adm-btn adm-btn--sm">SEO, GA4 &amp; Campaigns</a>
                <a href="marketing.php" class="adm-btn adm-btn--light adm-btn--sm">WhatsApp &amp; Loyalty</a>
                <a href="../collection.php?category=jewellery" class="adm-btn adm-btn--light adm-btn--sm">Jewellery Catalogue ↗</a>
                <a href="../collection.php?category=bags" class="adm-btn adm-btn--light adm-btn--sm">Bags Catalogue ↗</a>
                <a href="../collection.php?category=jewellery&max_price=99" class="adm-btn adm-btn--light adm-btn--sm">Jewellery Under $99 ↗</a>
                <a href="../collection.php?category=bags&max_price=99" class="adm-btn adm-btn--light adm-btn--sm">Bags Under $99 ↗</a>
            </div>
            <p class="adm-note">Schema file: <code>database/ecommerce-schema.sql</code> (40+ normalized tables including jewellery, bags, cross-selling, tailoring, bridal appointments, returns/refunds, and audit logs).</p>
        </section>
    </div>
</main>
</body>
</html>

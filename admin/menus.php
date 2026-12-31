<?php
/**
 * Maharani Collections — Dynamic Mega Menu Admin Panel
 *
 * Manages:
 * - Top-level menus & promotional banners
 * - Organized sections (Category, Style, Fabric, Occasion, Colour, Shopper, Price range, Featured collections)
 * - Section links, category images, colour swatches, and badges
 * - Featured products pinned inside each mega menu
 *
 * Security:
 * - CSRF protection on all POST actions.
 * - Set environment variable MC_ADMIN_PASSWORD before exposing on a public PHP server.
 *   On localhost / 127.0.0.1 (XAMPP), it opens directly if MC_ADMIN_PASSWORD is unset.
 */

declare(strict_types=1);

session_start();

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/data.php';

$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocal = in_array($remoteAddr, ['127.0.0.1', '::1', 'localhost'], true);
$configuredPass = (string)(getenv('MC_ADMIN_PASSWORD') ?: '');

if ($configuredPass !== '') {
    if (isset($_POST['mc_admin_login'])) {
        $submitted = (string)($_POST['password'] ?? '');
        if (hash_equals($configuredPass, $submitted)) {
            $_SESSION['mc_admin_auth'] = true;
        } else {
            $loginError = 'Invalid admin password.';
        }
    }
    if (isset($_GET['logout'])) {
        unset($_SESSION['mc_admin_auth']);
        header('Location: menus.php');
        exit;
    }
    $isAuthed = !empty($_SESSION['mc_admin_auth']);
} elseif ($isLocal) {
    $isAuthed = true;
} else {
    http_response_code(403);
    echo '<!DOCTYPE html><html><body style="font-family:sans-serif;padding:40px;"><h2>Admin panel locked</h2><p>Set the <code>MC_ADMIN_PASSWORD</code> environment variable before accessing the admin panel from a public host.</p></body></html>';
    exit;
}

if (empty($_SESSION['mc_csrf'])) {
    $_SESSION['mc_csrf'] = bin2hex(random_bytes(24));
}
$csrf = $_SESSION['mc_csrf'];

// Discover available local images for convenient dropdown pickers
$imageFiles = [];
$imgDir = dirname(__DIR__) . '/assets/images';
if (is_dir($imgDir)) {
    foreach (scandir($imgDir) ?: [] as $f) {
        if (preg_match('/\.(jpe?g|png|webp)$/i', $f)) {
            $imageFiles[] = 'assets/images/' . $f;
        }
    }
}

$flash = '';
$flashType = 'ok';

if ($isAuthed && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $postedCsrf = (string)($_POST['csrf'] ?? '');
    if (!hash_equals($csrf, $postedCsrf)) {
        $flash = 'Security token mismatch. Please refresh and try again.';
        $flashType = 'err';
    } else {
        try {
            $action = (string)$_POST['action'];
            switch ($action) {
                case 'update_menu':
                    mc_update_mega_menu((string)$_POST['menu_slug'], $_POST);
                    $flash = 'Menu & promotional banner updated.';
                    break;
                case 'create_section':
                    mc_create_mega_section($_POST);
                    $flash = 'New section added.';
                    break;
                case 'update_section':
                    mc_update_mega_section((int)$_POST['section_id'], $_POST);
                    $flash = 'Section updated.';
                    break;
                case 'delete_section':
                    mc_delete_mega_section((int)$_POST['section_id']);
                    $flash = 'Section deleted.';
                    break;
                case 'create_link':
                    mc_create_mega_link($_POST);
                    $flash = 'Menu link added.';
                    break;
                case 'update_link':
                    mc_update_mega_link((int)$_POST['link_id'], $_POST);
                    $flash = 'Menu link updated.';
                    break;
                case 'delete_link':
                    mc_delete_mega_link((int)$_POST['link_id']);
                    $flash = 'Menu link removed.';
                    break;
                case 'add_product':
                    mc_add_mega_product((string)$_POST['menu_slug'], (string)$_POST['product_id'], (int)($_POST['sort_order'] ?? 10));
                    $flash = 'Featured product pinned to menu.';
                    break;
                case 'delete_product':
                    mc_delete_mega_product((int)$_POST['row_id']);
                    $flash = 'Featured product removed.';
                    break;
                default:
                    $flash = 'Unknown action.';
                    $flashType = 'err';
            }
        } catch (Throwable $e) {
            $flash = 'Error: ' . $e->getMessage();
            $flashType = 'err';
        }
    }
}

$allMenus = $isAuthed ? mc_get_advanced_mega_menus(true) : [];
$activeMenuSlug = (string)($_GET['menu'] ?? ($_POST['menu_slug'] ?? ($allMenus[0]['slug'] ?? 'women')));
$currentMenu = null;
foreach ($allMenus as $m) {
    if ($m['slug'] === $activeMenuSlug) {
        $currentMenu = $m;
        break;
    }
}
if (!$currentMenu && !empty($allMenus)) {
    $currentMenu = $allMenus[0];
    $activeMenuSlug = $currentMenu['slug'];
}

$sectionTypes = [
    'category-images' => 'Category Images Grid',
    'list' => 'Text List',
    'swatches' => 'Colour Swatches',
    'chips' => 'Pill Chips',
    'collections' => 'Featured Collections',
];
$badgeOptions = ['' => 'None', 'new' => 'New', 'hot' => 'Fast / Popular', 'sale' => 'Sale', 'value' => 'Value Highlight'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mega Menu Admin — <?= e(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<header class="adm-topbar">
    <div class="adm-topbar__brand">
        <img src="../assets/images/logo-maharani.png" alt="<?= e(SITE_NAME) ?>">
        <strong>Mega Menu Manager</strong>
    </div>
    <div class="adm-topbar__actions">
        <a href="dashboard.php" class="adm-btn adm-btn--outline">Dashboard</a>
        <a href="products.php" class="adm-btn adm-btn--outline">Products &amp; Images</a>
        <a href="marketing.php" class="adm-btn adm-btn--outline">Marketing &amp; SEO</a>
        <a href="../index.php" class="adm-btn adm-btn--outline">View Storefront ↗</a>
        <?php if ($configuredPass !== '' && $isAuthed): ?>
            <a href="?logout=1" class="adm-btn adm-btn--outline">Sign Out</a>
        <?php endif; ?>
    </div>
</header>

<?php if (!$isAuthed): ?>
    <div class="adm-login">
        <h2 style="font-family:'Cormorant Garamond',serif;margin-top:0;color:#5a1322;">Admin Sign In</h2>
        <?php if (!empty($loginError)): ?>
            <div class="adm-alert adm-alert--err"><?= e($loginError) ?></div>
        <?php endif; ?>
        <form method="post">
            <label class="adm-field">
                Admin Password
                <input type="password" name="password" required autofocus>
            </label>
            <div style="margin-top:14px;">
                <button type="submit" name="mc_admin_login" class="adm-btn" style="width:100%;">Unlock Menu Manager</button>
            </div>
        </form>
    </div>
<?php else: ?>
    <main class="adm-wrap">
        <div class="adm-header">
            <div>
                <h1>Dynamic Navigation &amp; Mega Menu</h1>
                <p>Database-backed manager for Category, Style, Fabric, Occasion, Colour, Shopper, Price Range, Featured Collections, Promo Banners &amp; Featured Products.</p>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="adm-alert adm-alert--<?= e($flashType) ?>"><?= e($flash) ?></div>
        <?php endif; ?>

        <nav class="adm-menu-tabs" aria-label="Select menu">
            <?php foreach ($allMenus as $m): ?>
                <a href="?menu=<?= urlencode($m['slug']) ?>" class="adm-tab <?= $m['slug'] === $activeMenuSlug ? 'is-active' : '' ?>">
                    <?= e($m['label']) ?><?= !$m['is_active'] ? ' (Hidden)' : '' ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if ($currentMenu): ?>
            <div class="adm-grid">
                <!-- Promotional Banner & Menu Settings -->
                <section class="adm-card">
                    <h2><?= e($currentMenu['label']) ?> — Promo Banner &amp; Settings</h2>
                    <form method="post" class="adm-form-grid">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="update_menu">
                        <input type="hidden" name="menu_slug" value="<?= e($currentMenu['slug']) ?>">

                        <label class="adm-field">Menu Label
                            <input type="text" name="label" value="<?= e($currentMenu['label']) ?>" required>
                        </label>
                        <label class="adm-field">Menu URL
                            <input type="text" name="url" value="<?= e($currentMenu['url']) ?>" required>
                        </label>
                        <label class="adm-field">Promo Eyebrow
                            <input type="text" name="promo_eyebrow" value="<?= e($currentMenu['promo']['eyebrow']) ?>">
                        </label>
                        <label class="adm-field">Promo Badge
                            <input type="text" name="promo_badge" value="<?= e($currentMenu['promo']['badge']) ?>" placeholder="New Season">
                        </label>
                        <label class="adm-field full">Promo Headline
                            <input type="text" name="promo_title" value="<?= e($currentMenu['promo']['title']) ?>">
                        </label>
                        <label class="adm-field full">Promo Subtitle
                            <input type="text" name="promo_sub" value="<?= e($currentMenu['promo']['sub']) ?>">
                        </label>
                        <label class="adm-field">CTA Label
                            <input type="text" name="promo_cta_label" value="<?= e($currentMenu['promo']['cta_label']) ?>">
                        </label>
                        <label class="adm-field">CTA URL
                            <input type="text" name="promo_cta_url" value="<?= e($currentMenu['promo']['cta_url']) ?>">
                        </label>
                        <label class="adm-field full">Promo Image
                            <select name="promo_image">
                                <?php foreach ($imageFiles as $imgPath): ?>
                                    <option value="<?= e($imgPath) ?>" <?= $currentMenu['promo']['image'] === $imgPath ? 'selected' : '' ?>><?= e($imgPath) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="adm-field">Sort Order
                            <input type="number" name="sort_order" value="<?= (int)$currentMenu['sort_order'] ?>">
                        </label>
                        <label class="adm-check" style="align-self:end;padding-bottom:8px;">
                            <input type="checkbox" name="is_active" value="1" <?= $currentMenu['is_active'] ? 'checked' : '' ?>>
                            <span>Active in Header</span>
                        </label>
                        <div class="full">
                            <button type="submit" class="adm-btn">Save Promo Banner</button>
                        </div>
                    </form>
                </section>

                <!-- Featured Products in Mega Menu -->
                <section class="adm-card">
                    <h2><?= e($currentMenu['label']) ?> — Featured Products</h2>
                    <?php if (empty($currentMenu['featured_products'])): ?>
                        <p class="adm-note">No featured products pinned yet.</p>
                    <?php else: ?>
                        <?php foreach ($currentMenu['featured_products'] as $fpRow): ?>
                            <?php $prod = get_product_by_id($fpRow['product_id']); ?>
                            <div class="adm-fp-row">
                                <div class="adm-fp-info">
                                    <?php if ($prod): ?>
                                        <img src="../<?= e($prod['image']) ?>" alt="<?= e($prod['name']) ?>">
                                        <div>
                                            <strong style="font-size:0.84rem;"><?= e($prod['name']) ?></strong>
                                            <div style="font-size:0.75rem;color:#665d58;"><?= format_usd((float)$prod['price_usd']) ?> · Order #<?= (int)$fpRow['sort_order'] ?></div>
                                        </div>
                                    <?php else: ?>
                                        <span><?= e($fpRow['product_id']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <form method="post">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="action" value="delete_product">
                                    <input type="hidden" name="menu_slug" value="<?= e($currentMenu['slug']) ?>">
                                    <input type="hidden" name="row_id" value="<?= (int)$fpRow['id'] ?>">
                                    <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">Remove</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <form method="post" class="adm-form-grid" style="margin-top:16px;padding-top:14px;border-top:1px solid #e5ddd1;">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="add_product">
                        <input type="hidden" name="menu_slug" value="<?= e($currentMenu['slug']) ?>">
                        <label class="adm-field full">Pin Product
                            <select name="product_id" required>
                                <?php foreach ($PRODUCTS as $p): ?>
                                    <option value="<?= e($p['id']) ?>"><?= e($p['name']) ?> (<?= format_usd((float)$p['price_usd']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="adm-field">Sort Order
                            <input type="number" name="sort_order" value="10">
                        </label>
                        <div style="align-self:end;">
                            <button type="submit" class="adm-btn" style="width:100%;">Pin to Mega Menu</button>
                        </div>
                    </form>
                </section>
            </div>

            <!-- Add New Organized Section -->
            <section class="adm-card">
                <h2>Add New Section to <?= e($currentMenu['label']) ?></h2>
                <form method="post" class="adm-form-grid">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="create_section">
                    <input type="hidden" name="menu_slug" value="<?= e($currentMenu['slug']) ?>">
                    <label class="adm-field">Section Name
                        <input type="text" name="name" placeholder="e.g. Style, Fabric, Occasion" required>
                    </label>
                    <label class="adm-field">Display Type
                        <select name="section_type">
                            <?php foreach ($sectionTypes as $val => $lbl): ?>
                                <option value="<?= e($val) ?>"><?= e($lbl) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="adm-field">Column (1–4, 0 for top Category image row)
                        <input type="number" name="column_index" min="0" max="4" value="1">
                    </label>
                    <label class="adm-field">Sort Order
                        <input type="number" name="sort_order" value="10">
                    </label>
                    <label class="adm-check">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span>Visible</span>
                    </label>
                    <div>
                        <button type="submit" class="adm-btn">Add Section</button>
                    </div>
                </form>
            </section>

            <!-- Existing Sections & Their Links -->
            <section class="adm-card">
                <h2><?= e($currentMenu['label']) ?> — Sections &amp; Links (<?= count($currentMenu['sections']) ?>)</h2>
                <?php foreach ($currentMenu['sections'] as $sec): ?>
                    <div class="adm-section-card">
                        <div class="adm-section-head">
                            <form method="post" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;flex:1;">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="action" value="update_section">
                                <input type="hidden" name="menu_slug" value="<?= e($currentMenu['slug']) ?>">
                                <input type="hidden" name="section_id" value="<?= (int)$sec['id'] ?>">
                                <input type="text" name="name" value="<?= e($sec['name']) ?>" style="max-width:190px;font-weight:700;">
                                <select name="section_type" style="max-width:170px;">
                                    <?php foreach ($sectionTypes as $val => $lbl): ?>
                                        <option value="<?= e($val) ?>" <?= $sec['section_type'] === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="number" name="column_index" min="0" max="4" value="<?= (int)$sec['column_index'] ?>" title="Column 0-4" style="max-width:68px;">
                                <input type="number" name="sort_order" value="<?= (int)$sec['sort_order'] ?>" title="Order" style="max-width:68px;">
                                <label class="adm-check">
                                    <input type="checkbox" name="is_active" value="1" <?= $sec['is_active'] ? 'checked' : '' ?>>
                                    <span>On</span>
                                </label>
                                <button type="submit" class="adm-btn adm-btn--sm">Update</button>
                            </form>
                            <form method="post" onsubmit="return confirm('Delete this section and all its links?');">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="action" value="delete_section">
                                <input type="hidden" name="menu_slug" value="<?= e($currentMenu['slug']) ?>">
                                <input type="hidden" name="section_id" value="<?= (int)$sec['id'] ?>">
                                <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">Delete Section</button>
                            </form>
                        </div>

                        <?php foreach ($sec['links'] as $link): ?>
                            <form method="post" class="adm-inline-row">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="action" value="update_link">
                                <input type="hidden" name="menu_slug" value="<?= e($currentMenu['slug']) ?>">
                                <input type="hidden" name="link_id" value="<?= (int)$link['id'] ?>">
                                <input type="text" name="label" value="<?= e($link['label']) ?>" placeholder="Label" required>
                                <input type="text" name="url" value="<?= e($link['url']) ?>" placeholder="URL" required>
                                <select name="image">
                                    <option value="">— No Image —</option>
                                    <?php foreach ($imageFiles as $imgPath): ?>
                                        <option value="<?= e($imgPath) ?>" <?= $link['image'] === $imgPath ? 'selected' : '' ?>><?= e(basename($imgPath)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="text" name="color_hex" value="<?= e($link['color_hex']) ?>" placeholder="#7C1D28">
                                <select name="badge">
                                    <?php foreach ($badgeOptions as $bv => $bl): ?>
                                        <option value="<?= e($bv) ?>" <?= $link['badge'] === $bv ? 'selected' : '' ?>><?= e($bl) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="number" name="sort_order" value="<?= (int)$link['sort_order'] ?>" title="Order">
                                <input type="checkbox" name="is_active" value="1" <?= $link['is_active'] ? 'checked' : '' ?> title="Active">
                                <div style="display:flex;gap:4px;">
                                    <button type="submit" class="adm-btn adm-btn--sm">Save</button>
                                    <button type="submit" name="action" value="delete_link" class="adm-btn adm-btn--danger adm-btn--sm" onclick="return confirm('Remove this link?');">✕</button>
                                </div>
                            </form>
                        <?php endforeach; ?>

                        <!-- Add new link to this section -->
                        <form method="post" class="adm-inline-row" style="margin-top:10px;padding-top:10px;border-top:1px dashed #e5ddd1;">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="action" value="create_link">
                            <input type="hidden" name="menu_slug" value="<?= e($currentMenu['slug']) ?>">
                            <input type="hidden" name="section_slug" value="<?= e($sec['slug']) ?>">
                            <input type="text" name="label" placeholder="+ New link label" required>
                            <input type="text" name="url" placeholder="collection.php?..." value="collection.php" required>
                            <select name="image">
                                <option value="">— No Image —</option>
                                <?php foreach ($imageFiles as $imgPath): ?>
                                    <option value="<?= e($imgPath) ?>"><?= e(basename($imgPath)) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" name="color_hex" placeholder="#hex">
                            <select name="badge">
                                <?php foreach ($badgeOptions as $bv => $bl): ?>
                                    <option value="<?= e($bv) ?>"><?= e($bl) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" name="sort_order" value="20">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <button type="submit" class="adm-btn adm-btn--light adm-btn--sm">+ Add</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </section>

            <p class="adm-note">
                <strong>Tip:</strong> Changes save directly to your configured database (<code><?= e(getenv('MC_DB_DRIVER') === 'mysql' ? 'MySQL' : 'SQLite: database/maharani.sqlite') ?></code>).
                When deploying statically to GitHub Pages, update <code>database/mega-menu-seed.sql</code> and push to <code>main</code> (or run <code>php scripts/build-static.php</code>).
            </p>
        <?php endif; ?>
    </main>
<?php endif; ?>

</body>
</html>

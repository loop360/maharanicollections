<?php
/**
 * Maharani Collections — Complete Product & Image Management Module
 *
 * Features:
 * - Full Product CRUD (Create, Edit, Duplicate, Soft-Delete/Archive, Restore, Permanent Delete for super_admin)
 * - Bulk Operations (Publish, Unpublish, Update Category, Price %, Stock, Archive, Export CSV)
 * - CSV Import & Export
 * - Multi-Image Management (Drag & Drop upload, preview, set primary, reorder, replace, alt text, caption, remove, delete all)
 * - Product Video URLs
 * - Search, category/stock/status filters, sorting, pagination
 * - Audit Logs (admin_activity_logs) & historical order deletion protection
 */

declare(strict_types=1);

session_start();

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/data.php';

$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocal = in_array($remoteAddr, ['127.0.0.1', '::1', 'localhost'], true);
$configuredPass = (string)(getenv('MC_ADMIN_PASSWORD') ?: '');

if ($configuredPass !== '') {
    $isAuthed = !empty($_SESSION['mc_admin_auth']);
} elseif ($isLocal) {
    $isAuthed = true;
} else {
    http_response_code(403);
    exit('Set MC_ADMIN_PASSWORD before accessing admin from a public host.');
}
if (!$isAuthed) {
    header('Location: menus.php');
    exit;
}

if (empty($_SESSION['mc_csrf'])) {
    $_SESSION['mc_csrf'] = bin2hex(random_bytes(24));
}
$csrf = $_SESSION['mc_csrf'];

// Role simulation on localhost (real deployments read role from authenticated admin_users table)
if ($isLocal && isset($_POST['switch_role']) && in_array($_POST['switch_role'], ['super_admin', 'admin'], true)) {
    $_SESSION['mc_admin_role'] = $_POST['switch_role'];
}
$currentRole = (string)($_SESSION['mc_admin_role'] ?? 'super_admin');
$currentActor = $currentRole === 'super_admin' ? 'superadmin@maharani' : 'admin@maharani';

$pdo = mc_ensure_product_tables($PRODUCTS);
$flash = '';
$flashType = 'ok';

// CSV Export (all filtered or selected IDs)
if (isset($_GET['export']) && $_GET['export'] === 'csv' && $pdo) {
    $idsParam = trim((string)($_GET['ids'] ?? ''));
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="maharani-products-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['id', 'sku', 'name', 'category', 'subcategory', 'regular_price', 'sale_price', 'stock_qty', 'stock_status', 'fabric', 'occasion', 'sizes', 'colors', 'tags', 'status']);
    if ($idsParam !== '') {
        $ids = array_values(array_filter(array_map('trim', explode(',', $idsParam))));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM admin_products WHERE id IN ({$placeholders})");
        $stmt->execute($ids);
        $exportRows = $stmt->fetchAll();
    } else {
        $exportRows = $pdo->query('SELECT * FROM admin_products ORDER BY updated_at DESC')->fetchAll();
    }
    foreach ($exportRows as $r) {
        fputcsv($out, [
            $r['id'], $r['sku'], $r['name'], $r['category'], $r['subcategory'],
            $r['regular_price'], $r['sale_price'], $r['stock_qty'], $r['stock_status'],
            $r['fabric'], $r['occasion'],
            implode(', ', json_decode((string)$r['sizes_json'], true) ?: []),
            implode(', ', json_decode((string)$r['colors_json'], true) ?: []),
            implode(', ', json_decode((string)$r['tags_json'], true) ?: []),
            $r['status'],
        ]);
    }
    fclose($out);
    mc_log_activity('export_csv', 'bulk', 'Exported ' . count($exportRows) . ' products to CSV', $currentActor, $currentRole);
    exit;
}

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $pdo) {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        $flash = 'Security token mismatch. Please refresh and try again.';
        $flashType = 'err';
    } else {
        try {
            $action = (string)$_POST['action'];
            switch ($action) {
                case 'save_product':
                    $editId = trim((string)($_POST['product_id'] ?? '')) ?: null;
                    $savedId = mc_save_admin_product($_POST, $editId, $currentActor, $currentRole);
                    // Handle any multi-image uploads attached to the form
                    if (!empty($_FILES['product_images']['name'][0])) {
                        $count = count($_FILES['product_images']['name']);
                        for ($i = 0; $i < $count; $i++) {
                            if ($_FILES['product_images']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                            $file = [
                                'name' => $_FILES['product_images']['name'][$i],
                                'type' => $_FILES['product_images']['type'][$i],
                                'tmp_name' => $_FILES['product_images']['tmp_name'][$i],
                                'error' => $_FILES['product_images']['error'][$i],
                                'size' => $_FILES['product_images']['size'][$i],
                            ];
                            $stored = mc_store_uploaded_image($file);
                            mc_add_product_image($savedId, $stored['url'], $stored['media_id'], (string)$_POST['name'], '', $i === 0 && empty(mc_product_images($savedId)));
                        }
                        mc_log_activity('upload_images', $savedId, "Uploaded {$count} image(s)", $currentActor, $currentRole);
                    }
                    $flash = $editId ? 'Product updated and saved to database.' : 'New product created successfully.';
                    $_GET['edit'] = $savedId;
                    break;

                case 'duplicate_product':
                    $newId = mc_duplicate_product((string)$_POST['product_id'], $currentActor, $currentRole);
                    $flash = "Product duplicated as draft ({$newId}).";
                    break;

                case 'toggle_status':
                    $pid = (string)$_POST['product_id'];
                    $next = ((string)$_POST['status'] === 'published') ? 'draft' : 'published';
                    $pdo->prepare("UPDATE admin_products SET status = :s, updated_at = datetime('now') WHERE id = :id")
                        ->execute([':s' => $next, ':id' => $pid]);
                    mc_log_activity($next === 'published' ? 'publish' : 'unpublish', $pid, "Set status to {$next}", $currentActor, $currentRole);
                    $flash = "Product marked as {$next}.";
                    break;

                case 'archive_product':
                    mc_soft_delete_product((string)$_POST['product_id'], $currentActor, $currentRole);
                    $flash = 'Product archived (soft-deleted). You can restore it from the Archived tab.';
                    break;

                case 'restore_product':
                    mc_restore_product((string)$_POST['product_id'], $currentActor, $currentRole);
                    $flash = 'Product restored as draft.';
                    break;

                case 'permanent_delete':
                    mc_permanent_delete_product((string)$_POST['product_id'], $currentActor, $currentRole);
                    $flash = 'Product permanently deleted.';
                    break;

                case 'upload_images':
                    $pid = (string)$_POST['product_id'];
                    $uploaded = 0;
                    if (!empty($_FILES['images']['name'][0])) {
                        $count = count($_FILES['images']['name']);
                        for ($i = 0; $i < $count; $i++) {
                            if ($_FILES['images']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                            $file = [
                                'name' => $_FILES['images']['name'][$i],
                                'type' => $_FILES['images']['type'][$i],
                                'tmp_name' => $_FILES['images']['tmp_name'][$i],
                                'error' => $_FILES['images']['error'][$i],
                                'size' => $_FILES['images']['size'][$i],
                            ];
                            $stored = mc_store_uploaded_image($file);
                            mc_add_product_image($pid, $stored['url'], $stored['media_id'], trim((string)($_POST['alt_text'] ?? '')), trim((string)($_POST['caption'] ?? '')));
                            $uploaded++;
                        }
                    }
                    mc_log_activity('upload_images', $pid, "Uploaded {$uploaded} image(s)", $currentActor, $currentRole);
                    $flash = "Uploaded {$uploaded} image(s).";
                    break;

                case 'set_primary_image':
                    mc_set_primary_image((string)$_POST['product_id'], (int)$_POST['image_id']);
                    mc_log_activity('set_primary_image', (string)$_POST['product_id'], "Set primary image #{$_POST['image_id']}", $currentActor, $currentRole);
                    $flash = 'Primary product image updated.';
                    break;

                case 'update_image_meta':
                    $pdo->prepare('UPDATE admin_product_images SET alt_text = :alt, caption = :cap WHERE id = :id AND product_id = :pid')
                        ->execute([
                            ':alt' => trim((string)$_POST['alt_text']),
                            ':cap' => trim((string)$_POST['caption']),
                            ':id' => (int)$_POST['image_id'],
                            ':pid' => (string)$_POST['product_id'],
                        ]);
                    $flash = 'Image alt text & caption updated.';
                    break;

                case 'replace_image':
                    $pid = (string)$_POST['product_id'];
                    $imgId = (int)$_POST['image_id'];
                    $oldStmt = $pdo->prepare('SELECT url FROM admin_product_images WHERE id = :id AND product_id = :pid');
                    $oldStmt->execute([':id' => $imgId, ':pid' => $pid]);
                    $oldUrl = (string)$oldStmt->fetchColumn();
                    $stored = mc_store_uploaded_image($_FILES['replacement']);
                    $pdo->prepare('UPDATE admin_product_images SET url = :url, media_id = :mid WHERE id = :id AND product_id = :pid')
                        ->execute([':url' => $stored['url'], ':mid' => $stored['media_id'], ':id' => $imgId, ':pid' => $pid]);
                    if ($oldUrl) mc_cleanup_unreferenced_file($oldUrl);
                    mc_log_activity('replace_image', $pid, "Replaced image #{$imgId}", $currentActor, $currentRole);
                    $flash = 'Image replaced successfully.';
                    break;

                case 'reorder_images':
                    $order = array_filter(array_map('intval', explode(',', (string)$_POST['order_csv'])));
                    mc_reorder_product_images((string)$_POST['product_id'], $order);
                    mc_log_activity('reorder_images', (string)$_POST['product_id'], 'Reordered product gallery images', $currentActor, $currentRole);
                    $flash = 'Image order saved.';
                    break;

                case 'delete_image':
                    mc_delete_product_image((string)$_POST['product_id'], (int)$_POST['image_id']);
                    mc_log_activity('delete_image', (string)$_POST['product_id'], "Removed image #{$_POST['image_id']}", $currentActor, $currentRole);
                    $flash = 'Image removed.';
                    break;

                case 'delete_all_images':
                    $pid = (string)$_POST['product_id'];
                    $allImgs = mc_product_images($pid);
                    foreach ($allImgs as $im) {
                        mc_delete_product_image($pid, (int)$im['id']);
                    }
                    mc_log_activity('delete_all_images', $pid, 'Deleted all images for product', $currentActor, $currentRole);
                    $flash = 'All product images deleted.';
                    break;

                case 'add_video':
                    $pid = (string)$_POST['product_id'];
                    $vurl = trim((string)($_POST['video_url'] ?? ''));
                    if ($vurl !== '') {
                        $pdo->prepare('INSERT INTO admin_product_videos (product_id, url, title) VALUES (:pid, :url, :title)')
                            ->execute([':pid' => $pid, ':url' => $vurl, ':title' => trim((string)($_POST['video_title'] ?? ''))]);
                        mc_log_activity('add_video', $pid, "Added video {$vurl}", $currentActor, $currentRole);
                        $flash = 'Product video added.';
                    }
                    break;

                case 'delete_video':
                    $pdo->prepare('DELETE FROM admin_product_videos WHERE id = :id AND product_id = :pid')
                        ->execute([':id' => (int)$_POST['video_id'], ':pid' => (string)$_POST['product_id']]);
                    $flash = 'Video removed.';
                    break;

                case 'bulk_action':
                    $ids = array_values(array_filter(array_map('trim', (array)($_POST['selected_ids'] ?? []))));
                    $bulkOp = (string)($_POST['bulk_op'] ?? '');
                    if (empty($ids)) {
                        throw new InvalidArgumentException('Select at least one product first.');
                    }
                    $ph = implode(',', array_fill(0, count($ids), '?'));
                    if ($bulkOp === 'publish') {
                        $pdo->prepare("UPDATE admin_products SET status = 'published', deleted_at = NULL, updated_at = datetime('now') WHERE id IN ({$ph})")->execute($ids);
                        $flash = 'Published ' . count($ids) . ' product(s).';
                    } elseif ($bulkOp === 'unpublish') {
                        $pdo->prepare("UPDATE admin_products SET status = 'draft', updated_at = datetime('now') WHERE id IN ({$ph})")->execute($ids);
                        $flash = 'Unpublished ' . count($ids) . ' product(s).';
                    } elseif ($bulkOp === 'archive') {
                        $pdo->prepare("UPDATE admin_products SET status = 'archived', deleted_at = datetime('now'), updated_at = datetime('now') WHERE id IN ({$ph})")->execute($ids);
                        $flash = 'Archived ' . count($ids) . ' product(s).';
                    } elseif ($bulkOp === 'set_category' && !empty($_POST['bulk_value'])) {
                        $catSlug = trim((string)$_POST['bulk_value']);
                        $params = array_merge([$catSlug, ucwords(str_replace('-', ' ', $catSlug))], $ids);
                        $pdo->prepare("UPDATE admin_products SET category = ?, category_label = ?, updated_at = datetime('now') WHERE id IN ({$ph})")->execute($params);
                        $flash = 'Updated category for ' . count($ids) . ' product(s).';
                    } elseif ($bulkOp === 'set_stock' && $_POST['bulk_value'] !== '') {
                        $qty = max(0, (int)$_POST['bulk_value']);
                        $params = array_merge([$qty], $ids);
                        $pdo->prepare("UPDATE admin_products SET stock_qty = ?, updated_at = datetime('now') WHERE id IN ({$ph})")->execute($params);
                        $flash = 'Updated stock quantity for ' . count($ids) . ' product(s).';
                    } elseif ($bulkOp === 'price_pct' && $_POST['bulk_value'] !== '') {
                        $mult = 1 + ((float)$_POST['bulk_value'] / 100);
                        $params = array_merge([$mult], $ids);
                        $pdo->prepare("UPDATE admin_products SET regular_price = ROUND(regular_price * ?, 2), updated_at = datetime('now') WHERE id IN ({$ph})")->execute($params);
                        $flash = 'Adjusted prices for ' . count($ids) . ' product(s).';
                    } elseif ($bulkOp === 'export') {
                        header('Location: products.php?export=csv&ids=' . urlencode(implode(',', $ids)));
                        exit;
                    }
                    mc_log_activity('bulk_' . $bulkOp, implode(',', $ids), $flash, $currentActor, $currentRole);
                    break;

                case 'import_csv':
                    if (empty($_FILES['csv_file']['tmp_name'])) {
                        throw new InvalidArgumentException('Choose a CSV file to import.');
                    }
                    $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
                    $header = fgetcsv($handle);
                    $imported = 0;
                    while (($row = fgetcsv($handle)) !== false) {
                        if (count($row) < 6) continue;
                        $mapped = array_combine(array_slice($header, 0, count($row)), $row);
                        if (empty($mapped['name']) || empty($mapped['sku'])) continue;
                        mc_save_admin_product([
                            'name' => $mapped['name'],
                            'sku' => $mapped['sku'],
                            'category' => $mapped['category'] ?? 'sarees',
                            'subcategory' => $mapped['subcategory'] ?? '',
                            'regular_price' => $mapped['regular_price'] ?? 100,
                            'sale_price' => $mapped['sale_price'] ?? '',
                            'stock_qty' => $mapped['stock_qty'] ?? 5,
                            'stock_status' => $mapped['stock_status'] ?? 'in_stock',
                            'fabric' => $mapped['fabric'] ?? '',
                            'occasion' => $mapped['occasion'] ?? 'Festive',
                            'sizes' => $mapped['sizes'] ?? 'One Size',
                            'colors' => $mapped['colors'] ?? 'Ivory',
                            'tags' => $mapped['tags'] ?? '',
                            'status' => $mapped['status'] ?? 'draft',
                        ], null, $currentActor, $currentRole);
                        $imported++;
                    }
                    fclose($handle);
                    mc_log_activity('import_csv', 'bulk', "Imported {$imported} products from CSV", $currentActor, $currentRole);
                    $flash = "Imported {$imported} product(s) from CSV.";
                    break;
            }
        } catch (Throwable $e) {
            $flash = 'Error: ' . $e->getMessage();
            $flashType = 'err';
        }
    }
}

$filters = [
    'q' => trim((string)($_GET['q'] ?? '')),
    'category' => trim((string)($_GET['category'] ?? '')),
    'stock' => trim((string)($_GET['stock'] ?? '')),
    'status' => trim((string)($_GET['status'] ?? 'active')),
    'sort' => trim((string)($_GET['sort'] ?? 'updated')),
    'page' => max(1, (int)($_GET['page'] ?? 1)),
    'per_page' => 12,
];
$listing = mc_get_admin_products($filters);
$items = $listing['items'];
$total = $listing['total'];
$totalPages = max(1, (int)ceil($total / $filters['per_page']));

$mode = '';
$editing = null;
if (isset($_GET['new'])) {
    $mode = 'form';
} elseif (!empty($_GET['edit'])) {
    $editing = mc_get_admin_product((string)$_GET['edit']);
    $mode = $editing ? 'form' : '';
} elseif (!empty($_GET['images'])) {
    $editing = mc_get_admin_product((string)$_GET['images']);
    $mode = $editing ? 'images' : '';
}

$logs = mc_get_activity_logs(12);
$catOptions = $ALL_FILTER_CATEGORIES ?? $CATEGORIES;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product &amp; Image Manager — <?= e(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .pm-toolbar { display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-bottom:14px; }
        .pm-table-wrap { overflow-x:auto; }
        .pm-table { width:100%; border-collapse:collapse; font-size:0.83rem; }
        .pm-table th, .pm-table td { padding:10px 8px; border-bottom:1px solid var(--adm-border); text-align:left; vertical-align:middle; }
        .pm-table th { font-size:0.72rem; text-transform:uppercase; letter-spacing:0.06em; color:var(--adm-muted); background:#faf6f0; }
        .pm-thumb { width:48px; height:60px; object-fit:cover; border-radius:5px; border:1px solid var(--adm-border); }
        .pm-badge { display:inline-block; padding:2px 8px; border-radius:99px; font-size:0.7rem; font-weight:700; text-transform:uppercase; }
        .pm-badge--published { background:rgba(20,68,52,0.12); color:#144434; }
        .pm-badge--draft { background:rgba(181,145,79,0.2); color:#6f511c; }
        .pm-badge--archived { background:rgba(158,27,44,0.12); color:#9e1b2c; }
        .pm-dropzone { border:2px dashed var(--adm-gold); border-radius:10px; padding:26px; text-align:center; background:#fcfaf6; cursor:pointer; transition:background 0.2s; }
        .pm-dropzone.is-over { background:rgba(181,145,79,0.14); }
        .pm-previews { display:flex; flex-wrap:wrap; gap:10px; margin-top:12px; }
        .pm-previews img { width:72px; height:90px; object-fit:cover; border-radius:6px; border:1px solid var(--adm-border); }
        .pm-gallery { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:14px; margin-top:16px; }
        .pm-img-card { border:1px solid var(--adm-border); border-radius:8px; padding:10px; background:#fff; cursor:grab; }
        .pm-img-card.is-primary { border:2px solid var(--adm-maroon); }
        .pm-img-card img { width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:5px; }
        .pm-bulk { display:flex; flex-wrap:wrap; gap:8px; align-items:center; padding:10px 12px; background:#fcfaf6; border:1px solid var(--adm-border); border-radius:8px; margin-bottom:14px; }
    </style>
</head>
<body>

<header class="adm-topbar">
    <div class="adm-topbar__brand">
        <img src="../assets/images/logo-maharani.png" alt="<?= e(SITE_NAME) ?>">
        <strong>Product &amp; Image Manager</strong>
    </div>
    <div class="adm-topbar__actions">
        <a href="dashboard.php" class="adm-btn adm-btn--outline">Dashboard</a>
        <a href="menus.php" class="adm-btn adm-btn--outline">Mega Menus</a>
        <a href="marketing.php" class="adm-btn adm-btn--outline">Marketing</a>
        <a href="../collection.php" class="adm-btn adm-btn--outline">Storefront ↗</a>
    </div>
</header>

<main class="adm-wrap">
    <div class="adm-header">
        <div>
            <h1>Products &amp; Media Library</h1>
            <p>Active Role: <strong><?= e($currentRole) ?></strong> · Stored in <?= e(getenv('MC_DB_DRIVER') === 'mysql' ? 'MySQL' : 'SQLite (MySQL-ready PDO)') ?>.</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <?php if ($isLocal): ?>
                <form method="post" style="display:inline-flex;gap:6px;align-items:center;">
                    <select name="switch_role" onchange="this.form.submit()" style="width:auto;padding:6px 10px;">
                        <option value="super_admin" <?= $currentRole === 'super_admin' ? 'selected' : '' ?>>Role: Super Admin</option>
                        <option value="admin" <?= $currentRole === 'admin' ? 'selected' : '' ?>>Role: Admin</option>
                    </select>
                </form>
            <?php endif; ?>
            <a href="products.php?export=csv" class="adm-btn adm-btn--light">Export CSV</a>
            <a href="products.php?new=1" class="adm-btn">+ Add New Product</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="adm-alert adm-alert--<?= e($flashType) ?>"><?= e($flash) ?></div>
    <?php endif; ?>

    <?php if ($mode === 'images' && $editing): ?>
        <!-- Dedicated Multi-Image & Video Manager -->
        <section class="adm-card">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                <h2 style="margin:0;border:none;padding:0;">Images &amp; Videos — <?= e($editing['name']) ?></h2>
                <div style="display:flex;gap:8px;">
                    <a href="products.php?edit=<?= urlencode($editing['id']) ?>" class="adm-btn adm-btn--light adm-btn--sm">Edit Product Info</a>
                    <a href="products.php" class="adm-btn adm-btn--light adm-btn--sm">← Back to List</a>
                </div>
            </div>

            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="upload_images">
                <input type="hidden" name="product_id" value="<?= e($editing['id']) ?>">
                <div class="pm-dropzone" id="pmDropzone">
                    <strong>Drag &amp; drop images here</strong> or click to browse<br>
                    <span class="adm-note">Supports JPEG, PNG, WebP, AVIF · Max 5 MB per file</span>
                    <input type="file" name="images[]" id="pmFileInput" accept="image/jpeg,image/png,image/webp,image/avif" multiple style="display:none;">
                </div>
                <div class="pm-previews" id="pmPreviews"></div>
                <div class="adm-form-grid" style="margin-top:12px;">
                    <label class="adm-field">Default Alt Text
                        <input type="text" name="alt_text" value="<?= e($editing['name']) ?>">
                    </label>
                    <label class="adm-field">Caption (optional)
                        <input type="text" name="caption" placeholder="e.g. Close-up zari border">
                    </label>
                </div>
                <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;">
                    <button type="submit" class="adm-btn">Upload Selected Images</button>
                </div>
            </form>

            <?php if (!empty($editing['images'])): ?>
                <form method="post" id="pmOrderForm" style="margin-top:14px;">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="reorder_images">
                    <input type="hidden" name="product_id" value="<?= e($editing['id']) ?>">
                    <input type="hidden" name="order_csv" id="pmOrderCsv" value="">
                    <button type="submit" class="adm-btn adm-btn--light adm-btn--sm">Save Dragged Order</button>
                    <span class="adm-note" style="margin-left:8px;">Drag cards below to reorder gallery images, then click Save Dragged Order.</span>
                </form>

                <div class="pm-gallery" id="pmGallery">
                    <?php foreach ($editing['images'] as $im): ?>
                        <div class="pm-img-card <?= $im['is_primary'] ? 'is-primary' : '' ?>" draggable="true" data-img-id="<?= (int)$im['id'] ?>">
                            <img src="../<?= e($im['url']) ?>" alt="<?= e($im['alt_text']) ?>">
                            <div style="margin:6px 0;font-size:0.74rem;font-weight:700;color:<?= $im['is_primary'] ? '#5a1322' : '#665d58' ?>;">
                                <?= $im['is_primary'] ? '★ Primary Image' : 'Gallery Image #' . ((int)$im['sort_order'] + 1) ?>
                            </div>
                            <form method="post" style="display:grid;gap:5px;">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="product_id" value="<?= e($editing['id']) ?>">
                                <input type="hidden" name="image_id" value="<?= (int)$im['id'] ?>">
                                <input type="text" name="alt_text" value="<?= e($im['alt_text']) ?>" placeholder="Alt text">
                                <input type="text" name="caption" value="<?= e($im['caption']) ?>" placeholder="Caption">
                                <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                    <button type="submit" name="action" value="update_image_meta" class="adm-btn adm-btn--light adm-btn--sm">Save Meta</button>
                                    <?php if (!$im['is_primary']): ?>
                                        <button type="submit" name="action" value="set_primary_image" class="adm-btn adm-btn--sm">Set Main</button>
                                    <?php endif; ?>
                                    <button type="submit" name="action" value="delete_image" class="adm-btn adm-btn--danger adm-btn--sm" onclick="return confirm('Remove this image?');">✕</button>
                                </div>
                            </form>
                            <form method="post" enctype="multipart/form-data" style="margin-top:6px;display:flex;gap:4px;align-items:center;">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="action" value="replace_image">
                                <input type="hidden" name="product_id" value="<?= e($editing['id']) ?>">
                                <input type="hidden" name="image_id" value="<?= (int)$im['id'] ?>">
                                <input type="file" name="replacement" accept="image/jpeg,image/png,image/webp,image/avif" required style="font-size:0.7rem;">
                                <button type="submit" class="adm-btn adm-btn--light adm-btn--sm">Replace</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>

                <form method="post" style="margin-top:16px;" onsubmit="return confirm('Delete ALL images for this product?');">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="delete_all_images">
                    <input type="hidden" name="product_id" value="<?= e($editing['id']) ?>">
                    <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">Delete All Images</button>
                </form>
            <?php endif; ?>

            <hr style="border:none;border-top:1px solid var(--adm-border);margin:20px 0;">
            <h3 style="margin:0 0 10px;font-family:'Cormorant Garamond',serif;color:var(--adm-maroon);">Product Videos</h3>
            <form method="post" class="adm-form-grid" style="margin-bottom:12px;">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="add_video">
                <input type="hidden" name="product_id" value="<?= e($editing['id']) ?>">
                <input type="url" name="video_url" placeholder="https://youtube.com/... or MP4 URL" required>
                <input type="text" name="video_title" placeholder="Video title (e.g. Drape walkthrough)">
                <div><button type="submit" class="adm-btn adm-btn--sm">+ Add Video</button></div>
            </form>
            <?php foreach ($editing['videos'] as $vid): ?>
                <div class="adm-fp-row">
                    <div><strong><?= e($vid['title'] ?: 'Product Video') ?></strong> — <a href="<?= e($vid['url']) ?>" target="_blank" rel="noopener"><?= e($vid['url']) ?></a></div>
                    <form method="post">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="delete_video">
                        <input type="hidden" name="product_id" value="<?= e($editing['id']) ?>">
                        <input type="hidden" name="video_id" value="<?= (int)$vid['id'] ?>">
                        <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">Remove</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </section>

    <?php elseif ($mode === 'form'): ?>
        <?php
        $f = $editing ?: [
            'id' => '', 'name' => '', 'sku' => 'MC-NEW-' . rand(1000, 9999), 'barcode' => '',
            'category' => 'sarees', 'subcategory' => '', 'brand' => 'Maharani Collections',
            'short_description' => '', 'description' => '', 'regular_price' => 199,
            'sale_price' => '', 'cost_price' => '', 'currency' => 'USD', 'tax_class' => 'standard',
            'tax_rate' => 0, 'stock_qty' => 10, 'stock_status' => 'in_stock',
            'sizes_json' => '["XS (32)","S (34)","M (36)","L (38)","XL (40)"]',
            'colors_json' => '["Crimson Red"]', 'color_hex' => '#7C1D28', 'fabric' => '',
            'material' => '', 'occasion' => 'Festive', 'collection_slug' => '',
            'tags_json' => '["Ready to Ship"]', 'weight_grams' => '', 'dimensions' => '',
            'seo_title' => '', 'seo_description' => '', 'slug' => '', 'badge' => 'New Arrival',
            'is_featured' => 0, 'is_bestseller' => 0, 'is_new' => 1, 'is_on_sale' => 0,
            'dispatch_text' => 'Ships in 48 hours from USA', 'status' => 'published',
        ];
        ?>
        <section class="adm-card">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                <h2 style="margin:0;border:none;padding:0;"><?= $editing ? 'Edit Product' : 'Create New Product' ?></h2>
                <div style="display:flex;gap:8px;">
                    <?php if ($editing): ?>
                        <a href="products.php?images=<?= urlencode($editing['id']) ?>" class="adm-btn adm-btn--sm">Manage Images (<?= count($editing['images']) ?>)</a>
                    <?php endif; ?>
                    <a href="products.php" class="adm-btn adm-btn--light adm-btn--sm">← Back to List</a>
                </div>
            </div>

            <form method="post" enctype="multipart/form-data" class="adm-form-grid">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="save_product">
                <input type="hidden" name="product_id" value="<?= e($f['id']) ?>">

                <label class="adm-field">Product Name *<input type="text" name="name" value="<?= e($f['name']) ?>" required></label>
                <label class="adm-field">SKU *<input type="text" name="sku" value="<?= e($f['sku']) ?>" required></label>
                <label class="adm-field">Barcode<input type="text" name="barcode" value="<?= e($f['barcode']) ?>"></label>
                <label class="adm-field">URL Slug<input type="text" name="slug" value="<?= e($f['slug']) ?>" placeholder="auto-generated-from-name"></label>

                <label class="adm-field">Category
                    <select name="category">
                        <?php foreach ($catOptions as $c): ?>
                            <option value="<?= e($c['slug']) ?>" <?= $f['category'] === $c['slug'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="adm-field">Subcategory<input type="text" name="subcategory" value="<?= e($f['subcategory']) ?>" placeholder="e.g. anarkali-suits, kundan-jewellery"></label>
                <label class="adm-field">Brand / Designer<input type="text" name="brand" value="<?= e($f['brand']) ?>"></label>
                <label class="adm-field">Collection<input type="text" name="collection_slug" value="<?= e($f['collection_slug']) ?>" placeholder="bridal, aara, navaratri"></label>

                <label class="adm-field">Regular Price *<input type="number" step="0.01" name="regular_price" value="<?= e((string)$f['regular_price']) ?>" required></label>
                <label class="adm-field">Sale Price<input type="number" step="0.01" name="sale_price" value="<?= e((string)($f['sale_price'] ?? '')) ?>"></label>
                <label class="adm-field">Cost Price<input type="number" step="0.01" name="cost_price" value="<?= e((string)($f['cost_price'] ?? '')) ?>"></label>
                <label class="adm-field">Currency
                    <select name="currency"><option value="USD" <?= $f['currency'] === 'USD' ? 'selected' : '' ?>>USD</option><option value="INR" <?= $f['currency'] === 'INR' ? 'selected' : '' ?>>INR</option></select>
                </label>

                <label class="adm-field">Stock Quantity<input type="number" name="stock_qty" value="<?= (int)$f['stock_qty'] ?>"></label>
                <label class="adm-field">Stock Status
                    <select name="stock_status">
                        <option value="in_stock" <?= $f['stock_status'] === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                        <option value="low_stock" <?= $f['stock_status'] === 'low_stock' ? 'selected' : '' ?>>Low Stock</option>
                        <option value="out_of_stock" <?= $f['stock_status'] === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                        <option value="made_to_order" <?= $f['stock_status'] === 'made_to_order' ? 'selected' : '' ?>>Made to Order</option>
                    </select>
                </label>
                <label class="adm-field">Sizes (comma-separated)<input type="text" name="sizes" value="<?= e(implode(', ', json_decode((string)$f['sizes_json'], true) ?: [])) ?>"></label>
                <label class="adm-field">Colours (comma-separated)<input type="text" name="colors" value="<?= e(implode(', ', json_decode((string)$f['colors_json'], true) ?: [])) ?>"></label>

                <label class="adm-field">Colour Swatch Hex<input type="color" name="color_hex" value="<?= e($f['color_hex'] ?: '#7C1D28') ?>"></label>
                <label class="adm-field">Fabric<input type="text" name="fabric" value="<?= e($f['fabric']) ?>" placeholder="Banarasi Silk, Velvet"></label>
                <label class="adm-field">Material<input type="text" name="material" value="<?= e($f['material']) ?>" placeholder="Brass, Pearl, Mulberry Silk"></label>
                <label class="adm-field">Occasion<input type="text" name="occasion" value="<?= e($f['occasion']) ?>" placeholder="Bridal, Festive, Sangeet"></label>

                <label class="adm-field">Tags (comma-separated)<input type="text" name="tags" value="<?= e(implode(', ', json_decode((string)$f['tags_json'], true) ?: [])) ?>" placeholder="Ready to Ship, Handloom"></label>
                <label class="adm-field">Badge Label<input type="text" name="badge" value="<?= e($f['badge']) ?>" placeholder="New Arrival, Bestseller, Limited Edition"></label>
                <label class="adm-field">Weight (grams)<input type="number" step="0.1" name="weight_grams" value="<?= e((string)($f['weight_grams'] ?? '')) ?>"></label>
                <label class="adm-field">Dimensions<input type="text" name="dimensions" value="<?= e($f['dimensions']) ?>" placeholder="5.5m x 45in or 8x4x9 in"></label>

                <label class="adm-field">Dispatch / Delivery Estimate<input type="text" name="dispatch_text" value="<?= e($f['dispatch_text']) ?>"></label>
                <label class="adm-field">Status
                    <select name="status">
                        <option value="published" <?= $f['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= $f['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="archived" <?= $f['status'] === 'archived' ? 'selected' : '' ?>>Archived</option>
                    </select>
                </label>

                <label class="adm-field full">Short Description<input type="text" name="short_description" value="<?= e($f['short_description']) ?>"></label>
                <label class="adm-field full">Full Description<input type="text" name="description" value="<?= e($f['description']) ?>"></label>
                <label class="adm-field">SEO Title<input type="text" name="seo_title" value="<?= e($f['seo_title']) ?>"></label>
                <label class="adm-field">SEO Description<input type="text" name="seo_description" value="<?= e($f['seo_description']) ?>"></label>

                <div class="full" style="display:flex;gap:16px;flex-wrap:wrap;">
                    <label class="adm-check"><input type="checkbox" name="is_featured" value="1" <?= !empty($f['is_featured']) ? 'checked' : '' ?>> Featured</label>
                    <label class="adm-check"><input type="checkbox" name="is_bestseller" value="1" <?= !empty($f['is_bestseller']) ? 'checked' : '' ?>> Bestseller</label>
                    <label class="adm-check"><input type="checkbox" name="is_new" value="1" <?= !empty($f['is_new']) ? 'checked' : '' ?>> New Arrival</label>
                    <label class="adm-check"><input type="checkbox" name="is_on_sale" value="1" <?= !empty($f['is_on_sale']) ? 'checked' : '' ?>> On Sale</label>
                </div>

                <?php if (!$editing): ?>
                    <label class="adm-field full">Upload Initial Product Images (JPEG, PNG, WebP, AVIF)
                        <input type="file" name="product_images[]" accept="image/jpeg,image/png,image/webp,image/avif" multiple>
                    </label>
                <?php endif; ?>

                <div class="full"><button type="submit" class="adm-btn">Save Product</button></div>
            </form>
        </section>

    <?php else: ?>
        <!-- Product Listing Dashboard -->
        <section class="adm-card">
            <form method="get" class="pm-toolbar">
                <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Search name, SKU, fabric..." style="max-width:240px;">
                <select name="category" style="max-width:170px;">
                    <option value="">All Categories</option>
                    <?php foreach ($catOptions as $c): ?>
                        <option value="<?= e($c['slug']) ?>" <?= $filters['category'] === $c['slug'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="stock" style="max-width:140px;">
                    <option value="">Any Stock</option>
                    <option value="in_stock" <?= $filters['stock'] === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                    <option value="low" <?= $filters['stock'] === 'low' ? 'selected' : '' ?>>Low (&le;5)</option>
                    <option value="out" <?= $filters['stock'] === 'out' ? 'selected' : '' ?>>Out of Stock</option>
                </select>
                <select name="status" style="max-width:140px;">
                    <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="published" <?= $filters['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $filters['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="archived" <?= $filters['status'] === 'archived' ? 'selected' : '' ?>>Archived</option>
                    <option value="all" <?= $filters['status'] === 'all' ? 'selected' : '' ?>>All</option>
                </select>
                <select name="sort" style="max-width:160px;">
                    <option value="updated" <?= $filters['sort'] === 'updated' ? 'selected' : '' ?>>Recently Updated</option>
                    <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest</option>
                    <option value="name_asc" <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>Name A–Z</option>
                    <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Price Low–High</option>
                    <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Price High–Low</option>
                    <option value="stock_asc" <?= $filters['sort'] === 'stock_asc' ? 'selected' : '' ?>>Stock Low–High</option>
                </select>
                <button type="submit" class="adm-btn adm-btn--sm">Filter</button>
                <a href="products.php" class="adm-btn adm-btn--light adm-btn--sm">Reset</a>
            </form>

            <form method="post" id="pmBulkForm">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="bulk_action">
                <div class="pm-bulk">
                    <strong style="font-size:0.78rem;">Bulk Action:</strong>
                    <select name="bulk_op" style="max-width:160px;">
                        <option value="publish">Publish Selected</option>
                        <option value="unpublish">Unpublish Selected</option>
                        <option value="archive">Archive Selected</option>
                        <option value="set_category">Set Category Slug</option>
                        <option value="set_stock">Set Stock Qty</option>
                        <option value="price_pct">Adjust Price (%)</option>
                        <option value="export">Export Selected CSV</option>
                    </select>
                    <input type="text" name="bulk_value" placeholder="Value (if needed)" style="max-width:160px;">
                    <button type="submit" class="adm-btn adm-btn--sm">Apply</button>
                    <span class="adm-note" style="margin:0 0 0 auto;"><?= $total ?> product(s)</span>
                </div>

                <div class="pm-table-wrap">
                    <table class="pm-table">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="pmSelectAll"></th>
                                <th>Image</th>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Discount</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $it): ?>
                                <?php
                                $reg = (float)$it['regular_price'];
                                $sale = $it['sale_price'] !== null ? (float)$it['sale_price'] : null;
                                $sell = ($sale !== null && $sale < $reg) ? $sale : $reg;
                                $disc = ($sale !== null && $reg > 0 && $sale < $reg) ? (int)round((($reg - $sale) / $reg) * 100) : 0;
                                $stBadge = $it['deleted_at'] ? 'archived' : $it['status'];
                                ?>
                                <tr>
                                    <td><input type="checkbox" name="selected_ids[]" value="<?= e($it['id']) ?>" class="pm-row-chk"></td>
                                    <td><img src="../<?= e($it['primary_image'] ?: 'assets/images/prod-saree-kanjivaram.jpg') ?>" class="pm-thumb" alt=""></td>
                                    <td><strong><?= e($it['name']) ?></strong><div class="adm-note" style="margin:0;"><?= (int)$it['image_count'] ?> image(s)</div></td>
                                    <td><code><?= e($it['sku']) ?></code></td>
                                    <td><?= e($it['category_label']) ?></td>
                                    <td>$<?= number_format($sell, 0) ?><?php if ($sale !== null && $sale < $reg): ?> <del style="color:#888;font-size:0.75rem;">$<?= number_format($reg, 0) ?></del><?php endif; ?></td>
                                    <td><?= $disc > 0 ? $disc . '% OFF' : '—' ?></td>
                                    <td><?= (int)$it['stock_qty'] ?></td>
                                    <td><span class="pm-badge pm-badge--<?= e($stBadge) ?>"><?= e($stBadge) ?></span></td>
                                    <td style="font-size:0.74rem;color:#665d58;"><?= e(substr((string)$it['updated_at'], 0, 10)) ?></td>
                                    <td>
                                        <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                            <a href="products.php?edit=<?= urlencode($it['id']) ?>" class="adm-btn adm-btn--light adm-btn--sm">Edit</a>
                                            <a href="products.php?images=<?= urlencode($it['id']) ?>" class="adm-btn adm-btn--light adm-btn--sm">Images</a>
                                            <?php if ($it['deleted_at']): ?>
                                                <button type="submit" formaction="products.php" name="action" value="restore_product" class="adm-btn adm-btn--sm" onclick="this.form.product_id.value='<?= e($it['id']) ?>';">Restore</button>
                                                <?php if ($currentRole === 'super_admin'): ?>
                                                    <button type="submit" formaction="products.php" name="action" value="permanent_delete" class="adm-btn adm-btn--danger adm-btn--sm" onclick="if(!confirm('Permanently delete this product?'))return false;this.form.product_id.value='<?= e($it['id']) ?>';">Delete Forever</button>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <button type="submit" formaction="products.php" name="action" value="toggle_status" class="adm-btn adm-btn--light adm-btn--sm" onclick="this.form.product_id.value='<?= e($it['id']) ?>';this.form.status.value='<?= e($it['status']) ?>';"><?= $it['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button>
                                                <button type="submit" formaction="products.php" name="action" value="duplicate_product" class="adm-btn adm-btn--light adm-btn--sm" onclick="this.form.product_id.value='<?= e($it['id']) ?>';">Dup</button>
                                                <button type="submit" formaction="products.php" name="action" value="archive_product" class="adm-btn adm-btn--danger adm-btn--sm" onclick="if(!confirm('Archive this product?'))return false;this.form.product_id.value='<?= e($it['id']) ?>';">Archive</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <input type="hidden" name="product_id" value="">
                <input type="hidden" name="status" value="">
            </form>

            <?php if ($totalPages > 1): ?>
                <div style="display:flex;gap:6px;justify-content:center;margin-top:16px;">
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <a href="?<?= http_build_query(array_merge($filters, ['page' => $p])) ?>" class="adm-tab <?= $p === $filters['page'] ? 'is-active' : '' ?>"><?= $p ?></a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- CSV Import & Audit Log -->
        <div class="adm-grid">
            <section class="adm-card">
                <h2>Import Products from CSV</h2>
                <form method="post" enctype="multipart/form-data" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="import_csv">
                    <input type="file" name="csv_file" accept=".csv,text/csv" required>
                    <button type="submit" class="adm-btn adm-btn--sm">Import CSV</button>
                </form>
                <p class="adm-note">Columns: <code>name,sku,category,subcategory,regular_price,sale_price,stock_qty,stock_status,fabric,occasion,sizes,colors,tags,status</code></p>
            </section>

            <section class="adm-card">
                <h2>Recent Audit Log</h2>
                <?php if (empty($logs)): ?>
                    <p class="adm-note">No activity recorded yet.</p>
                <?php else: ?>
                    <?php foreach ($logs as $lg): ?>
                        <div class="adm-fp-row" style="padding:6px 10px;">
                            <div style="font-size:0.78rem;"><strong><?= e($lg['action']) ?></strong> — <?= e($lg['summary']) ?></div>
                            <span class="adm-note" style="margin:0;font-size:0.7rem;"><?= e($lg['role']) ?> · <?= e(substr((string)$lg['created_at'], 5, 11)) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </div>
    <?php endif; ?>
</main>

<script>
// Bulk Select All
const selAll = document.getElementById('pmSelectAll');
if (selAll) {
    selAll.addEventListener('change', () => {
        document.querySelectorAll('.pm-row-chk').forEach(c => { c.checked = selAll.checked; });
    });
}

// Drag & Drop Multi-Image Upload Preview
const dz = document.getElementById('pmDropzone');
const fi = document.getElementById('pmFileInput');
const prev = document.getElementById('pmPreviews');
function renderPreviews(files) {
    if (!prev) return;
    prev.innerHTML = '';
    Array.from(files).forEach(f => {
        if (!f.type.startsWith('image/')) return;
        const img = document.createElement('img');
        img.src = URL.createObjectURL(f);
        img.title = f.name;
        prev.appendChild(img);
    });
}
if (dz && fi) {
    dz.addEventListener('click', () => fi.click());
    fi.addEventListener('change', () => renderPreviews(fi.files));
    dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('is-over'); });
    dz.addEventListener('dragleave', () => dz.classList.remove('is-over'));
    dz.addEventListener('drop', e => {
        e.preventDefault();
        dz.classList.remove('is-over');
        fi.files = e.dataTransfer.files;
        renderPreviews(fi.files);
    });
}

// Drag & Drop Gallery Reordering
const gallery = document.getElementById('pmGallery');
const orderCsv = document.getElementById('pmOrderCsv');
let dragged = null;
if (gallery) {
    gallery.addEventListener('dragstart', e => {
        dragged = e.target.closest('.pm-img-card');
    });
    gallery.addEventListener('dragover', e => e.preventDefault());
    gallery.addEventListener('drop', e => {
        e.preventDefault();
        const target = e.target.closest('.pm-img-card');
        if (dragged && target && dragged !== target) {
            const kids = Array.from(gallery.children);
            const di = kids.indexOf(dragged);
            const ti = kids.indexOf(target);
            if (di < ti) target.after(dragged);
            else target.before(dragged);
            if (orderCsv) {
                orderCsv.value = Array.from(gallery.querySelectorAll('.pm-img-card')).map(el => el.dataset.imgId).join(',');
            }
        }
    });
}
</script>
</body>
</html>

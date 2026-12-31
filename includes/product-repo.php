<?php
/**
 * Maharani Collections — Product, Image, Video, Bulk Operations & Audit Log Repository
 *
 * Uses PDO (SQLite default, MySQL-ready via MC_DB_DRIVER=mysql in includes/db.php).
 * Enforces file validation, reference-counted physical file deletion, transactions,
 * soft deletion, historical order protection, and audit logging.
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function mc_products_upload_dir(): string
{
    return dirname(__DIR__) . '/uploads/products';
}

function mc_ensure_product_tables(array $seedCatalog = []): ?PDO
{
    $pdo = mc_get_db();
    if (!$pdo) {
        return null;
    }

    static $initialized = false;
    if (!$initialized) {
        $initialized = true;
        try {
            $hasTable = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='admin_products'")->fetchColumn();
            if (!$hasTable) {
                $sql = @file_get_contents(dirname(__DIR__) . '/database/products-schema.sql');
                if ($sql !== false && trim($sql) !== '') {
                    $pdo->exec($sql);
                }
            }
            // Seed existing catalog items once if table is empty
            $count = (int)$pdo->query('SELECT COUNT(*) FROM admin_products')->fetchColumn();
            if ($count === 0 && !empty($seedCatalog)) {
                mc_seed_admin_products($pdo, $seedCatalog);
            }
        } catch (Throwable $e) {
            error_log('Product tables init error: ' . $e->getMessage());
            return null;
        }
    }

    return $pdo;
}

function mc_seed_admin_products(PDO $pdo, array $catalog): void
{
    $pdo->beginTransaction();
    try {
        $insProd = $pdo->prepare(
            "INSERT OR IGNORE INTO admin_products (
                id, sku, barcode, name, slug, category, subcategory, category_label, brand,
                short_description, description, regular_price, sale_price, cost_price, currency,
                stock_qty, stock_status, sizes_json, colors_json, color_hex, fabric, material,
                occasion, collection_slug, tags_json, seo_title, seo_description, badge,
                is_featured, is_bestseller, is_new, is_on_sale, rating, reviews_count,
                dispatch_text, status
            ) VALUES (
                :id, :sku, :barcode, :name, :slug, :category, :subcategory, :category_label, :brand,
                :short_description, :description, :regular_price, :sale_price, :cost_price, 'USD',
                :stock_qty, :stock_status, :sizes_json, :colors_json, :color_hex, :fabric, :material,
                :occasion, :collection_slug, :tags_json, :seo_title, :seo_description, :badge,
                :is_featured, :is_bestseller, :is_new, :is_on_sale, :rating, :reviews_count,
                :dispatch_text, 'published'
            )"
        );
        $insImg = $pdo->prepare(
            "INSERT INTO admin_product_images (product_id, url, alt_text, caption, is_primary, sort_order)
             VALUES (:pid, :url, :alt, '', :primary, :order)"
        );

        foreach ($catalog as $p) {
            $price = (float)($p['price_usd'] ?? 0);
            $compare = !empty($p['compare_usd']) ? (float)$p['compare_usd'] : null;
            $hasSale = ($compare !== null && $compare > $price);
            $regular = $hasSale ? $compare : $price;
            $sale = $hasSale ? $price : null;
            $tags = $p['tags'] ?? [];
            $isReady = in_array('Ready to Ship', $tags, true);
            $badge = (string)($p['badge'] ?? '');
            $subcats = $p['subcategories'] ?? [];

            $insProd->execute([
                ':id' => $p['id'],
                ':sku' => $p['sku'],
                ':barcode' => '',
                ':name' => $p['name'],
                ':slug' => mc_slugify($p['name']),
                ':category' => $p['category'],
                ':subcategory' => $subcats[0] ?? '',
                ':category_label' => $p['category_label'] ?? ucfirst($p['category']),
                ':brand' => 'Maharani Collections',
                ':short_description' => mb_substr((string)($p['description'] ?? ''), 0, 140),
                ':description' => (string)($p['description'] ?? ''),
                ':regular_price' => $regular,
                ':sale_price' => $sale,
                ':cost_price' => round($price * 0.48, 2),
                ':stock_qty' => $isReady ? 14 : 6,
                ':stock_status' => $isReady ? 'in_stock' : 'made_to_order',
                ':sizes_json' => json_encode($p['sizes'] ?? ['One Size'], JSON_UNESCAPED_UNICODE),
                ':colors_json' => json_encode([$p['color'] ?? 'Ivory'], JSON_UNESCAPED_UNICODE),
                ':color_hex' => (string)($p['color_hex'] ?? '#7C1D28'),
                ':fabric' => (string)($p['fabric'] ?? ''),
                ':material' => (string)($p['fabric'] ?? ''),
                ':occasion' => (string)($p['occasion'] ?? 'Festive'),
                ':collection_slug' => (string)($p['collection'] ?? ''),
                ':tags_json' => json_encode($tags, JSON_UNESCAPED_UNICODE),
                ':seo_title' => $p['name'] . ' — Maharani Collections',
                ':seo_description' => mb_substr((string)($p['description'] ?? ''), 0, 160),
                ':badge' => $badge,
                ':is_featured' => stripos($badge, 'signature') !== false || stripos($badge, 'limited') !== false ? 1 : 0,
                ':is_bestseller' => stripos($badge, 'bestseller') !== false ? 1 : 0,
                ':is_new' => stripos($badge, 'new') !== false ? 1 : 0,
                ':is_on_sale' => $hasSale ? 1 : 0,
                ':rating' => (float)($p['rating'] ?? 4.8),
                ':reviews_count' => (int)($p['reviews'] ?? 0),
                ':dispatch_text' => (string)($p['dispatch'] ?? 'Ships in 3–5 business days'),
            ]);

            $gallery = !empty($p['gallery']) ? $p['gallery'] : [$p['image']];
            foreach ($gallery as $idx => $imgUrl) {
                $insImg->execute([
                    ':pid' => $p['id'],
                    ':url' => $imgUrl,
                    ':alt' => $p['name'] . ($idx > 0 ? ' view ' . ($idx + 1) : ''),
                    ':primary' => $idx === 0 ? 1 : 0,
                    ':order' => $idx,
                ]);
            }
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        error_log('Product seed failed: ' . $e->getMessage());
    }
}

function mc_log_activity(string $action, string $entityId, string $summary, string $actor = 'admin', string $role = 'super_admin'): void
{
    $pdo = mc_get_db();
    if (!$pdo) {
        return;
    }
    try {
        $stmt = $pdo->prepare(
            "INSERT INTO admin_activity_logs (actor, role, action, entity_type, entity_id, summary)
             VALUES (:actor, :role, :action, 'product', :eid, :summary)"
        );
        $stmt->execute([
            ':actor' => $actor,
            ':role' => $role,
            ':action' => $action,
            ':eid' => $entityId,
            ':summary' => $summary,
        ]);
    } catch (Throwable $e) {
        error_log('Audit log write error: ' . $e->getMessage());
    }
}

function mc_get_activity_logs(int $limit = 20): array
{
    $pdo = mc_get_db();
    if (!$pdo) {
        return [];
    }
    try {
        $stmt = $pdo->prepare('SELECT * FROM admin_activity_logs ORDER BY id DESC LIMIT :lim');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function mc_product_images(string $productId): array
{
    $pdo = mc_get_db();
    if (!$pdo) {
        return [];
    }
    $stmt = $pdo->prepare('SELECT * FROM admin_product_images WHERE product_id = :pid ORDER BY is_primary DESC, sort_order ASC, id ASC');
    $stmt->execute([':pid' => $productId]);
    return $stmt->fetchAll();
}

function mc_product_videos(string $productId): array
{
    $pdo = mc_get_db();
    if (!$pdo) {
        return [];
    }
    $stmt = $pdo->prepare('SELECT * FROM admin_product_videos WHERE product_id = :pid ORDER BY sort_order ASC, id ASC');
    $stmt->execute([':pid' => $productId]);
    return $stmt->fetchAll();
}

function mc_get_admin_products(array $filters = []): array
{
    $pdo = mc_ensure_product_tables();
    if (!$pdo) {
        return ['items' => [], 'total' => 0];
    }

    $where = [];
    $params = [];

    $status = (string)($filters['status'] ?? 'active');
    if ($status === 'archived') {
        $where[] = "p.deleted_at IS NOT NULL";
    } elseif ($status === 'all') {
        // show everything
    } elseif (in_array($status, ['published', 'draft'], true)) {
        $where[] = "p.deleted_at IS NULL AND p.status = :status";
        $params[':status'] = $status;
    } else {
        $where[] = "p.deleted_at IS NULL";
    }

    if (!empty($filters['category'])) {
        $where[] = "p.category = :cat";
        $params[':cat'] = (string)$filters['category'];
    }
    if (!empty($filters['stock'])) {
        $stk = (string)$filters['stock'];
        if ($stk === 'low') {
            $where[] = "p.stock_qty > 0 AND p.stock_qty <= 5";
        } elseif ($stk === 'out') {
            $where[] = "(p.stock_qty <= 0 OR p.stock_status = 'out_of_stock')";
        } elseif ($stk === 'in_stock') {
            $where[] = "p.stock_qty > 0 AND p.stock_status != 'out_of_stock'";
        }
    }
    if (!empty($filters['q'])) {
        $where[] = "(p.name LIKE :q OR p.sku LIKE :q OR p.brand LIKE :q OR p.fabric LIKE :q)";
        $params[':q'] = '%' . trim((string)$filters['q']) . '%';
    }

    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $sortMap = [
        'newest' => 'p.created_at DESC, p.rowid DESC',
        'updated' => 'p.updated_at DESC',
        'name_asc' => 'p.name ASC',
        'price_asc' => 'COALESCE(p.sale_price, p.regular_price) ASC',
        'price_desc' => 'COALESCE(p.sale_price, p.regular_price) DESC',
        'stock_asc' => 'p.stock_qty ASC',
    ];
    $orderSql = $sortMap[(string)($filters['sort'] ?? 'updated')] ?? $sortMap['updated'];

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM admin_products p {$whereSql}");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $page = max(1, (int)($filters['page'] ?? 1));
    $perPage = max(1, min(100, (int)($filters['per_page'] ?? 15)));
    $offset = ($page - 1) * $perPage;

    $sql = "SELECT p.*,
                (SELECT url FROM admin_product_images img WHERE img.product_id = p.id ORDER BY img.is_primary DESC, img.sort_order ASC, img.id ASC LIMIT 1) AS primary_image,
                (SELECT COUNT(*) FROM admin_product_images img WHERE img.product_id = p.id) AS image_count
            FROM admin_products p
            {$whereSql}
            ORDER BY {$orderSql}
            LIMIT {$perPage} OFFSET {$offset}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return ['items' => $stmt->fetchAll(), 'total' => $total, 'page' => $page, 'per_page' => $perPage];
}

function mc_get_admin_product(string $id): ?array
{
    $pdo = mc_ensure_product_tables();
    if (!$pdo) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT * FROM admin_products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if (!$row) {
        return null;
    }
    $row['images'] = mc_product_images($id);
    $row['videos'] = mc_product_videos($id);
    return $row;
}

/**
 * Convert DB-managed published products into the storefront $PRODUCTS array shape.
 */
function mc_get_storefront_products_from_db(array $fallbackCatalog): array
{
    $pdo = mc_ensure_product_tables($fallbackCatalog);
    if (!$pdo) {
        return $fallbackCatalog;
    }

    try {
        $rows = $pdo->query("SELECT * FROM admin_products WHERE deleted_at IS NULL AND status = 'published' ORDER BY is_featured DESC, updated_at DESC")->fetchAll();
        if (empty($rows)) {
            return $fallbackCatalog;
        }
        $imgRows = $pdo->query("SELECT product_id, url, is_primary, sort_order FROM admin_product_images ORDER BY is_primary DESC, sort_order ASC, id ASC")->fetchAll();
        $imagesByPid = [];
        foreach ($imgRows as $ir) {
            $imagesByPid[$ir['product_id']][] = $ir['url'];
        }

        // Preserve any extra metadata (like shoppers/alt_categories) from matching seed items
        $fallbackById = [];
        foreach ($fallbackCatalog as $fc) {
            $fallbackById[$fc['id']] = $fc;
        }

        $out = [];
        foreach ($rows as $r) {
            $base = $fallbackById[$r['id']] ?? [];
            $regular = (float)$r['regular_price'];
            $sale = ($r['sale_price'] !== null && (float)$r['sale_price'] > 0 && (float)$r['sale_price'] < $regular)
                ? (float)$r['sale_price']
                : null;
            $gallery = $imagesByPid[$r['id']] ?? ($base['gallery'] ?? ['assets/images/prod-saree-kanjivaram.jpg']);
            $sizes = json_decode((string)$r['sizes_json'], true);
            $colors = json_decode((string)$r['colors_json'], true);
            $tags = json_decode((string)$r['tags_json'], true);

            $out[] = array_merge($base, [
                'id' => $r['id'],
                'sku' => $r['sku'],
                'name' => $r['name'],
                'category' => $r['category'],
                'category_label' => $r['category_label'],
                'subcategories' => !empty($r['subcategory'])
                    ? array_values(array_unique(array_merge([$r['subcategory']], $base['subcategories'] ?? [])))
                    : ($base['subcategories'] ?? []),
                'collection' => $r['collection_slug'],
                'fabric' => $r['fabric'],
                'occasion' => $r['occasion'],
                'color' => is_array($colors) && !empty($colors) ? $colors[0] : ($base['color'] ?? 'Ivory'),
                'color_hex' => $r['color_hex'],
                'price_usd' => $sale ?? $regular,
                'compare_usd' => $sale !== null ? $regular : null,
                'badge' => $r['badge'],
                'tags' => is_array($tags) ? $tags : [],
                'rating' => (float)$r['rating'],
                'reviews' => (int)$r['reviews_count'],
                'dispatch' => $r['dispatch_text'],
                'image' => $gallery[0],
                'gallery' => $gallery,
                'description' => $r['description'],
                'sizes' => is_array($sizes) && !empty($sizes) ? $sizes : ['One Size'],
                'stock_qty' => (int)$r['stock_qty'],
                'stock_status' => $r['stock_status'],
            ]);
        }
        return $out;
    } catch (Throwable $e) {
        error_log('Storefront DB load error: ' . $e->getMessage());
        return $fallbackCatalog;
    }
}

function mc_csv_to_array(string $raw): array
{
    $parts = array_filter(array_map('trim', explode(',', $raw)), fn($v) => $v !== '');
    return array_values($parts);
}

function mc_save_admin_product(array $data, ?string $existingId = null, string $actor = 'admin', string $role = 'super_admin'): string
{
    $pdo = mc_ensure_product_tables();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }

    $name = trim((string)($data['name'] ?? ''));
    $sku = trim((string)($data['sku'] ?? ''));
    if ($name === '' || $sku === '') {
        throw new InvalidArgumentException('Product name and SKU are required.');
    }

    $regular = (float)($data['regular_price'] ?? 0);
    if ($regular < 0) {
        throw new InvalidArgumentException('Regular price cannot be negative.');
    }
    $saleRaw = trim((string)($data['sale_price'] ?? ''));
    $sale = ($saleRaw !== '' && (float)$saleRaw > 0) ? (float)$saleRaw : null;
    if ($sale !== null && $sale >= $regular) {
        throw new InvalidArgumentException('Sale price must be lower than regular price.');
    }

    $id = $existingId ?: ('mc-' . mc_slugify($sku));
    $slug = mc_slugify((string)($data['slug'] ?? '') ?: $name);
    $sizes = mc_csv_to_array((string)($data['sizes'] ?? 'One Size'));
    $colors = mc_csv_to_array((string)($data['colors'] ?? 'Ivory'));
    $tags = mc_csv_to_array((string)($data['tags'] ?? ''));
    $specific = is_array($data['specific_attrs'] ?? null) ? $data['specific_attrs'] : [];

    $payload = [
        ':id' => $id,
        ':sku' => $sku,
        ':barcode' => trim((string)($data['barcode'] ?? '')),
        ':name' => $name,
        ':slug' => $slug,
        ':category' => trim((string)($data['category'] ?? 'sarees')),
        ':subcategory' => trim((string)($data['subcategory'] ?? '')),
        ':category_label' => trim((string)($data['category_label'] ?? ucwords(str_replace('-', ' ', (string)($data['category'] ?? 'Sarees'))))),
        ':brand' => trim((string)($data['brand'] ?? 'Maharani Collections')),
        ':short_description' => trim((string)($data['short_description'] ?? '')),
        ':description' => trim((string)($data['description'] ?? '')),
        ':regular_price' => $regular,
        ':sale_price' => $sale,
        ':cost_price' => ($data['cost_price'] ?? '') !== '' ? (float)$data['cost_price'] : null,
        ':currency' => trim((string)($data['currency'] ?? 'USD')),
        ':tax_class' => trim((string)($data['tax_class'] ?? 'standard')),
        ':tax_rate' => (float)($data['tax_rate'] ?? 0),
        ':stock_qty' => max(0, (int)($data['stock_qty'] ?? 0)),
        ':stock_status' => trim((string)($data['stock_status'] ?? 'in_stock')),
        ':sizes_json' => json_encode($sizes, JSON_UNESCAPED_UNICODE),
        ':colors_json' => json_encode($colors, JSON_UNESCAPED_UNICODE),
        ':color_hex' => trim((string)($data['color_hex'] ?? '#7C1D28')),
        ':fabric' => trim((string)($data['fabric'] ?? '')),
        ':material' => trim((string)($data['material'] ?? '')),
        ':occasion' => trim((string)($data['occasion'] ?? 'Festive')),
        ':collection_slug' => trim((string)($data['collection_slug'] ?? '')),
        ':tags_json' => json_encode($tags, JSON_UNESCAPED_UNICODE),
        ':weight_grams' => ($data['weight_grams'] ?? '') !== '' ? (float)$data['weight_grams'] : null,
        ':dimensions' => trim((string)($data['dimensions'] ?? '')),
        ':specific_attrs_json' => json_encode($specific, JSON_UNESCAPED_UNICODE),
        ':seo_title' => trim((string)($data['seo_title'] ?? '')),
        ':seo_description' => trim((string)($data['seo_description'] ?? '')),
        ':badge' => trim((string)($data['badge'] ?? '')),
        ':is_featured' => !empty($data['is_featured']) ? 1 : 0,
        ':is_bestseller' => !empty($data['is_bestseller']) ? 1 : 0,
        ':is_new' => !empty($data['is_new']) ? 1 : 0,
        ':is_on_sale' => ($sale !== null || !empty($data['is_on_sale'])) ? 1 : 0,
        ':dispatch_text' => trim((string)($data['dispatch_text'] ?? 'Ships in 3–5 business days')),
        ':status' => in_array((string)($data['status'] ?? 'published'), ['published', 'draft', 'archived'], true) ? $data['status'] : 'published',
    ];

    $pdo->beginTransaction();
    try {
        if ($existingId) {
            $sql = "UPDATE admin_products SET
                sku = :sku, barcode = :barcode, name = :name, slug = :slug,
                category = :category, subcategory = :subcategory, category_label = :category_label,
                brand = :brand, short_description = :short_description, description = :description,
                regular_price = :regular_price, sale_price = :sale_price, cost_price = :cost_price,
                currency = :currency, tax_class = :tax_class, tax_rate = :tax_rate,
                stock_qty = :stock_qty, stock_status = :stock_status,
                sizes_json = :sizes_json, colors_json = :colors_json, color_hex = :color_hex,
                fabric = :fabric, material = :material, occasion = :occasion,
                collection_slug = :collection_slug, tags_json = :tags_json,
                weight_grams = :weight_grams, dimensions = :dimensions,
                specific_attrs_json = :specific_attrs_json,
                seo_title = :seo_title, seo_description = :seo_description,
                badge = :badge, is_featured = :is_featured, is_bestseller = :is_bestseller,
                is_new = :is_new, is_on_sale = :is_on_sale,
                dispatch_text = :dispatch_text, status = :status,
                updated_at = datetime('now')
                WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($payload);
            mc_log_activity('update', $id, "Updated product {$name} ({$sku})", $actor, $role);
        } else {
            // Ensure unique ID & slug
            $check = $pdo->prepare('SELECT COUNT(*) FROM admin_products WHERE id = :id OR slug = :slug');
            $check->execute([':id' => $id, ':slug' => $slug]);
            if ((int)$check->fetchColumn() > 0) {
                $suffix = substr((string)time(), -4);
                $id .= '-' . $suffix;
                $slug .= '-' . $suffix;
                $payload[':id'] = $id;
                $payload[':slug'] = $slug;
            }
            $sql = "INSERT INTO admin_products (
                id, sku, barcode, name, slug, category, subcategory, category_label, brand,
                short_description, description, regular_price, sale_price, cost_price, currency,
                tax_class, tax_rate, stock_qty, stock_status, sizes_json, colors_json, color_hex,
                fabric, material, occasion, collection_slug, tags_json, weight_grams, dimensions,
                specific_attrs_json, seo_title, seo_description, badge, is_featured, is_bestseller,
                is_new, is_on_sale, dispatch_text, status
            ) VALUES (
                :id, :sku, :barcode, :name, :slug, :category, :subcategory, :category_label, :brand,
                :short_description, :description, :regular_price, :sale_price, :cost_price, :currency,
                :tax_class, :tax_rate, :stock_qty, :stock_status, :sizes_json, :colors_json, :color_hex,
                :fabric, :material, :occasion, :collection_slug, :tags_json, :weight_grams, :dimensions,
                :specific_attrs_json, :seo_title, :seo_description, :badge, :is_featured, :is_bestseller,
                :is_new, :is_on_sale, :dispatch_text, :status
            )";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($payload);
            mc_log_activity('create', $id, "Created product {$name} ({$sku})", $actor, $role);
        }
        $pdo->commit();
        return $id;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function mc_duplicate_product(string $id, string $actor = 'admin', string $role = 'super_admin'): string
{
    $prod = mc_get_admin_product($id);
    if (!$prod) {
        throw new RuntimeException('Product not found.');
    }
    $suffix = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
    $newId = mc_save_admin_product([
        'name' => $prod['name'] . ' (Copy)',
        'sku' => $prod['sku'] . '-COPY-' . $suffix,
        'barcode' => $prod['barcode'],
        'category' => $prod['category'],
        'subcategory' => $prod['subcategory'],
        'category_label' => $prod['category_label'],
        'brand' => $prod['brand'],
        'short_description' => $prod['short_description'],
        'description' => $prod['description'],
        'regular_price' => $prod['regular_price'],
        'sale_price' => $prod['sale_price'],
        'cost_price' => $prod['cost_price'],
        'currency' => $prod['currency'],
        'tax_class' => $prod['tax_class'],
        'tax_rate' => $prod['tax_rate'],
        'stock_qty' => $prod['stock_qty'],
        'stock_status' => $prod['stock_status'],
        'sizes' => implode(', ', json_decode((string)$prod['sizes_json'], true) ?: []),
        'colors' => implode(', ', json_decode((string)$prod['colors_json'], true) ?: []),
        'color_hex' => $prod['color_hex'],
        'fabric' => $prod['fabric'],
        'material' => $prod['material'],
        'occasion' => $prod['occasion'],
        'collection_slug' => $prod['collection_slug'],
        'tags' => implode(', ', json_decode((string)$prod['tags_json'], true) ?: []),
        'weight_grams' => $prod['weight_grams'],
        'dimensions' => $prod['dimensions'],
        'seo_title' => $prod['seo_title'],
        'seo_description' => $prod['seo_description'],
        'badge' => $prod['badge'],
        'is_featured' => $prod['is_featured'],
        'is_bestseller' => $prod['is_bestseller'],
        'is_new' => $prod['is_new'],
        'dispatch_text' => $prod['dispatch_text'],
        'status' => 'draft',
    ], null, $actor, $role);

    $pdo = mc_get_db();
    if ($pdo) {
        $ins = $pdo->prepare('INSERT INTO admin_product_images (product_id, media_id, url, alt_text, caption, is_primary, sort_order) VALUES (:pid, :mid, :url, :alt, :cap, :pri, :ord)');
        foreach ($prod['images'] as $img) {
            $ins->execute([
                ':pid' => $newId,
                ':mid' => $img['media_id'],
                ':url' => $img['url'],
                ':alt' => $img['alt_text'],
                ':cap' => $img['caption'],
                ':pri' => $img['is_primary'],
                ':ord' => $img['sort_order'],
            ]);
        }
    }
    mc_log_activity('duplicate', $newId, "Duplicated from {$id}", $actor, $role);
    return $newId;
}

function mc_soft_delete_product(string $id, string $actor = 'admin', string $role = 'super_admin'): void
{
    $pdo = mc_get_db();
    if (!$pdo) throw new RuntimeException('Database unavailable.');
    $stmt = $pdo->prepare("UPDATE admin_products SET status = 'archived', deleted_at = datetime('now'), updated_at = datetime('now') WHERE id = :id");
    $stmt->execute([':id' => $id]);
    mc_log_activity('archive', $id, "Archived product {$id}", $actor, $role);
}

function mc_restore_product(string $id, string $actor = 'admin', string $role = 'super_admin'): void
{
    $pdo = mc_get_db();
    if (!$pdo) throw new RuntimeException('Database unavailable.');
    $stmt = $pdo->prepare("UPDATE admin_products SET status = 'draft', deleted_at = NULL, updated_at = datetime('now') WHERE id = :id");
    $stmt->execute([':id' => $id]);
    mc_log_activity('restore', $id, "Restored product {$id} to draft", $actor, $role);
}

function mc_permanent_delete_product(string $id, string $actor = 'admin', string $role = 'super_admin'): void
{
    if ($role !== 'super_admin') {
        throw new RuntimeException('Only super_admin can permanently delete products.');
    }
    $pdo = mc_get_db();
    if (!$pdo) throw new RuntimeException('Database unavailable.');

    // Protect historical order references
    $hasOrders = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='order_items'")->fetchColumn();
    if ($hasOrders) {
        $chk = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = :id');
        $chk->execute([':id' => $id]);
        if ((int)$chk->fetchColumn() > 0) {
            throw new RuntimeException('Cannot permanently delete: product is referenced by historical orders. Keep it archived instead.');
        }
    }

    $imgs = mc_product_images($id);
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('DELETE FROM admin_products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    foreach ($imgs as $img) {
        mc_cleanup_unreferenced_file((string)$img['url']);
    }
    mc_log_activity('permanent_delete', $id, "Permanently deleted product {$id}", $actor, $role);
}

/**
 * Validate and store an uploaded image file (JPEG, PNG, WebP, AVIF, max 5 MB).
 */
function mc_store_uploaded_image(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('Upload failed with error code ' . (int)($file['error'] ?? -1));
    }
    $maxBytes = 5 * 1024 * 1024;
    if (($file['size'] ?? 0) > $maxBytes) {
        throw new InvalidArgumentException('Image exceeds maximum allowed size of 5 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string)$finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/avif' => 'avif',
    ];
    if (!isset($allowed[$mime])) {
        throw new InvalidArgumentException("Unsupported image format ({$mime}). Allowed: JPEG, PNG, WebP, AVIF.");
    }

    $dir = mc_products_upload_dir();
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $filename = 'prod-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $dest = $dir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Failed to move uploaded file.');
    }

    $relPath = 'uploads/products/' . $filename;
    $dims = @getimagesize($dest) ?: [0, 0];

    $pdo = mc_get_db();
    $mediaId = null;
    if ($pdo) {
        $stmt = $pdo->prepare('INSERT INTO media_files (path, original_name, mime_type, file_size, width, height) VALUES (:path, :orig, :mime, :sz, :w, :h)');
        $stmt->execute([
            ':path' => $relPath,
            ':orig' => (string)($file['name'] ?? $filename),
            ':mime' => $mime,
            ':sz' => (int)($file['size'] ?? 0),
            ':w' => (int)$dims[0],
            ':h' => (int)$dims[1],
        ]);
        $mediaId = (int)$pdo->lastInsertId();
    }

    return ['media_id' => $mediaId, 'url' => $relPath, 'mime' => $mime];
}

function mc_cleanup_unreferenced_file(string $relPath): void
{
    if (!str_starts_with($relPath, 'uploads/products/')) {
        return; // Never delete built-in assets/images/*
    }
    $pdo = mc_get_db();
    if (!$pdo) {
        return;
    }
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM admin_product_images WHERE url = :url');
    $stmt->execute([':url' => $relPath]);
    if ((int)$stmt->fetchColumn() > 0) {
        return; // Still referenced by another product
    }

    $abs = dirname(__DIR__) . '/' . $relPath;
    if (is_file($abs)) {
        @unlink($abs);
    }
    $del = $pdo->prepare('DELETE FROM media_files WHERE path = :url');
    $del->execute([':url' => $relPath]);
}

function mc_add_product_image(string $productId, string $url, ?int $mediaId = null, string $alt = '', string $caption = '', bool $isPrimary = false): void
{
    $pdo = mc_get_db();
    if (!$pdo) throw new RuntimeException('Database unavailable.');
    $stmtOrd = $pdo->prepare('SELECT COALESCE(MAX(sort_order), -1) FROM admin_product_images WHERE product_id = :pid');
    $stmtOrd->execute([':pid' => $productId]);
    $nextOrder = (int)$stmtOrd->fetchColumn() + 1;

    if ($nextOrder === 0 || $isPrimary) {
        $pdo->prepare('UPDATE admin_product_images SET is_primary = 0 WHERE product_id = :pid')->execute([':pid' => $productId]);
        $isPrimary = true;
    }
    $stmt = $pdo->prepare(
        'INSERT INTO admin_product_images (product_id, media_id, url, alt_text, caption, is_primary, sort_order)
         VALUES (:pid, :mid, :url, :alt, :cap, :pri, :ord)'
    );
    $stmt->execute([
        ':pid' => $productId,
        ':mid' => $mediaId,
        ':url' => $url,
        ':alt' => $alt,
        ':cap' => $caption,
        ':pri' => $isPrimary ? 1 : 0,
        ':ord' => $nextOrder,
    ]);
}

function mc_set_primary_image(string $productId, int $imageId): void
{
    $pdo = mc_get_db();
    if (!$pdo) return;
    $pdo->beginTransaction();
    try {
        $pdo->prepare('UPDATE admin_product_images SET is_primary = 0 WHERE product_id = :pid')->execute([':pid' => $productId]);
        $pdo->prepare('UPDATE admin_product_images SET is_primary = 1 WHERE product_id = :pid AND id = :id')->execute([':pid' => $productId, ':id' => $imageId]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
    }
}

function mc_reorder_product_images(string $productId, array $orderedIds): void
{
    $pdo = mc_get_db();
    if (!$pdo) return;
    $stmt = $pdo->prepare('UPDATE admin_product_images SET sort_order = :ord WHERE product_id = :pid AND id = :id');
    foreach (array_values($orderedIds) as $idx => $imgId) {
        $stmt->execute([':ord' => $idx, ':pid' => $productId, ':id' => (int)$imgId]);
    }
}

function mc_delete_product_image(string $productId, int $imageId): void
{
    $pdo = mc_get_db();
    if (!$pdo) return;
    $stmt = $pdo->prepare('SELECT url, is_primary FROM admin_product_images WHERE product_id = :pid AND id = :id');
    $stmt->execute([':pid' => $productId, ':id' => $imageId]);
    $row = $stmt->fetch();
    if (!$row) return;

    $pdo->prepare('DELETE FROM admin_product_images WHERE product_id = :pid AND id = :id')->execute([':pid' => $productId, ':id' => $imageId]);
    mc_cleanup_unreferenced_file((string)$row['url']);

    if ((int)$row['is_primary'] === 1) {
        $next = $pdo->prepare('SELECT id FROM admin_product_images WHERE product_id = :pid ORDER BY sort_order ASC, id ASC LIMIT 1');
        $next->execute([':pid' => $productId]);
        $nextId = $next->fetchColumn();
        if ($nextId) {
            mc_set_primary_image($productId, (int)$nextId);
        }
    }
}

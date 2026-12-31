<?php
/**
 * Maharani Collections — Database Connection & Category Repository
 *
 * Defaults to SQLite (database/maharani.sqlite), auto-initializing from
 * database/schema.sql and database/seed.sql on first access.
 *
 * To use MySQL / MariaDB (e.g., XAMPP phpMyAdmin), set environment variables:
 *   MC_DB_DRIVER=mysql
 *   MC_DB_HOST=127.0.0.1
 *   MC_DB_NAME=maharanicollections
 *   MC_DB_USER=root
 *   MC_DB_PASS=
 */

declare(strict_types=1);

function mc_db_path(): string
{
    return dirname(__DIR__) . '/database/maharani.sqlite';
}

function mc_get_db(): ?PDO
{
    static $pdo = null;
    static $attempted = false;

    if ($attempted) {
        return $pdo;
    }
    $attempted = true;

    if (!class_exists('PDO')) {
        return null;
    }

    $driver = strtolower((string)(getenv('MC_DB_DRIVER') ?: 'sqlite'));

    try {
        if ($driver === 'mysql') {
            $host = getenv('MC_DB_HOST') ?: '127.0.0.1';
            $port = getenv('MC_DB_PORT') ?: '3306';
            $name = getenv('MC_DB_NAME') ?: 'maharanicollections';
            $user = getenv('MC_DB_USER') ?: 'root';
            $pass = getenv('MC_DB_PASS') ?: '';
            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            return $pdo;
        }

        if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
            return null;
        }

        $dbFile = mc_db_path();
        $needsSeed = !file_exists($dbFile) || filesize($dbFile) === 0;
        $dir = dirname($dbFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $pdo = new PDO('sqlite:' . $dbFile, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON;');

        if ($needsSeed) {
            mc_seed_sqlite($pdo);
        } else {
            // Ensure both legacy Women nav and advanced mega menu tables exist
            $tableCheck = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='nav_groups'")->fetchColumn();
            $megaCheck = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='mega_menus'")->fetchColumn();
            if (!$tableCheck || !$megaCheck) {
                mc_seed_sqlite($pdo);
            }
        }

        return $pdo;
    } catch (Throwable $e) {
        error_log('Maharani DB connection error: ' . $e->getMessage());
        $pdo = null;
        return null;
    }
}

function mc_seed_sqlite(PDO $pdo): void
{
    $dbDir = dirname(__DIR__) . '/database';
    foreach (['schema.sql', 'seed.sql', 'mega-menu-seed.sql'] as $file) {
        $sql = @file_get_contents($dbDir . '/' . $file);
        if ($sql !== false && trim($sql) !== '') {
            $pdo->exec($sql);
        }
    }
}

function mc_slugify(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    return trim($slug, '-') ?: 'item-' . time();
}

/**
 * Load all advanced mega menus with organized sections, links, promo banner,
 * and pinned featured product IDs.
 *
 * @return array<int, array<string, mixed>>
 */
function mc_get_advanced_mega_menus(bool $includeInactive = false): array
{
    $pdo = mc_get_db();
    if (!$pdo) {
        return [];
    }

    try {
        $activeSql = $includeInactive ? '' : 'WHERE is_active = 1';
        $menus = $pdo->query("SELECT * FROM mega_menus {$activeSql} ORDER BY sort_order ASC, id ASC")->fetchAll();
        $sections = $pdo->query("SELECT * FROM mega_menu_sections {$activeSql} ORDER BY sort_order ASC, id ASC")->fetchAll();
        $links = $pdo->query("SELECT * FROM mega_menu_links {$activeSql} ORDER BY sort_order ASC, id ASC")->fetchAll();
        $products = $pdo->query("SELECT * FROM mega_menu_products {$activeSql} ORDER BY sort_order ASC, id ASC")->fetchAll();

        $linksBySection = [];
        foreach ($links as $link) {
            $linksBySection[$link['section_slug']][] = [
                'id' => (int)$link['id'],
                'section_slug' => $link['section_slug'],
                'label' => $link['label'],
                'url' => $link['url'],
                'image' => $link['image'],
                'color_hex' => $link['color_hex'],
                'badge' => $link['badge'],
                'sort_order' => (int)$link['sort_order'],
                'is_active' => (int)$link['is_active'],
            ];
        }

        $sectionsByMenu = [];
        foreach ($sections as $sec) {
            $sectionsByMenu[$sec['menu_slug']][] = [
                'id' => (int)$sec['id'],
                'menu_slug' => $sec['menu_slug'],
                'slug' => $sec['slug'],
                'name' => $sec['name'],
                'section_type' => $sec['section_type'],
                'column_index' => (int)$sec['column_index'],
                'sort_order' => (int)$sec['sort_order'],
                'is_active' => (int)$sec['is_active'],
                'links' => $linksBySection[$sec['slug']] ?? [],
            ];
        }

        $productsByMenu = [];
        foreach ($products as $mp) {
            $productsByMenu[$mp['menu_slug']][] = [
                'id' => (int)$mp['id'],
                'menu_slug' => $mp['menu_slug'],
                'product_id' => $mp['product_id'],
                'sort_order' => (int)$mp['sort_order'],
                'is_active' => (int)$mp['is_active'],
            ];
        }

        $result = [];
        foreach ($menus as $m) {
            $slug = $m['slug'];
            $result[] = [
                'id' => (int)$m['id'],
                'slug' => $slug,
                'label' => $m['label'],
                'url' => $m['url'],
                'sort_order' => (int)$m['sort_order'],
                'is_active' => (int)$m['is_active'],
                'promo' => [
                    'eyebrow' => $m['promo_eyebrow'],
                    'title' => $m['promo_title'],
                    'sub' => $m['promo_sub'],
                    'cta_label' => $m['promo_cta_label'],
                    'cta_url' => $m['promo_cta_url'],
                    'image' => $m['promo_image'],
                    'badge' => $m['promo_badge'],
                ],
                'sections' => $sectionsByMenu[$slug] ?? [],
                'featured_products' => $productsByMenu[$slug] ?? [],
            ];
        }

        return $result;
    } catch (Throwable $e) {
        error_log('Maharani mega menu query error: ' . $e->getMessage());
        return [];
    }
}

/* ---------- Admin CRUD helpers ---------- */

function mc_update_mega_menu(string $slug, array $data): void
{
    $pdo = mc_get_db();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }
    $stmt = $pdo->prepare(
        "UPDATE mega_menus
         SET label = :label,
             url = :url,
             promo_eyebrow = :eyebrow,
             promo_title = :title,
             promo_sub = :sub,
             promo_cta_label = :cta_label,
             promo_cta_url = :cta_url,
             promo_image = :image,
             promo_badge = :badge,
             sort_order = :sort_order,
             is_active = :is_active
         WHERE slug = :slug"
    );
    $stmt->execute([
        ':slug' => $slug,
        ':label' => trim((string)($data['label'] ?? '')),
        ':url' => trim((string)($data['url'] ?? 'collection.php')),
        ':eyebrow' => trim((string)($data['promo_eyebrow'] ?? '')),
        ':title' => trim((string)($data['promo_title'] ?? '')),
        ':sub' => trim((string)($data['promo_sub'] ?? '')),
        ':cta_label' => trim((string)($data['promo_cta_label'] ?? 'Explore Edit')),
        ':cta_url' => trim((string)($data['promo_cta_url'] ?? 'collection.php')),
        ':image' => trim((string)($data['promo_image'] ?? 'assets/images/hero-bridal.jpg')),
        ':badge' => trim((string)($data['promo_badge'] ?? '')),
        ':sort_order' => (int)($data['sort_order'] ?? 0),
        ':is_active' => !empty($data['is_active']) ? 1 : 0,
    ]);
}

function mc_create_mega_section(array $data): string
{
    $pdo = mc_get_db();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }
    $menuSlug = trim((string)($data['menu_slug'] ?? 'women'));
    $name = trim((string)($data['name'] ?? 'New Section'));
    $slug = mc_slugify($menuSlug . '-' . ($data['slug'] ?: $name));
    $stmt = $pdo->prepare(
        "INSERT INTO mega_menu_sections (menu_slug, slug, name, section_type, column_index, sort_order, is_active)
         VALUES (:menu_slug, :slug, :name, :section_type, :column_index, :sort_order, :is_active)"
    );
    $stmt->execute([
        ':menu_slug' => $menuSlug,
        ':slug' => $slug,
        ':name' => $name,
        ':section_type' => trim((string)($data['section_type'] ?? 'list')),
        ':column_index' => (int)($data['column_index'] ?? 1),
        ':sort_order' => (int)($data['sort_order'] ?? 10),
        ':is_active' => !empty($data['is_active']) ? 1 : 0,
    ]);
    return $slug;
}

function mc_update_mega_section(int $id, array $data): void
{
    $pdo = mc_get_db();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }
    $stmt = $pdo->prepare(
        "UPDATE mega_menu_sections
         SET name = :name, section_type = :section_type, column_index = :column_index,
             sort_order = :sort_order, is_active = :is_active
         WHERE id = :id"
    );
    $stmt->execute([
        ':id' => $id,
        ':name' => trim((string)($data['name'] ?? '')),
        ':section_type' => trim((string)($data['section_type'] ?? 'list')),
        ':column_index' => (int)($data['column_index'] ?? 1),
        ':sort_order' => (int)($data['sort_order'] ?? 0),
        ':is_active' => !empty($data['is_active']) ? 1 : 0,
    ]);
}

function mc_delete_mega_section(int $id): void
{
    $pdo = mc_get_db();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }
    $stmt = $pdo->prepare('DELETE FROM mega_menu_sections WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function mc_create_mega_link(array $data): void
{
    $pdo = mc_get_db();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }
    $stmt = $pdo->prepare(
        "INSERT INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active)
         VALUES (:section_slug, :label, :url, :image, :color_hex, :badge, :sort_order, :is_active)"
    );
    $stmt->execute([
        ':section_slug' => trim((string)($data['section_slug'] ?? '')),
        ':label' => trim((string)($data['label'] ?? '')),
        ':url' => trim((string)($data['url'] ?? 'collection.php')),
        ':image' => trim((string)($data['image'] ?? '')),
        ':color_hex' => trim((string)($data['color_hex'] ?? '')),
        ':badge' => trim((string)($data['badge'] ?? '')),
        ':sort_order' => (int)($data['sort_order'] ?? 10),
        ':is_active' => !empty($data['is_active']) ? 1 : 0,
    ]);
}

function mc_update_mega_link(int $id, array $data): void
{
    $pdo = mc_get_db();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }
    $stmt = $pdo->prepare(
        "UPDATE mega_menu_links
         SET label = :label, url = :url, image = :image, color_hex = :color_hex,
             badge = :badge, sort_order = :sort_order, is_active = :is_active
         WHERE id = :id"
    );
    $stmt->execute([
        ':id' => $id,
        ':label' => trim((string)($data['label'] ?? '')),
        ':url' => trim((string)($data['url'] ?? 'collection.php')),
        ':image' => trim((string)($data['image'] ?? '')),
        ':color_hex' => trim((string)($data['color_hex'] ?? '')),
        ':badge' => trim((string)($data['badge'] ?? '')),
        ':sort_order' => (int)($data['sort_order'] ?? 0),
        ':is_active' => !empty($data['is_active']) ? 1 : 0,
    ]);
}

function mc_delete_mega_link(int $id): void
{
    $pdo = mc_get_db();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }
    $stmt = $pdo->prepare('DELETE FROM mega_menu_links WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function mc_add_mega_product(string $menuSlug, string $productId, int $sortOrder = 10): void
{
    $pdo = mc_get_db();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }
    $driver = strtolower((string)(getenv('MC_DB_DRIVER') ?: 'sqlite'));
    $sql = $driver === 'mysql'
        ? "INSERT INTO mega_menu_products (menu_slug, product_id, sort_order, is_active) VALUES (:menu_slug, :product_id, :sort_order, 1)
           ON DUPLICATE KEY UPDATE sort_order = VALUES(sort_order), is_active = 1"
        : "INSERT OR REPLACE INTO mega_menu_products (menu_slug, product_id, sort_order, is_active) VALUES (:menu_slug, :product_id, :sort_order, 1)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':menu_slug' => $menuSlug,
        ':product_id' => $productId,
        ':sort_order' => $sortOrder,
    ]);
}

function mc_delete_mega_product(int $id): void
{
    $pdo = mc_get_db();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }
    $stmt = $pdo->prepare('DELETE FROM mega_menu_products WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

/**
 * Load Women navigation groups and their active ordered items from the database.
 *
 * @return array<int, array<string, mixed>>
 */
function mc_get_women_nav_groups(): array
{
    $pdo = mc_get_db();
    if (!$pdo) {
        return [];
    }

    try {
        $groups = $pdo->query(
            "SELECT slug, name, url, description, group_type, column_index, sort_order
             FROM nav_groups
             WHERE menu_slug = 'women' AND is_active = 1
             ORDER BY sort_order ASC, id ASC"
        )->fetchAll();

        $items = $pdo->query(
            "SELECT group_slug, slug, name, url, description, filter_type, filter_value, badge, sort_order
             FROM nav_items
             WHERE is_active = 1
             ORDER BY sort_order ASC, id ASC"
        )->fetchAll();

        $byGroup = [];
        foreach ($items as $item) {
            $byGroup[$item['group_slug']][] = [
                'slug' => $item['slug'],
                'label' => $item['name'],
                'url' => $item['url'],
                'description' => $item['description'],
                'filter_type' => $item['filter_type'],
                'filter_value' => $item['filter_value'],
                'badge' => $item['badge'],
            ];
        }

        $result = [];
        foreach ($groups as $g) {
            $result[] = [
                'slug' => $g['slug'],
                'heading' => $g['name'],
                'url' => $g['url'],
                'description' => $g['description'],
                'group_type' => $g['group_type'],
                'column_index' => (int)$g['column_index'],
                'links' => $byGroup[$g['slug']] ?? [],
            ];
        }

        return $result;
    } catch (Throwable $e) {
        error_log('Maharani DB query error: ' . $e->getMessage());
        return [];
    }
}

/**
 * Build a flat metadata lookup for collection headings/breadcrumbs in PHP & static JS.
 *
 * @param array<int, array<string, mixed>> $womenGroups
 * @return array<string, array<string, array{title: string, subtitle: string}>>
 */
function mc_build_nav_index(array $womenGroups): array
{
    $index = [
        'categories' => [],
        'subcategories' => [],
        'collections' => [
            'new-arrivals' => [
                'title' => 'New Arrivals',
                'subtitle' => 'Freshly curated silhouettes and seasonal drops newly arrived in our boutique.',
            ],
            'bestsellers' => [
                'title' => 'Bestsellers',
                'subtitle' => 'Our most-loved sarees, lehengas, and festive suits rated highest by clients.',
            ],
            'ready-to-ship' => [
                'title' => 'Ready to Ship',
                'subtitle' => 'In-stock favorites dispatching within 24–48 business hours from the USA.',
            ],
            'bridal' => [
                'title' => 'The Royal Bridal & Wedding Edit',
                'subtitle' => 'Heirloom zardozi lehengas, GI-certified Banarasi weaves, and coordinated Kundan jewellery.',
            ],
            'aara' => [
                'title' => 'The AARA Luxury Edit',
                'subtitle' => 'Contemporary elegance crafted in luminous tissue silk, pearl trims, and draped georgettes.',
            ],
            'navaratri' => [
                'title' => 'Navratri Special Collections',
                'subtitle' => 'Mirror-work chaniya cholis, vibrant co-ord sets, and joyful Garba silhouettes ready to ship.',
            ],
        ],
    ];

    foreach ($womenGroups as $group) {
        if ($group['group_type'] === 'category') {
            $index['categories'][$group['slug']] = [
                'title' => $group['heading'],
                'subtitle' => $group['description'],
            ];
        }
        foreach ($group['links'] as $link) {
            if ($link['filter_type'] === 'subcategory') {
                $index['subcategories'][$link['slug']] = [
                    'title' => $link['label'],
                    'subtitle' => $link['description'],
                ];
            } elseif ($link['filter_type'] === 'collection' && !isset($index['collections'][$link['filter_value']])) {
                $index['collections'][$link['filter_value']] = [
                    'title' => $link['label'],
                    'subtitle' => $link['description'],
                ];
            }
        }
    }

    return $index;
}

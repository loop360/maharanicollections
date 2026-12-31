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
            // Ensure schema exists even if an empty sqlite file was present
            $tableCheck = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='nav_groups'")->fetchColumn();
            if (!$tableCheck) {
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
    $schemaSql = @file_get_contents($dbDir . '/schema.sql');
    $seedSql = @file_get_contents($dbDir . '/seed.sql');

    if ($schemaSql !== false) {
        $pdo->exec($schemaSql);
    }
    if ($seedSql !== false) {
        $pdo->exec($seedSql);
    }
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

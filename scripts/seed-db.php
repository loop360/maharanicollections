<?php
/**
 * Rebuild and re-seed database/maharani.sqlite from database/schema.sql & database/seed.sql.
 *
 * Usage: php scripts/seed-db.php
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';

$dbFile = mc_db_path();
if (file_exists($dbFile)) {
    unlink($dbFile);
}

$pdo = mc_get_db();
if (!$pdo) {
    fwrite(STDERR, "Failed to initialize SQLite database. Ensure PDO sqlite extension is enabled.\n");
    exit(1);
}

$groupCount = (int)$pdo->query('SELECT COUNT(*) FROM nav_groups')->fetchColumn();
$itemCount = (int)$pdo->query('SELECT COUNT(*) FROM nav_items')->fetchColumn();
$megaMenusCount = (int)$pdo->query('SELECT COUNT(*) FROM mega_menus')->fetchColumn();
$megaSectionsCount = (int)$pdo->query('SELECT COUNT(*) FROM mega_menu_sections')->fetchColumn();
$megaLinksCount = (int)$pdo->query('SELECT COUNT(*) FROM mega_menu_links')->fetchColumn();
$megaProductsCount = (int)$pdo->query('SELECT COUNT(*) FROM mega_menu_products')->fetchColumn();

echo "Database seeded at {$dbFile}\n";
echo "  nav_groups:         {$groupCount}\n";
echo "  nav_items:          {$itemCount}\n";
echo "  mega_menus:         {$megaMenusCount}\n";
echo "  mega_menu_sections: {$megaSectionsCount}\n";
echo "  mega_menu_links:    {$megaLinksCount}\n";
echo "  mega_menu_products: {$megaProductsCount}\n";

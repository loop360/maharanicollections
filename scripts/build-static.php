<?php
/**
 * Build a static HTML export of Maharani Collections into dist/
 * for GitHub Pages (or any static host).
 *
 * Usage: php scripts/build-static.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$dist = $root . '/dist';

require_once $root . '/includes/db.php';
// Always rebuild SQLite from schema.sql + seed.sql so static output stays in sync
$dbFile = mc_db_path();
if (file_exists($dbFile)) {
    unlink($dbFile);
}
if (!mc_get_db()) {
    fwrite(STDERR, "Warning: SQLite unavailable; continuing without seeded DB.\n");
}

require_once $root . '/includes/data.php';

/**
 * Recursively remove a directory.
 */
function rrmdir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $items = scandir($dir);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . '/' . $item;
        if (is_dir($path)) {
            rrmdir($path);
        } else {
            unlink($path);
        }
    }
    rmdir($dir);
}

/**
 * Recursively copy a directory.
 */
function rcopy(string $src, string $dst): void
{
    if (!is_dir($dst)) {
        mkdir($dst, 0775, true);
    }
    $items = scandir($src);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $srcPath = $src . '/' . $item;
        $dstPath = $dst . '/' . $item;
        if (is_dir($srcPath)) {
            rcopy($srcPath, $dstPath);
        } else {
            copy($srcPath, $dstPath);
        }
    }
}

/**
 * Render a PHP entry file in an isolated PHP subprocess so global state
 * and require_once do not leak across pages.
 */
function render_page(string $root, string $file, array $query = []): string
{
    $bootstrap = sprintf(
        '$_SERVER["SCRIPT_NAME"] = %s; $_SERVER["PHP_SELF"] = %s; $_GET = %s; chdir(%s); require %s;',
        var_export('/' . $file, true),
        var_export('/' . $file, true),
        var_export($query, true),
        var_export($root, true),
        var_export($root . '/' . $file, true)
    );

    $cmd = [PHP_BINARY, '-d', 'display_errors=0', '-r', $bootstrap];
    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $proc = proc_open($cmd, $descriptors, $pipes, $root);
    if (!is_resource($proc)) {
        fwrite(STDERR, "Failed to start PHP process for {$file}\n");
        exit(1);
    }
    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($proc);

    if ($exitCode !== 0 || $stdout === false || $stdout === '') {
        fwrite(STDERR, "Error rendering {$file} (exit {$exitCode}): {$stderr}\n");
        exit(1);
    }

    return $stdout;
}

/**
 * Rewrite dynamic .php links to static .html equivalents.
 */
function rewrite_html_links(string $html): string
{
    // product.php?id=mc-saree-01 -> product-mc-saree-01.html
    $html = preg_replace_callback(
        '/product\.php\?id=([A-Za-z0-9_-]+)/',
        fn(array $m) => 'product-' . $m[1] . '.html',
        $html
    ) ?? $html;

    // collection.php and index.php -> .html
    $html = str_replace(
        ['href="index.php"', 'href="collection.php"', 'href="collection.php?'],
        ['href="index.html"', 'href="collection.html"', 'href="collection.html?'],
        $html
    );

    return $html;
}

// 1. Reset dist/
rrmdir($dist);
mkdir($dist, 0775, true);

// 2. Copy assets/
rcopy($root . '/assets', $dist . '/assets');

// 3. Rewrite JS links inside dist/assets/js/app.js
$appJsPath = $dist . '/assets/js/app.js';
$appJs = file_get_contents($appJsPath);
if ($appJs === false) {
    fwrite(STDERR, "Failed to read {$appJsPath}\n");
    exit(1);
}
$appJs = str_replace(
    [
        'href="collection.php"',
        'product.php?id=${encodeURIComponent(prod.id)}',
        'product.php?id=${encodeURIComponent(p.id)}',
    ],
    [
        'href="collection.html"',
        'product-${encodeURIComponent(prod.id)}.html',
        'product-${encodeURIComponent(p.id)}.html',
    ],
    $appJs
);
file_put_contents($appJsPath, $appJs);

// 4. Render core pages
$indexHtml = rewrite_html_links(render_page($root, 'index.php'));
file_put_contents($dist . '/index.html', $indexHtml);

$collectionHtml = rewrite_html_links(render_page($root, 'collection.php'));
file_put_contents($dist . '/collection.html', $collectionHtml);

// 5. Render each product page
$count = 0;
foreach ($PRODUCTS as $product) {
    $id = $product['id'];
    $html = rewrite_html_links(render_page($root, 'product.php', ['id' => $id]));
    file_put_contents($dist . '/product-' . $id . '.html', $html);
    if ($count === 0) {
        file_put_contents($dist . '/product.html', $html);
    }
    $count++;
}

// 6. Disable Jekyll processing on GitHub Pages
file_put_contents($dist . '/.nojekyll', '');

echo "Static site built in dist/ (index.html, collection.html, product.html, {$count} product pages)\n";

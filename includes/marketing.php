<?php
/**
 * Maharani Collections — Marketing & Automation Helper Layer
 * Handles settings, SEO tags, GA4 snippet, WhatsApp links, campaigns,
 * abandoned cart recovery, and loyalty/referral accounts.
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function mc_ensure_marketing_tables(): ?PDO
{
    $pdo = mc_get_db();
    if (!$pdo) {
        return null;
    }

    static $ready = false;
    if ($ready) {
        return $pdo;
    }
    $ready = true;

    try {
        $exists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='site_settings'")->fetchColumn();
        if (!$exists) {
            $sql = @file_get_contents(dirname(__DIR__) . '/database/marketing-schema.sql');
            if ($sql !== false && trim($sql) !== '') {
                $pdo->exec($sql);
            }
        }
    } catch (Throwable $e) {
        error_log('Marketing tables init error: ' . $e->getMessage());
    }

    return $pdo;
}

function mc_get_settings(): array
{
    $defaults = [
        'ga4_measurement_id' => '',
        'seo_default_title' => 'Maharani Collections — Heirloom Indian Couture & Modern Ethnic Wear',
        'seo_default_description' => 'Discover GI-certified Kanjivaram & Banarasi sarees, bridal lehengas, Anarkali suits, Indo-Western couture, and Kundan jewellery shipped express from the USA.',
        'seo_keywords' => 'Indian couture, Kanjivaram sarees, Banarasi sarees, bridal lehengas, Anarkali suits',
        'seo_og_image' => 'assets/images/hero-bridal.jpg',
        'whatsapp_number' => '14695550194',
        'whatsapp_greeting' => 'Namaste! I would like styling or order assistance from Maharani Collections.',
        'whatsapp_enabled' => '1',
        'instagram_url' => 'https://www.instagram.com/maharanicollections/',
        'youtube_url' => 'https://www.youtube.com/@maharanicollections',
        'abandoned_cart_delay_mins' => '60',
        'abandoned_cart_discount_code' => 'COMEBACK10',
        'loyalty_points_per_dollar' => '5',
        'loyalty_redeem_rate' => '100',
        'referral_reward_usd' => '25',
    ];

    $pdo = mc_ensure_marketing_tables();
    if (!$pdo) {
        return $defaults;
    }

    try {
        $rows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
        foreach ($rows as $row) {
            $defaults[$row['setting_key']] = (string)$row['setting_value'];
        }
    } catch (Throwable $e) {
        error_log('Marketing settings read error: ' . $e->getMessage());
    }

    return $defaults;
}

function mc_save_settings(array $pairs): void
{
    $pdo = mc_ensure_marketing_tables();
    if (!$pdo) {
        throw new RuntimeException('Database unavailable.');
    }
    $stmt = $pdo->prepare(
        "INSERT OR REPLACE INTO site_settings (setting_key, setting_value, updated_at)
         VALUES (:k, :v, datetime('now'))"
    );
    foreach ($pairs as $k => $v) {
        $stmt->execute([':k' => (string)$k, ':v' => trim((string)$v)]);
    }
}

function mc_whatsapp_url(array $settings, string $customMessage = ''): string
{
    $num = preg_replace('/\D+/', '', (string)($settings['whatsapp_number'] ?? '')) ?? '';
    if ($num === '') {
        $num = '14695550194';
    }
    $msg = $customMessage !== '' ? $customMessage : (string)($settings['whatsapp_greeting'] ?? '');
    return 'https://wa.me/' . $num . ($msg !== '' ? '?text=' . rawurlencode($msg) : '');
}

function mc_get_campaigns(): array
{
    $pdo = mc_ensure_marketing_tables();
    if (!$pdo) return [];
    return $pdo->query('SELECT * FROM marketing_campaigns ORDER BY id DESC')->fetchAll();
}

function mc_create_campaign(array $data): void
{
    $pdo = mc_ensure_marketing_tables();
    if (!$pdo) throw new RuntimeException('Database unavailable.');
    $stmt = $pdo->prepare(
        "INSERT INTO marketing_campaigns (channel, name, subject, message, audience, status, scheduled_at)
         VALUES (:channel, :name, :subject, :message, :audience, :status, :scheduled_at)"
    );
    $stmt->execute([
        ':channel' => (string)($data['channel'] ?? 'email'),
        ':name' => trim((string)($data['name'] ?? '')),
        ':subject' => trim((string)($data['subject'] ?? '')),
        ':message' => trim((string)($data['message'] ?? '')),
        ':audience' => (string)($data['audience'] ?? 'all'),
        ':status' => (string)($data['status'] ?? 'draft'),
        ':scheduled_at' => trim((string)($data['scheduled_at'] ?? '')),
    ]);
}

function mc_update_campaign_status(int $id, string $status): void
{
    $pdo = mc_ensure_marketing_tables();
    if (!$pdo) throw new RuntimeException('Database unavailable.');
    $stmt = $pdo->prepare('UPDATE marketing_campaigns SET status = :s WHERE id = :id');
    $stmt->execute([':s' => $status, ':id' => $id]);
}

function mc_delete_campaign(int $id): void
{
    $pdo = mc_ensure_marketing_tables();
    if (!$pdo) throw new RuntimeException('Database unavailable.');
    $stmt = $pdo->prepare('DELETE FROM marketing_campaigns WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function mc_get_abandoned_carts(): array
{
    $pdo = mc_ensure_marketing_tables();
    if (!$pdo) return [];
    return $pdo->query('SELECT * FROM abandoned_carts ORDER BY id DESC')->fetchAll();
}

function mc_get_loyalty_accounts(): array
{
    $pdo = mc_ensure_marketing_tables();
    if (!$pdo) return [];
    return $pdo->query('SELECT * FROM loyalty_accounts ORDER BY points_balance DESC')->fetchAll();
}

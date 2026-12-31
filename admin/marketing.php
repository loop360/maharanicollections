<?php
/**
 * Maharani Collections — Marketing & Automation Admin Panel
 * Manages WhatsApp notifications, Email/SMS campaigns, Abandoned cart recovery,
 * Loyalty & rewards, Referral programme, SEO settings, and Google Analytics (GA4).
 */

declare(strict_types=1);

session_start();

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/marketing.php';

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
$flash = '';
$flashType = 'ok';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        $flash = 'Invalid security token.';
        $flashType = 'err';
    } else {
        try {
            $action = (string)$_POST['action'];
            if ($action === 'save_settings') {
                $allowed = [
                    'ga4_measurement_id', 'seo_default_title', 'seo_default_description',
                    'seo_keywords', 'seo_og_image', 'whatsapp_number', 'whatsapp_greeting',
                    'whatsapp_enabled', 'instagram_url', 'youtube_url', 'abandoned_cart_delay_mins', 'abandoned_cart_discount_code',
                    'loyalty_points_per_dollar', 'loyalty_redeem_rate', 'referral_reward_usd',
                ];
                $toSave = [];
                foreach ($allowed as $key) {
                    if (array_key_exists($key, $_POST)) {
                        $toSave[$key] = $_POST[$key];
                    }
                }
                if (isset($_POST['group']) && $_POST['group'] === 'whatsapp' && !isset($_POST['whatsapp_enabled'])) {
                    $toSave['whatsapp_enabled'] = '0';
                }
                mc_save_settings($toSave);
                $flash = 'Settings saved successfully.';
            } elseif ($action === 'create_campaign') {
                mc_create_campaign($_POST);
                $flash = 'Campaign created.';
            } elseif ($action === 'mark_campaign') {
                mc_update_campaign_status((int)$_POST['campaign_id'], (string)$_POST['status']);
                $flash = 'Campaign status updated.';
            } elseif ($action === 'delete_campaign') {
                mc_delete_campaign((int)$_POST['campaign_id']);
                $flash = 'Campaign deleted.';
            }
        } catch (Throwable $e) {
            $flash = 'Error: ' . $e->getMessage();
            $flashType = 'err';
        }
    }
}

$settings = mc_get_settings();
$campaigns = mc_get_campaigns();
$abandoned = mc_get_abandoned_carts();
$loyalty = mc_get_loyalty_accounts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketing &amp; Automation — <?= e(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<header class="adm-topbar">
    <div class="adm-topbar__brand">
        <img src="../assets/images/logo-maharani.png" alt="<?= e(SITE_NAME) ?>">
        <strong>Marketing &amp; Automation</strong>
    </div>
    <div class="adm-topbar__actions">
        <a href="dashboard.php" class="adm-btn adm-btn--outline">Dashboard</a>
        <a href="products.php" class="adm-btn adm-btn--outline">Products &amp; Images</a>
        <a href="menus.php" class="adm-btn adm-btn--outline">Mega Menu Manager</a>
        <a href="../index.php" class="adm-btn adm-btn--outline">View Storefront ↗</a>
    </div>
</header>

<main class="adm-wrap">
    <div class="adm-header">
        <div>
            <h1>Marketing &amp; Automation Hub</h1>
            <p>Manage WhatsApp concierge notifications, Email/SMS campaigns, abandoned cart recovery, loyalty rewards, referrals, SEO metadata, and Google Analytics (GA4).</p>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="adm-alert adm-alert--<?= e($flashType) ?>"><?= e($flash) ?></div>
    <?php endif; ?>

    <div class="adm-grid">
        <!-- SEO Management & Google Analytics -->
        <section class="adm-card">
            <h2>SEO &amp; Google Analytics (GA4)</h2>
            <form method="post" class="adm-form-grid">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="save_settings">
                <label class="adm-field full">GA4 Measurement ID
                    <input type="text" name="ga4_measurement_id" value="<?= e($settings['ga4_measurement_id']) ?>" placeholder="G-XXXXXXXXXX">
                </label>
                <label class="adm-field full">Default SEO Title
                    <input type="text" name="seo_default_title" value="<?= e($settings['seo_default_title']) ?>">
                </label>
                <label class="adm-field full">Default Meta Description
                    <input type="text" name="seo_default_description" value="<?= e($settings['seo_default_description']) ?>">
                </label>
                <label class="adm-field full">Keywords (comma-separated)
                    <input type="text" name="seo_keywords" value="<?= e($settings['seo_keywords']) ?>">
                </label>
                <label class="adm-field full">Open Graph Image Path
                    <input type="text" name="seo_og_image" value="<?= e($settings['seo_og_image']) ?>">
                </label>
                <div class="full"><button type="submit" class="adm-btn">Save SEO &amp; Analytics</button></div>
            </form>
        </section>

        <!-- WhatsApp & Abandoned Cart Recovery -->
        <section class="adm-card">
            <h2>WhatsApp &amp; Abandoned Cart Recovery</h2>
            <form method="post" class="adm-form-grid">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="save_settings">
                <input type="hidden" name="group" value="whatsapp">
                <label class="adm-field">WhatsApp Number (digits w/ country code)
                    <input type="text" name="whatsapp_number" value="<?= e($settings['whatsapp_number']) ?>" placeholder="14695550194">
                </label>
                <label class="adm-check" style="align-self:end;padding-bottom:8px;">
                    <input type="checkbox" name="whatsapp_enabled" value="1" <?= ($settings['whatsapp_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
                    <span>Show Floating WhatsApp Button</span>
                </label>
                <label class="adm-field full">Default Greeting Message
                    <input type="text" name="whatsapp_greeting" value="<?= e($settings['whatsapp_greeting']) ?>">
                </label>
                <label class="adm-field">Instagram URL
                    <input type="url" name="instagram_url" value="<?= e($settings['instagram_url']) ?>" placeholder="https://www.instagram.com/...">
                </label>
                <label class="adm-field">YouTube URL
                    <input type="url" name="youtube_url" value="<?= e($settings['youtube_url']) ?>" placeholder="https://www.youtube.com/...">
                </label>
                <label class="adm-field">Cart Recovery Delay (minutes)
                    <input type="number" name="abandoned_cart_delay_mins" value="<?= e($settings['abandoned_cart_delay_mins']) ?>">
                </label>
                <label class="adm-field">Recovery Discount Code
                    <input type="text" name="abandoned_cart_discount_code" value="<?= e($settings['abandoned_cart_discount_code']) ?>">
                </label>
                <div class="full"><button type="submit" class="adm-btn">Save Automation Settings</button></div>
            </form>
            <p class="adm-note">Test link: <a href="<?= e(mc_whatsapp_url($settings)) ?>" target="_blank" rel="noopener">Open WhatsApp Chat ↗</a></p>
        </section>
    </div>

    <!-- Email / SMS / WhatsApp Campaigns -->
    <section class="adm-card">
        <h2>Email, SMS &amp; WhatsApp Campaigns</h2>
        <form method="post" class="adm-form-grid" style="margin-bottom:18px;padding-bottom:16px;border-bottom:1px solid #e5ddd1;">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="action" value="create_campaign">
            <label class="adm-field">Channel
                <select name="channel">
                    <option value="email">Email</option>
                    <option value="sms">SMS</option>
                    <option value="whatsapp">WhatsApp</option>
                </select>
            </label>
            <label class="adm-field">Audience
                <select name="audience">
                    <option value="all">All Subscribers</option>
                    <option value="bridal">Bridal Leads</option>
                    <option value="vip">VIP / Loyalty Gold &amp; Royal</option>
                    <option value="abandoned">Abandoned Carts</option>
                </select>
            </label>
            <label class="adm-field">Campaign Name
                <input type="text" name="name" required placeholder="e.g. Diwali Flash Sale">
            </label>
            <label class="adm-field">Subject / Headline
                <input type="text" name="subject" placeholder="Limited-time festive edit">
            </label>
            <label class="adm-field full">Message Body
                <input type="text" name="message" required placeholder="Enter campaign copy...">
            </label>
            <label class="adm-field">Schedule (optional)
                <input type="text" name="scheduled_at" placeholder="YYYY-MM-DD HH:MM">
            </label>
            <div style="align-self:end;">
                <button type="submit" class="adm-btn" style="width:100%;">Create Campaign</button>
            </div>
        </form>

        <?php foreach ($campaigns as $c): ?>
            <div class="adm-fp-row">
                <div>
                    <strong style="font-size:0.86rem;"><?= e($c['name']) ?></strong>
                    <span style="font-size:0.72rem;color:#5a1322;font-weight:700;text-transform:uppercase;margin-left:6px;"><?= e($c['channel']) ?></span>
                    <div style="font-size:0.78rem;color:#665d58;">
                        Audience: <?= e($c['audience']) ?> · Status: <strong><?= e($c['status']) ?></strong>
                        <?= $c['scheduled_at'] ? ' · ' . e($c['scheduled_at']) : '' ?>
                    </div>
                </div>
                <div style="display:flex;gap:6px;">
                    <?php if ($c['status'] !== 'sent'): ?>
                        <form method="post">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="action" value="mark_campaign">
                            <input type="hidden" name="campaign_id" value="<?= (int)$c['id'] ?>">
                            <input type="hidden" name="status" value="sent">
                            <button type="submit" class="adm-btn adm-btn--sm">Mark Sent</button>
                        </form>
                    <?php endif; ?>
                    <form method="post">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="delete_campaign">
                        <input type="hidden" name="campaign_id" value="<?= (int)$c['id'] ?>">
                        <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <div class="adm-grid">
        <!-- Loyalty & Referral Settings -->
        <section class="adm-card">
            <h2>Loyalty, Rewards &amp; Referral Programme</h2>
            <form method="post" class="adm-form-grid">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="save_settings">
                <label class="adm-field">Points Earned per $1
                    <input type="number" name="loyalty_points_per_dollar" value="<?= e($settings['loyalty_points_per_dollar']) ?>">
                </label>
                <label class="adm-field">Points per $1 Reward
                    <input type="number" name="loyalty_redeem_rate" value="<?= e($settings['loyalty_redeem_rate']) ?>">
                </label>
                <label class="adm-field full">Referral Bonus (USD each for friend &amp; referrer)
                    <input type="number" name="referral_reward_usd" value="<?= e($settings['referral_reward_usd']) ?>">
                </label>
                <div class="full"><button type="submit" class="adm-btn">Save Loyalty &amp; Referral Rules</button></div>
            </form>
        </section>

        <!-- Loyalty Accounts Overview -->
        <section class="adm-card">
            <h2>Loyalty &amp; Referral Members</h2>
            <?php foreach ($loyalty as $acct): ?>
                <div class="adm-fp-row">
                    <div>
                        <strong style="font-size:0.84rem;"><?= e($acct['customer_name']) ?> (<?= e($acct['tier']) ?>)</strong>
                        <div style="font-size:0.75rem;color:#665d58;">
                            <?= e($acct['email']) ?> · Code: <code><?= e($acct['referral_code']) ?></code> · <?= (int)$acct['referrals_count'] ?> referrals
                        </div>
                    </div>
                    <strong style="color:#5a1322;font-size:0.84rem;"><?= number_format((int)$acct['points_balance']) ?> pts</strong>
                </div>
            <?php endforeach; ?>
            <p class="adm-note">Abandoned carts queued: <strong><?= count($abandoned) ?></strong></p>
        </section>
    </div>
</main>
</body>
</html>

-- Maharani Collections — Marketing & Automation Schema (SQLite)

CREATE TABLE IF NOT EXISTS site_settings (
    setting_key TEXT PRIMARY KEY,
    setting_value TEXT NOT NULL DEFAULT '',
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS marketing_campaigns (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    channel TEXT NOT NULL DEFAULT 'email',       -- 'email', 'sms', 'whatsapp'
    name TEXT NOT NULL,
    subject TEXT NOT NULL DEFAULT '',
    message TEXT NOT NULL DEFAULT '',
    audience TEXT NOT NULL DEFAULT 'all',        -- 'all', 'bridal', 'vip', 'abandoned'
    status TEXT NOT NULL DEFAULT 'draft',        -- 'draft', 'scheduled', 'sent'
    scheduled_at TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS abandoned_carts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_name TEXT NOT NULL DEFAULT '',
    customer_email TEXT NOT NULL DEFAULT '',
    customer_phone TEXT NOT NULL DEFAULT '',
    items_json TEXT NOT NULL DEFAULT '[]',
    subtotal_usd REAL NOT NULL DEFAULT 0,
    status TEXT NOT NULL DEFAULT 'open',         -- 'open', 'reminded', 'recovered'
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS loyalty_accounts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    customer_name TEXT NOT NULL DEFAULT '',
    points_balance INTEGER NOT NULL DEFAULT 0,
    tier TEXT NOT NULL DEFAULT 'Silver',         -- 'Silver', 'Gold', 'Royal'
    referral_code TEXT NOT NULL UNIQUE,
    referrals_count INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

INSERT OR IGNORE INTO site_settings (setting_key, setting_value) VALUES
('ga4_measurement_id', ''),
('seo_default_title', 'Maharani Collections — Heirloom Indian Couture & Modern Ethnic Wear'),
('seo_default_description', 'Discover GI-certified Kanjivaram & Banarasi sarees, bridal lehengas, Anarkali suits, Indo-Western couture, and Kundan jewellery shipped express from the USA.'),
('seo_keywords', 'Indian couture, Kanjivaram sarees, Banarasi sarees, bridal lehengas, Anarkali suits, Navratri chaniya choli, Indo-Western gowns'),
('seo_og_image', 'assets/images/hero-bridal.jpg'),
('whatsapp_number', '14695550194'),
('whatsapp_greeting', 'Namaste! I would like styling or order assistance from Maharani Collections.'),
('whatsapp_enabled', '1'),
('instagram_url', 'https://www.instagram.com/maharanicollections/'),
('youtube_url', 'https://www.youtube.com/@maharanicollections'),
('abandoned_cart_delay_mins', '60'),
('abandoned_cart_discount_code', 'COMEBACK10'),
('loyalty_points_per_dollar', '5'),
('loyalty_redeem_rate', '100'),
('referral_reward_usd', '25');

INSERT OR IGNORE INTO marketing_campaigns (id, channel, name, subject, message, audience, status, scheduled_at) VALUES
(1, 'email',    'Navratri 2026 Early Access',   'Nine Nights of Radiance — Early Access', 'Explore mirror-work chaniya cholis and ready-to-ship festive edits with complimentary US express shipping.', 'all',       'scheduled', '2026-10-01 09:00'),
(2, 'whatsapp', 'Bridal Stylist Concierge',     'Book Your Video Fitting',                'Namaste! Book a complimentary 20-minute bridal video sizing consultation with our senior stylists.',          'bridal',    'draft',     ''),
(3, 'sms',      'Abandoned Cart Gentle Nudge',  'Your bag is waiting',                    'Still thinking about your Maharani piece? Use code COMEBACK10 for 10% off within the next 24 hours.',         'abandoned', 'sent',      '2026-12-18 10:00');

INSERT OR IGNORE INTO loyalty_accounts (email, customer_name, points_balance, tier, referral_code, referrals_count) VALUES
('ananya@example.com', 'Ananya R.', 2450, 'Gold',   'MAH-ANANYA25', 3),
('priya@example.com',  'Priya M.',  5100, 'Royal',  'MAH-PRIYA25',  6),
('meera@example.com',  'Meera K.',   950, 'Silver', 'MAH-MEERA25',  1);

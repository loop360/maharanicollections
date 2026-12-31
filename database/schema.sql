-- Maharani Collections — Women Navigation & Category Schema (SQLite)
-- Standard relational model; use database/schema-mysql.sql for MySQL / MariaDB (XAMPP).

CREATE TABLE IF NOT EXISTS nav_groups (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    menu_slug TEXT NOT NULL DEFAULT 'women',
    slug TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    url TEXT NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    group_type TEXT NOT NULL DEFAULT 'category', -- 'category' or 'collection'
    column_index INTEGER NOT NULL DEFAULT 1,
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS nav_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    group_slug TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    url TEXT NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    filter_type TEXT NOT NULL DEFAULT '',  -- 'subcategory', 'category', 'collection', 'occasion', 'color', 'fabric', 'max_price', 'sale', 'browse', 'tag'
    filter_value TEXT NOT NULL DEFAULT '',
    badge TEXT NOT NULL DEFAULT '',        -- optional: 'sale', 'new', 'hot'
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (group_slug) REFERENCES nav_groups (slug) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_nav_groups_menu_order ON nav_groups (menu_slug, is_active, sort_order);
CREATE INDEX IF NOT EXISTS idx_nav_items_group_order ON nav_items (group_slug, is_active, sort_order);

-- Advanced Mega Menu Schema (SQLite)
CREATE TABLE IF NOT EXISTS mega_menus (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug TEXT NOT NULL UNIQUE,
    label TEXT NOT NULL,
    url TEXT NOT NULL,
    promo_eyebrow TEXT NOT NULL DEFAULT '',
    promo_title TEXT NOT NULL DEFAULT '',
    promo_sub TEXT NOT NULL DEFAULT '',
    promo_cta_label TEXT NOT NULL DEFAULT 'Explore Edit',
    promo_cta_url TEXT NOT NULL DEFAULT 'collection.php',
    promo_image TEXT NOT NULL DEFAULT 'assets/images/hero-bridal.jpg',
    promo_badge TEXT NOT NULL DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_active INTEGER NOT NULL DEFAULT 1,
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS mega_menu_sections (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    menu_slug TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    section_type TEXT NOT NULL DEFAULT 'list', -- 'category-images', 'list', 'swatches', 'chips', 'collections'
    column_index INTEGER NOT NULL DEFAULT 1,
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_active INTEGER NOT NULL DEFAULT 1,
    FOREIGN KEY (menu_slug) REFERENCES mega_menus (slug) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS mega_menu_links (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    section_slug TEXT NOT NULL,
    label TEXT NOT NULL,
    url TEXT NOT NULL,
    image TEXT NOT NULL DEFAULT '',
    color_hex TEXT NOT NULL DEFAULT '',
    badge TEXT NOT NULL DEFAULT '',            -- optional: 'new', 'hot', 'sale', 'value'
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_active INTEGER NOT NULL DEFAULT 1,
    FOREIGN KEY (section_slug) REFERENCES mega_menu_sections (slug) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS mega_menu_products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    menu_slug TEXT NOT NULL,
    product_id TEXT NOT NULL,
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_active INTEGER NOT NULL DEFAULT 1,
    UNIQUE (menu_slug, product_id),
    FOREIGN KEY (menu_slug) REFERENCES mega_menus (slug) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_mega_sections_menu ON mega_menu_sections (menu_slug, is_active, sort_order);
CREATE INDEX IF NOT EXISTS idx_mega_links_section ON mega_menu_links (section_slug, is_active, sort_order);
CREATE INDEX IF NOT EXISTS idx_mega_products_menu ON mega_menu_products (menu_slug, is_active, sort_order);

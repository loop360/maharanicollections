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

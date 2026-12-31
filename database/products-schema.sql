-- Maharani Collections — Complete Product, Media & Audit Log Schema (SQLite)
-- Works alongside database/schema.sql, database/mega-menu-seed.sql, and database/ecommerce-schema.sql.

CREATE TABLE IF NOT EXISTS media_files (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    path TEXT NOT NULL UNIQUE,
    original_name TEXT NOT NULL DEFAULT '',
    mime_type TEXT NOT NULL DEFAULT '',
    file_size INTEGER NOT NULL DEFAULT 0,
    width INTEGER NOT NULL DEFAULT 0,
    height INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS admin_products (
    id TEXT PRIMARY KEY,
    sku TEXT NOT NULL UNIQUE,
    barcode TEXT NOT NULL DEFAULT '',
    name TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    category TEXT NOT NULL DEFAULT 'sarees',
    subcategory TEXT NOT NULL DEFAULT '',
    category_label TEXT NOT NULL DEFAULT 'Sarees',
    brand TEXT NOT NULL DEFAULT 'Maharani Collections',
    short_description TEXT NOT NULL DEFAULT '',
    description TEXT NOT NULL DEFAULT '',
    regular_price REAL NOT NULL DEFAULT 0,
    sale_price REAL,
    cost_price REAL,
    currency TEXT NOT NULL DEFAULT 'USD',
    tax_class TEXT NOT NULL DEFAULT 'standard',
    tax_rate REAL NOT NULL DEFAULT 0,
    stock_qty INTEGER NOT NULL DEFAULT 10,
    stock_status TEXT NOT NULL DEFAULT 'in_stock', -- 'in_stock', 'low_stock', 'out_of_stock', 'made_to_order'
    sizes_json TEXT NOT NULL DEFAULT '[]',
    colors_json TEXT NOT NULL DEFAULT '[]',
    color_hex TEXT NOT NULL DEFAULT '#7C1D28',
    fabric TEXT NOT NULL DEFAULT '',
    material TEXT NOT NULL DEFAULT '',
    occasion TEXT NOT NULL DEFAULT 'Festive',
    collection_slug TEXT NOT NULL DEFAULT '',
    tags_json TEXT NOT NULL DEFAULT '[]',
    weight_grams REAL,
    dimensions TEXT NOT NULL DEFAULT '',
    specific_attrs_json TEXT NOT NULL DEFAULT '{}',
    seo_title TEXT NOT NULL DEFAULT '',
    seo_description TEXT NOT NULL DEFAULT '',
    badge TEXT NOT NULL DEFAULT '',
    is_featured INTEGER NOT NULL DEFAULT 0,
    is_bestseller INTEGER NOT NULL DEFAULT 0,
    is_new INTEGER NOT NULL DEFAULT 0,
    is_on_sale INTEGER NOT NULL DEFAULT 0,
    rating REAL NOT NULL DEFAULT 4.8,
    reviews_count INTEGER NOT NULL DEFAULT 0,
    dispatch_text TEXT NOT NULL DEFAULT 'Ships in 3–5 business days',
    status TEXT NOT NULL DEFAULT 'published', -- 'published', 'draft', 'archived'
    deleted_at TEXT,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS admin_product_images (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id TEXT NOT NULL,
    media_id INTEGER,
    url TEXT NOT NULL,
    alt_text TEXT NOT NULL DEFAULT '',
    caption TEXT NOT NULL DEFAULT '',
    is_primary INTEGER NOT NULL DEFAULT 0,
    sort_order INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (product_id) REFERENCES admin_products (id) ON DELETE CASCADE,
    FOREIGN KEY (media_id) REFERENCES media_files (id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS admin_product_videos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id TEXT NOT NULL,
    url TEXT NOT NULL,
    title TEXT NOT NULL DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (product_id) REFERENCES admin_products (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS admin_activity_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    actor TEXT NOT NULL DEFAULT 'admin',
    role TEXT NOT NULL DEFAULT 'super_admin',
    action TEXT NOT NULL,
    entity_type TEXT NOT NULL DEFAULT 'product',
    entity_id TEXT NOT NULL DEFAULT '',
    summary TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX IF NOT EXISTS idx_admin_products_status ON admin_products (status, deleted_at);
CREATE INDEX IF NOT EXISTS idx_admin_products_cat ON admin_products (category, subcategory);
CREATE INDEX IF NOT EXISTS idx_admin_product_images_pid ON admin_product_images (product_id, sort_order);
CREATE INDEX IF NOT EXISTS idx_admin_product_videos_pid ON admin_product_videos (product_id, sort_order);
CREATE INDEX IF NOT EXISTS idx_admin_activity_logs_created ON admin_activity_logs (created_at);

-- Maharani Collections — Women Navigation & Category Schema (MySQL / MariaDB for XAMPP)
-- Import this file first, then import database/seed.sql (replace OR IGNORE with IGNORE if desired).

CREATE TABLE IF NOT EXISTS nav_groups (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    menu_slug VARCHAR(64) NOT NULL DEFAULT 'women',
    slug VARCHAR(100) NOT NULL,
    name VARCHAR(150) NOT NULL,
    url VARCHAR(255) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    group_type ENUM('category', 'collection') NOT NULL DEFAULT 'category',
    column_index TINYINT UNSIGNED NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_nav_groups_slug (slug),
    KEY idx_nav_groups_menu_order (menu_slug, is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS nav_items (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    group_slug VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    name VARCHAR(160) NOT NULL,
    url VARCHAR(255) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    filter_type VARCHAR(40) NOT NULL DEFAULT '',
    filter_value VARCHAR(120) NOT NULL DEFAULT '',
    badge VARCHAR(32) NOT NULL DEFAULT '',
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_nav_items_slug (slug),
    KEY idx_nav_items_group_order (group_slug, is_active, sort_order),
    CONSTRAINT fk_nav_items_group FOREIGN KEY (group_slug) REFERENCES nav_groups (slug) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Advanced Mega Menu Schema (MySQL / MariaDB for XAMPP)
CREATE TABLE IF NOT EXISTS mega_menus (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug VARCHAR(64) NOT NULL,
    label VARCHAR(80) NOT NULL,
    url VARCHAR(255) NOT NULL,
    promo_eyebrow VARCHAR(120) NOT NULL DEFAULT '',
    promo_title VARCHAR(180) NOT NULL DEFAULT '',
    promo_sub VARCHAR(300) NOT NULL DEFAULT '',
    promo_cta_label VARCHAR(80) NOT NULL DEFAULT 'Explore Edit',
    promo_cta_url VARCHAR(255) NOT NULL DEFAULT 'collection.php',
    promo_image VARCHAR(255) NOT NULL DEFAULT 'assets/images/hero-bridal.jpg',
    promo_badge VARCHAR(40) NOT NULL DEFAULT '',
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_mega_menus_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS mega_menu_sections (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    menu_slug VARCHAR(64) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    name VARCHAR(120) NOT NULL,
    section_type ENUM('category-images', 'list', 'swatches', 'chips', 'collections') NOT NULL DEFAULT 'list',
    column_index TINYINT UNSIGNED NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uq_mega_sections_slug (slug),
    KEY idx_mega_sections_menu (menu_slug, is_active, sort_order),
    CONSTRAINT fk_mega_sections_menu FOREIGN KEY (menu_slug) REFERENCES mega_menus (slug) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS mega_menu_links (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    section_slug VARCHAR(100) NOT NULL,
    label VARCHAR(160) NOT NULL,
    url VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT '',
    color_hex VARCHAR(16) NOT NULL DEFAULT '',
    badge VARCHAR(32) NOT NULL DEFAULT '',
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    KEY idx_mega_links_section (section_slug, is_active, sort_order),
    CONSTRAINT fk_mega_links_section FOREIGN KEY (section_slug) REFERENCES mega_menu_sections (slug) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS mega_menu_products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    menu_slug VARCHAR(64) NOT NULL,
    product_id VARCHAR(64) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uq_mega_products_menu_prod (menu_slug, product_id),
    KEY idx_mega_products_menu (menu_slug, is_active, sort_order),
    CONSTRAINT fk_mega_products_menu FOREIGN KEY (menu_slug) REFERENCES mega_menus (slug) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

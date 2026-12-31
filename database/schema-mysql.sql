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

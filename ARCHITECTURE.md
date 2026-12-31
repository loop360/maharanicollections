# Maharani Collections — Project Architecture

This document outlines the **Frontend**, **Backend**, and **Database** structure of the Maharani Collections project (`c:\xampp\htdocs\maharanicollections`).

---

## 1. Frontend Structure (Storefront & UI Assets)

```text
maharanicollections/
├── index.php                       # Homepage (hero slider, categories, featured edits, testimonials)
├── collection.php                  # Collection & category listing page (filters, sorting, pagination)
├── product.php                     # Product detail page (gallery, variants, reviews, cross-sell)
│
├── includes/                       # Shared frontend layout & UI components
│   ├── header.php                  # HTML <head> (SEO, OG, JSON-LD, GA4), announcement bar, mega menu, mobile drawer
│   ├── footer.php                  # Trust strip, footer links, social icons (WhatsApp, Instagram, YouTube), floating bar
│   ├── components.php              # Reusable product card & section header renderers
│   └── modals.php                  # Cart drawer, wishlist drawer, quick-view, search, store finder, size guide
│
├── assets/
│   ├── css/
│   │   ├── style.css               # Storefront design system, responsive mega menu, product cards, filters, social bar
│   │   └── admin.css               # Admin panel styles (dashboard, menus, products, marketing)
│   ├── js/
│   │   └── app.js                  # Mega menu tabs, multi-facet filters, sorting, pagination, cart, wishlist, gallery
│   └── images/
│       ├── logo-maharani.png       # Brand logo
│       ├── hero-bridal.jpg
│       ├── editorial-craft.jpg
│       ├── prod-saree-kanjivaram.jpg
│       ├── prod-indowestern.jpg
│       ├── prod-jewellery.jpg
│       └── prod-mens.jpg
│
└── dist/                           # Generated static build for GitHub Pages (gitignored)
    ├── index.html
    ├── collection.html
    ├── product.html
    ├── product-*.html              # One static page per product
    ├── .nojekyll
    └── assets/                     # Copied CSS, JS (rewritten links), and images
```

---

## 2. Backend Structure (Admin, Repositories, Scripts & CI/CD)

```text
maharanicollections/
├── includes/                       # Core PHP backend config & PDO repositories
│   ├── config.php                  # Site constants, dynamic base_url(), escaping, currency formatting
│   ├── db.php                      # PDO connection (SQLite default, MySQL via MC_DB_DRIVER=mysql) & mega menu CRUD
│   ├── data.php                    # Catalog bootstrap, nav index, derived embroidery/discount/stitching fields
│   ├── product-repo.php            # Product CRUD, multi-image/video upload, soft delete/restore, audit logs
│   └── marketing.php               # Site settings, SEO, GA4, WhatsApp links, campaigns, abandoned carts, loyalty
│
├── admin/                          # Dynamic PHP admin panel (runs on XAMPP / PHP hosts)
│   ├── index.php                   # Redirects to mega menu manager / admin entry
│   ├── dashboard.php               # Store overview, Under $99 rules, RBAC roles, active coupons
│   ├── products.php                # Complete Product & Image Manager (CRUD, drag-drop images, bulk ops, CSV)
│   ├── menus.php                   # Dynamic Mega Menu manager (sections, links, swatches, promo banners, featured)
│   └── marketing.php               # WhatsApp, Instagram, YouTube, Email/SMS campaigns, loyalty, SEO, GA4
│
├── uploads/                        # Runtime uploaded media (created automatically on first upload)
│   └── products/                   # Validated JPEG/PNG/WebP/AVIF product images (ref-counted cleanup)
│
├── scripts/
│   ├── seed-db.php                 # Rebuilds and seeds database/maharani.sqlite
│   └── build-static.php            # Exports PHP storefront into dist/ for GitHub Pages
│
└── .github/
    └── workflows/
        └── deploy-pages.yml        # GitHub Actions: sets up PHP 8.2 + SQLite, builds dist/, deploys to Pages
```

---

## 3. Database Structure

SQLite (`database/maharani.sqlite`, gitignored) is auto-initialized on first request. MySQL/MariaDB schemas are also provided for XAMPP.

```text
database/
├── schema.sql                      # SQLite schema: nav_groups, nav_items, mega_menus*
├── schema-mysql.sql                # MySQL/MariaDB equivalent for XAMPP phpMyAdmin
├── seed.sql                        # Women navigation seed (8 groups, 60 items)
├── mega-menu-seed.sql              # Advanced mega menu seed (Women, Men, Luxe, Bridal, Jewellery, Bags)
├── products-schema.sql             # admin_products, admin_product_images, admin_product_videos, media_files, audit logs
├── marketing-schema.sql            # site_settings, marketing_campaigns, abandoned_carts, loyalty_accounts
├── ecommerce-schema.sql            # Full normalized commerce schema (40+ tables, RBAC, Jewellery, Bags, cross-sell)
└── maharani.sqlite                 # Generated local SQLite database file (gitignored)
```

### Tables by Domain

| Domain | Tables |
| :--- | :--- |
| **Navigation & Mega Menu** | `nav_groups`, `nav_items`, `mega_menus`, `mega_menu_sections`, `mega_menu_links`, `mega_menu_products` |
| **Product & Media Manager** | `admin_products`, `admin_product_images`, `admin_product_videos`, `media_files`, `admin_activity_logs` |
| **Normalized Catalogue** | `categories`, `category_translations`, `category_attributes`, `products`, `product_categories`, `product_variants`, `product_images`, `product_videos`, `product_attributes`, `product_attribute_values` |
| **Jewellery & Bags** | `jewellery_attributes`, `jewellery_product_details`, `bag_attributes`, `bag_product_details` |
| **Collections & Cross-Sell** | `collections`, `product_collections`, `collection_products`, `product_accessories`, `product_recommendations` |
| **Inventory & Pricing** | `inventory`, `currencies`, `prices` |
| **Customers & Carts** | `customers`, `addresses`, `wishlists`, `wishlist_items`, `carts`, `cart_items` |
| **Orders & Fulfilment** | `orders`, `order_items`, `payments`, `shipments`, `coupons`, `returns`, `refunds` |
| **Bridal & Tailoring** | `measurements`, `tailoring_requests`, `bridal_appointments`, `appointment_notes` |
| **Marketing & Content** | `site_settings`, `marketing_campaigns`, `abandoned_carts`, `loyalty_accounts`, `banners`, `testimonials`, `reviews`, `newsletter_subscribers`, `support_tickets` |
| **RBAC & Auditing** | `admin_roles`, `admin_users`, `audit_logs`, `admin_activity_logs` |

### Switching to MySQL (XAMPP)

Set these environment variables before running under Apache/PHP:

```text
MC_DB_DRIVER=mysql
MC_DB_HOST=127.0.0.1
MC_DB_PORT=3306
MC_DB_NAME=maharanicollections
MC_DB_USER=root
MC_DB_PASS=
```

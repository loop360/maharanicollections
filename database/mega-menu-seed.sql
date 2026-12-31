-- Maharani Collections — Advanced Mega Menu Seed (SQLite)
-- Organizes menus into: Category, Style, Fabric, Occasion, Colour, Shopper, Price range, Featured collections
-- Includes category images, promotional banners, and featured products.

INSERT OR IGNORE INTO mega_menus (slug, label, url, promo_eyebrow, promo_title, promo_sub, promo_cta_label, promo_cta_url, promo_image, promo_badge, sort_order, is_active) VALUES
('women',  'WOMEN',  'collection.php',                    'Festive & Bridal 2026', 'Timeless Weaves, Modern Grace',   'Express US dispatch on Ready-to-Ship sarees, Anarkalis, and mirror-work edits.',  'Shop Women’s Edit', 'collection.php',                   'assets/images/prod-saree-kanjivaram.jpg', 'New Season', 1, 1),
('men',    'MEN',    'collection.php?category=mens',      'Groomsmen & Hosts',     'Regal Ivory & Raw Silk',          'Tailored Nehru jackets, kurtas, and festive sets crafted for sangeet nights.',    'Shop Menswear',     'collection.php?category=mens',     'assets/images/prod-mens.jpg',             '48h Ship',   2, 1),
('luxe',   'LUXE',   'collection.php?collection=aara',    'The AARA Capsule',      'Luminous Tissue & Cape Couture',  'Pre-draped sarees, scalloped organzas, and hand-beaded cocktail silhouettes.',    'Explore AARA Luxe', 'collection.php?collection=aara',   'assets/images/prod-indowestern.jpg',      'Signature',  3, 1),
('bridal', 'BRIDAL', 'collection.php?collection=bridal',  'Royal Bridal Atelier',  'Heirloom Zardozi & Velvet',       'Complimentary video sizing consultation with our senior bridal stylists.',        'Explore Bridal',    'collection.php?collection=bridal', 'assets/images/hero-bridal.jpg',           'Heirloom',   4, 1),
('jewellery', 'JEWELLERY', 'collection.php?category=jewellery', 'Heirloom Jewels', 'Kundan, Polki & Temple Sets', 'Hand-set bridal chokers, jhumkas, and festive pieces starting under $99.', 'Shop Jewellery', 'collection.php?category=jewellery', 'assets/images/prod-jewellery.jpg', 'Under $99', 5, 1),
('bags',      'BAGS',      'collection.php?category=bags',      'Artisan Accessories', 'Bridal Clutches & Potlis', 'Hand-embroidered potli bags, box clutches, and evening bags for every look.', 'Shop Bags', 'collection.php?category=bags', 'assets/images/prod-jewellery.jpg', 'Trending', 6, 1);

-- WOMEN: 8 organized sections
INSERT OR IGNORE INTO mega_menu_sections (menu_slug, slug, name, section_type, column_index, sort_order, is_active) VALUES
('women', 'women-category',             'Category',             'category-images', 0, 1, 1),
('women', 'women-style',                'Style',                'list',            1, 2, 1),
('women', 'women-fabric',               'Fabric',               'list',            2, 3, 1),
('women', 'women-occasion',             'Occasion',             'list',            3, 4, 1),
('women', 'women-colour',               'Colour',               'swatches',        3, 5, 1),
('women', 'women-shopper',              'Shopper',              'chips',           4, 6, 1),
('women', 'women-price-range',          'Price Range',          'list',            4, 7, 1),
('women', 'women-featured-collections', 'Featured Collections', 'collections',     2, 8, 1);

-- WOMEN > Category (with category images)
INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('women-category', 'Sarees',                  'collection.php?category=sarees',                  'assets/images/prod-saree-kanjivaram.jpg', '', '', 1, 1),
('women-category', 'Lehengas',                'collection.php?category=lehengas',                'assets/images/hero-bridal.jpg',           '', '', 2, 1),
('women-category', 'Salwar Kameez',           'collection.php?category=salwar-suits',            'assets/images/prod-saree-kanjivaram.jpg', '', '', 3, 1),
('women-category', 'Indo-Western',            'collection.php?category=indo-western',            'assets/images/prod-indowestern.jpg',      '', '', 4, 1),
('women-category', 'Navratri Chaniya Cholis', 'collection.php?category=navratri-chaniya-cholis', 'assets/images/prod-saree-kanjivaram.jpg', '', 'hot', 5, 1),
('women-category', 'Blouses',                 'collection.php?category=blouses',                 'assets/images/hero-bridal.jpg',           '', '', 6, 1),
('women-category', 'Dupattas',                'collection.php?category=dupattas',                'assets/images/editorial-craft.jpg',       '', '', 7, 1),
('women-category', 'Jewellery & Potlis',      'collection.php?category=accessories',             'assets/images/prod-jewellery.jpg',        '', '', 8, 1);

-- WOMEN > Style
INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('women-style', 'Anarkali Suits',     'collection.php?category=salwar-suits&subcategory=anarkali-suits', '', '', '', 1, 1),
('women-style', 'Sharara Suits',      'collection.php?category=salwar-suits&subcategory=sharara-suits',  '', '', '', 2, 1),
('women-style', 'Palazzo Suits',      'collection.php?category=salwar-suits&subcategory=palazzo-suits',  '', '', '', 3, 1),
('women-style', 'Simple Kurta Sets',  'collection.php?category=salwar-suits&subcategory=simple-kurta-sets', '', '', '', 4, 1),
('women-style', 'Chikankari Suits',   'collection.php?category=salwar-suits&subcategory=chikankari-suits','', '', '', 5, 1),
('women-style', 'Pakistani Suits',    'collection.php?category=salwar-suits&subcategory=pakistani-suits','', '', '', 6, 1),
('women-style', 'Pre-Draped Sarees',  'collection.php?category=sarees&subcategory=pre-draped-sarees',    '', '', 'new', 7, 1),
('women-style', 'Cape Gowns',         'collection.php?category=indo-western&subcategory=cape-gowns',     '', '', '', 8, 1),
('women-style', 'Co-Ord Sets',        'collection.php?category=cord-sets&subcategory=co-ord-sets',       '', '', '', 9, 1),
('women-style', 'Mirror Work',        'collection.php?category=navratri-chaniya-cholis&subcategory=mirror-work', '', '', '', 10, 1);

-- WOMEN > Fabric
INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('women-fabric', 'Kanjivaram Silk', 'collection.php?fabric=Kanjivaram+Silk', '', '', '', 1, 1),
('women-fabric', 'Banarasi Silk',   'collection.php?fabric=Banarasi+Silk',   '', '', '', 2, 1),
('women-fabric', 'Tissue Silk',     'collection.php?fabric=Tissue+Silk',     '', '', '', 3, 1),
('women-fabric', 'Chanderi Silk',   'collection.php?fabric=Chanderi+Silk',   '', '', '', 4, 1),
('women-fabric', 'Micro Velvet',    'collection.php?fabric=Micro+Velvet',    '', '', '', 5, 1),
('women-fabric', 'Georgette',       'collection.php?fabric=Georgette',       '', '', '', 6, 1),
('women-fabric', 'Raw Silk',        'collection.php?fabric=Raw+Silk',        '', '', '', 7, 1),
('women-fabric', 'Organza',         'collection.php?category=sarees&subcategory=organza-sarees', '', '', '', 8, 1);

-- WOMEN > Occasion
INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('women-occasion', 'Bridal',            'collection.php?occasion=Bridal',    '', '', '', 1, 1),
('women-occasion', 'Reception',         'collection.php?occasion=Reception', '', '', '', 2, 1),
('women-occasion', 'Sangeet & Mehendi', 'collection.php?occasion=Sangeet',   '', '', '', 3, 1),
('women-occasion', 'Festive & Diwali',  'collection.php?occasion=Festive',   '', '', '', 4, 1),
('women-occasion', 'Garba & Navratri',  'collection.php?collection=navaratri','', '', 'hot', 5, 1),
('women-occasion', 'Cocktail & Party',  'collection.php?category=indo-western','', '', '', 6, 1);

-- WOMEN > Colour (with swatch dots)
INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('women-colour', 'Crimson Red',    'collection.php?color=Crimson+Red',    '', '#7C1D28', '', 1, 1),
('women-colour', 'Deep Maroon',    'collection.php?color=Deep+Maroon',    '', '#4E111E', '', 2, 1),
('women-colour', 'Emerald Green',  'collection.php?color=Emerald+Green',  '', '#144434', '', 3, 1),
('women-colour', 'Ivory Gold',     'collection.php?color=Ivory+Gold',     '', '#DFD3BA', '', 4, 1),
('women-colour', 'Burgundy',       'collection.php?color=Burgundy',       '', '#5E1422', '', 5, 1),
('women-colour', 'Champagne Rose', 'collection.php?color=Champagne+Rose', '', '#C99A8E', '', 6, 1),
('women-colour', 'Mustard Gold',   'collection.php?color=Mustard+Gold',   '', '#B9852E', '', 7, 1),
('women-colour', 'Ruby & Teal',    'collection.php?color=Ruby+%26+Teal',  '', '#8E1E3A', '', 8, 1);

-- WOMEN > Shopper
INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('women-shopper', 'Bride',          'collection.php?shopper=bride',         '', '', '', 1, 1),
('women-shopper', 'Bridesmaid',     'collection.php?shopper=bridesmaid',    '', '', '', 2, 1),
('women-shopper', 'Wedding Guest',  'collection.php?shopper=wedding-guest', '', '', '', 3, 1),
('women-shopper', 'Festive Host',   'collection.php?shopper=festive-host',  '', '', '', 4, 1),
('women-shopper', 'Plus Size',      'collection.php?shopper=plus-size',     '', '', '', 5, 1),
('women-shopper', 'Teen & Junior',  'collection.php?shopper=teen-junior',   '', '', '', 6, 1);

-- WOMEN > Price Range
INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('women-price-range', 'Under $150',         'collection.php?max_price=150',              '', '', '', 1, 1),
('women-price-range', 'Under $199',         'collection.php?max_price=199',              '', '', 'value', 2, 1),
('women-price-range', 'Lehengas Under $199','collection.php?category=lehengas&max_price=199', '', '', 'value', 3, 1),
('women-price-range', '$200 – $350',        'collection.php?min_price=200&max_price=350','', '', '', 4, 1),
('women-price-range', '$350 – $500',        'collection.php?min_price=350&max_price=500','', '', '', 5, 1),
('women-price-range', 'Luxury ($500+)',     'collection.php?min_price=500',              '', '', '', 6, 1);

-- WOMEN > Featured Collections
INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('women-featured-collections', 'New Arrivals',        'collection.php?collection=new-arrivals', '', '', 'new',  1, 1),
('women-featured-collections', 'Bestsellers',         'collection.php?collection=bestsellers',  '', '', '',     2, 1),
('women-featured-collections', 'Ready to Ship',       'collection.php?tag=Ready+to+Ship',       '', '', 'hot',  3, 1),
('women-featured-collections', 'Wedding Collection',  'collection.php?collection=bridal',       '', '', '',     4, 1),
('women-featured-collections', 'Festive Collection',  'collection.php?occasion=Festive',        '', '', '',     5, 1),
('women-featured-collections', 'Luxury Collection',   'collection.php?collection=aara',         '', '', '',     6, 1),
('women-featured-collections', 'Navratri Specials',   'collection.php?collection=navaratri',    '', '', '',     7, 1),
('women-featured-collections', 'Sale & Discount',     'collection.php?sale=1',                  '', '', 'sale', 8, 1);

-- MEN Sections
INSERT OR IGNORE INTO mega_menu_sections (menu_slug, slug, name, section_type, column_index, sort_order, is_active) VALUES
('men', 'men-category',    'Category',             'category-images', 0, 1, 1),
('men', 'men-style',       'Style',                'list',            1, 2, 1),
('men', 'men-occasion',    'Occasion',             'list',            2, 3, 1);

INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('men-category', 'Sherwanis',    'collection.php?category=mens&subcategory=sherwanis',    'assets/images/prod-mens.jpg', '', '', 1, 1),
('men-category', 'Kurta Sets',   'collection.php?category=mens&subcategory=kurta-sets',   'assets/images/prod-mens.jpg', '', '', 2, 1),
('men-category', 'Indo-Western', 'collection.php?category=mens&subcategory=indo-western', 'assets/images/prod-mens.jpg', '', '', 3, 1),
('men-category', 'Bandhgalas',   'collection.php?category=mens&subcategory=bandhgalas',   'assets/images/prod-mens.jpg', '', '', 4, 1),
('men-category', 'Jackets',      'collection.php?category=mens&subcategory=jackets',      'assets/images/prod-mens.jpg', '', '', 5, 1),
('men-category', 'Tuxedos',      'collection.php?category=mens&subcategory=tuxedos',      'assets/images/prod-mens.jpg', '', '', 6, 1),
('men-category', 'Wedding Wear', 'collection.php?category=mens&subcategory=wedding-wear', 'assets/images/prod-mens.jpg', '', 'hot', 7, 1),
('men-style',    'Sherwanis',    'collection.php?category=mens&subcategory=sherwanis',    '', '', '', 1, 1),
('men-style',    'Kurta Sets',   'collection.php?category=mens&subcategory=kurta-sets',   '', '', '', 2, 1),
('men-style',    'Indo-Western', 'collection.php?category=mens&subcategory=indo-western', '', '', '', 3, 1),
('men-style',    'Bandhgalas',   'collection.php?category=mens&subcategory=bandhgalas',   '', '', '', 4, 1),
('men-style',    'Jackets',      'collection.php?category=mens&subcategory=jackets',      '', '', '', 5, 1),
('men-style',    'Tuxedos',      'collection.php?category=mens&subcategory=tuxedos',      '', '', '', 6, 1),
('men-occasion', 'Wedding Wear', 'collection.php?category=mens&subcategory=wedding-wear', '', '', '', 1, 1),
('men-occasion', 'Sangeet',      'collection.php?category=mens&occasion=Sangeet',         '', '', '', 2, 1),
('men-occasion', 'Reception',    'collection.php?category=mens&occasion=Reception',       '', '', '', 3, 1),
('men-occasion', 'Festive',      'collection.php?category=mens&occasion=Festive',         '', '', '', 4, 1);

-- LUXE Sections
INSERT OR IGNORE INTO mega_menu_sections (menu_slug, slug, name, section_type, column_index, sort_order, is_active) VALUES
('luxe', 'luxe-category',    'Category',             'category-images', 0, 1, 1),
('luxe', 'luxe-fabric',      'Fabric',               'list',            1, 2, 1),
('luxe', 'luxe-collections', 'Featured Collections', 'collections',     2, 3, 1),
('luxe', 'luxe-price',       'Price Range',          'list',            3, 4, 1);

INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('luxe-category', 'Handloom Sarees', 'collection.php?category=sarees&tag=Handloom', 'assets/images/prod-saree-kanjivaram.jpg', '', '', 1, 1),
('luxe-category', 'Cape Couture',    'collection.php?category=indo-western',        'assets/images/prod-indowestern.jpg',      '', '', 2, 1),
('luxe-category', 'Heirloom Jewels', 'collection.php?category=accessories',         'assets/images/prod-jewellery.jpg',        '', '', 3, 1),
('luxe-fabric', 'Kanjivaram Silk', 'collection.php?fabric=Kanjivaram+Silk', '', '', '', 1, 1),
('luxe-fabric', 'Banarasi Silk',   'collection.php?fabric=Banarasi+Silk',   '', '', '', 2, 1),
('luxe-fabric', 'Tissue Silk',     'collection.php?fabric=Tissue+Silk',     '', '', '', 3, 1),
('luxe-fabric', 'Chanderi Silk',   'collection.php?fabric=Chanderi+Silk',   '', '', '', 4, 1),
('luxe-collections', 'AARA Signature Edit', 'collection.php?collection=aara',       '', '', 'new', 1, 1),
('luxe-collections', 'GI Handloom Archive', 'collection.php?tag=Handloom',          '', '', '',    2, 1),
('luxe-collections', 'Bestsellers',         'collection.php?collection=bestsellers','', '', '',    3, 1),
('luxe-price', '$250 – $400',  'collection.php?min_price=250&max_price=400', '', '', '', 1, 1),
('luxe-price', 'Luxury ($400+)', 'collection.php?min_price=400',             '', '', '', 2, 1);

-- BRIDAL Sections
INSERT OR IGNORE INTO mega_menu_sections (menu_slug, slug, name, section_type, column_index, sort_order, is_active) VALUES
('bridal', 'bridal-category', 'Category',    'category-images', 0, 1, 1),
('bridal', 'bridal-occasion', 'Occasion',    'list',            1, 2, 1),
('bridal', 'bridal-colour',   'Colour',      'swatches',        2, 3, 1),
('bridal', 'bridal-shopper',  'Shopper',     'chips',           3, 4, 1);

INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('bridal-category', 'Bridal Lehengas', 'collection.php?category=lehengas&occasion=Bridal', 'assets/images/hero-bridal.jpg',           '', '', 1, 1),
('bridal-category', 'Bridal Sarees',   'collection.php?category=sarees&occasion=Bridal',   'assets/images/prod-saree-kanjivaram.jpg', '', '', 2, 1),
('bridal-category', 'Bridal Jewels',   'collection.php?category=accessories',              'assets/images/prod-jewellery.jpg',        '', '', 3, 1),
('bridal-occasion', 'Ceremony & Pheras',   'collection.php?occasion=Bridal',    '', '', '', 1, 1),
('bridal-occasion', 'Reception & Cocktail','collection.php?occasion=Reception', '', '', '', 2, 1),
('bridal-occasion', 'Sangeet & Mehendi',   'collection.php?occasion=Sangeet',   '', '', '', 3, 1),
('bridal-colour', 'Crimson Red',   'collection.php?color=Crimson+Red',   '', '#7C1D28', '', 1, 1),
('bridal-colour', 'Deep Maroon',   'collection.php?color=Deep+Maroon',   '', '#4E111E', '', 2, 1),
('bridal-colour', 'Emerald Green', 'collection.php?color=Emerald+Green', '', '#144434', '', 3, 1),
('bridal-colour', 'Ivory Gold',    'collection.php?color=Ivory+Gold',    '', '#DFD3BA', '', 4, 1),
('bridal-shopper', 'Bride',         'collection.php?shopper=bride',         '', '', '', 1, 1),
('bridal-shopper', 'Bridesmaid',    'collection.php?shopper=bridesmaid',    '', '', '', 2, 1),
('bridal-shopper', 'Wedding Guest', 'collection.php?shopper=wedding-guest', '', '', '', 3, 1);

-- JEWELLERY Sections
INSERT OR IGNORE INTO mega_menu_sections (menu_slug, slug, name, section_type, column_index, sort_order, is_active) VALUES
('jewellery', 'jewellery-category',    'Category',             'list', 1, 1, 1),
('jewellery', 'jewellery-style',       'Craft & Style',        'list', 2, 2, 1),
('jewellery', 'jewellery-collections', 'Featured Collections', 'collections', 3, 3, 1);

INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('jewellery-category', 'Bridal Jewellery Sets', 'collection.php?category=jewellery&subcategory=bridal-jewellery-sets', '', '', '', 1, 1),
('jewellery-category', 'Necklace Sets',         'collection.php?category=jewellery&subcategory=necklace-sets',         '', '', '', 2, 1),
('jewellery-category', 'Earrings',              'collection.php?category=jewellery&subcategory=earrings',              '', '', '', 3, 1),
('jewellery-category', 'Jhumkas',               'collection.php?category=jewellery&subcategory=jhumkas',               '', '', '', 4, 1),
('jewellery-category', 'Maang Tikka',           'collection.php?category=jewellery&subcategory=maang-tikka',           '', '', '', 5, 1),
('jewellery-category', 'Matha Patti',           'collection.php?category=jewellery&subcategory=matha-patti',           '', '', '', 6, 1),
('jewellery-category', 'Bangles & Bracelets',   'collection.php?category=jewellery&subcategory=bangles-bracelets',     '', '', '', 7, 1),
('jewellery-category', 'Rings',                 'collection.php?category=jewellery&subcategory=rings',                 '', '', '', 8, 1),
('jewellery-style',    'Kundan Jewellery',      'collection.php?category=jewellery&subcategory=kundan-jewellery',      '', '', '', 1, 1),
('jewellery-style',    'Polki Jewellery',       'collection.php?category=jewellery&subcategory=polki-jewellery',       '', '', '', 2, 1),
('jewellery-style',    'Temple Jewellery',      'collection.php?category=jewellery&subcategory=temple-jewellery',      '', '', '', 3, 1),
('jewellery-style',    'Oxidised Jewellery',    'collection.php?category=jewellery&subcategory=oxidised-jewellery',    '', '', '', 4, 1),
('jewellery-style',    'American Diamond',      'collection.php?category=jewellery&subcategory=american-diamond',      '', '', '', 5, 1),
('jewellery-style',    'Choker Sets',           'collection.php?category=jewellery&subcategory=choker-sets',           '', '', '', 6, 1),
('jewellery-collections', 'Jewellery Under $99','collection.php?category=jewellery&max_price=99',                      '', '', 'value', 1, 1),
('jewellery-collections', 'Bridal Jewellery',   'collection.php?category=jewellery&occasion=Bridal',                   '', '', '', 2, 1),
('jewellery-collections', 'Festive Jewellery',  'collection.php?category=jewellery&occasion=Festive',                  '', '', '', 3, 1),
('jewellery-collections', 'Gift Collection',    'collection.php?category=jewellery&tag=Gift+Boxed',                    '', '', 'hot', 4, 1);

-- BAGS Sections
INSERT OR IGNORE INTO mega_menu_sections (menu_slug, slug, name, section_type, column_index, sort_order, is_active) VALUES
('bags', 'bags-category',    'Category',             'list', 1, 1, 1),
('bags', 'bags-style',       'More Styles',          'list', 2, 2, 1),
('bags', 'bags-collections', 'Featured Collections', 'collections', 3, 3, 1);

INSERT OR IGNORE INTO mega_menu_links (section_slug, label, url, image, color_hex, badge, sort_order, is_active) VALUES
('bags-category', 'Bridal Clutches',          'collection.php?category=bags&subcategory=bridal-clutches',          '', '', '', 1, 1),
('bags-category', 'Potli Bags',               'collection.php?category=bags&subcategory=potli-bags',               '', '', '', 2, 1),
('bags-category', 'Embroidered Bags',         'collection.php?category=bags&subcategory=embroidered-bags',         '', '', '', 3, 1),
('bags-category', 'Designer Handbags',        'collection.php?category=bags&subcategory=designer-handbags',        '', '', '', 4, 1),
('bags-category', 'Sling Bags',               'collection.php?category=bags&subcategory=sling-bags',               '', '', '', 5, 1),
('bags-category', 'Shoulder Bags',            'collection.php?category=bags&subcategory=shoulder-bags',            '', '', '', 6, 1),
('bags-style',    'Tote Bags',                'collection.php?category=bags&subcategory=tote-bags',                '', '', '', 1, 1),
('bags-style',    'Evening Bags',             'collection.php?category=bags&subcategory=evening-bags',             '', '', '', 2, 1),
('bags-style',    'Party Wear Bags',          'collection.php?category=bags&subcategory=party-wear-bags',          '', '', '', 3, 1),
('bags-style',    'Box Clutches',             'collection.php?category=bags&subcategory=box-clutches',             '', '', '', 4, 1),
('bags-style',    'Beaded Bags',              'collection.php?category=bags&subcategory=beaded-bags',              '', '', '', 5, 1),
('bags-style',    'Traditional Ethnic Bags',  'collection.php?category=bags&subcategory=traditional-ethnic-bags',  '', '', '', 6, 1),
('bags-collections', 'Bags Under $99',        'collection.php?category=bags&max_price=99',                          '', '', 'value', 1, 1),
('bags-collections', 'Bridal Bags Collection','collection.php?category=bags&occasion=Bridal',                       '', '', '', 2, 1),
('bags-collections', 'Ethnic Potli Collection','collection.php?category=bags&subcategory=potli-bags',              '', '', 'hot', 3, 1),
('bags-collections', 'Luxury Bags',           'collection.php?category=bags&min_price=99',                          '', '', '', 4, 1);

-- Featured Products pinned inside each mega menu
INSERT OR IGNORE INTO mega_menu_products (menu_slug, product_id, sort_order, is_active) VALUES
('women',  'mc-saree-01',   1, 1),
('women',  'mc-lehenga-01', 2, 1),
('women',  'mc-suit-01',    3, 1),
('men',    'mc-mens-01',    1, 1),
('luxe',   'mc-saree-02',   1, 1),
('luxe',   'mc-indo-01',    2, 1),
('bridal', 'mc-lehenga-02', 1, 1),
('bridal', 'mc-saree-03',   2, 1),
('bridal', 'mc-jewel-01',   3, 1);

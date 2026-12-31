<?php
/**
 * Maharani Collections — Structured Catalog, Navigation & Editorial Data
 * Mirrors the categories offered by www.maharanicollections.com
 */

require_once __DIR__ . '/db.php';

$WOMEN_NAV_GROUPS = mc_get_women_nav_groups();
$NAV_INDEX = mc_build_nav_index($WOMEN_NAV_GROUPS);
$MEGA_MENUS = mc_get_advanced_mega_menus();

$NAV_MENU = $MEGA_MENUS;

$SUB_NAV_MENU = [
    ['label' => 'READY TO SHIP', 'url' => 'collection.php?tag=Ready+to+Ship', 'badge' => 'red'],
    ['label' => 'SAREES', 'url' => 'collection.php?category=sarees'],
    ['label' => 'SALWAR KAMEEZ', 'url' => 'collection.php?category=salwar-suits'],
    ['label' => 'LEHENGAS', 'url' => 'collection.php?category=lehengas'],
    ['label' => 'INDO WESTERN', 'url' => 'collection.php?category=indo-western'],
    ['label' => 'MEN', 'url' => 'collection.php?category=mens', 'badge' => 'dark'],
    ['label' => 'JEWELLERY', 'url' => 'collection.php?category=jewellery'],
    ['label' => 'BAGS', 'url' => 'collection.php?category=bags'],
    ['label' => 'BLOUSE', 'url' => 'collection.php?category=blouses'],
    ['label' => 'DUPATTAS', 'url' => 'collection.php?category=dupattas'],
    ['label' => 'BESTSELLERS', 'url' => 'collection.php?collection=bestsellers'],
    ['label' => 'NEW', 'url' => 'collection.php?collection=new-arrivals'],
    ['label' => 'WEDDING', 'url' => 'collection.php?collection=bridal'],
    ['label' => 'COLLECTION', 'url' => 'collection.php'],
    ['label' => 'SALE', 'url' => 'collection.php?sale=1'],
];

$HERO_SLIDES = [
    [
        'eyebrow' => 'Autumn / Winter Bridal & Festive 2026',
        'title' => 'Woven in Heritage.',
        'title_em' => 'Tailored for Today.',
        'sub' => 'Discover GI-certified Kanjivaram & Banarasi silks, hand-embroidered zardozi lehengas, and effortless pre-draped couture — shipped express from the USA.',
        'cta_primary_label' => 'Explore Bridal Edit',
        'cta_primary_url' => 'collection.php?collection=bridal',
        'cta_secondary_label' => 'Shop Heirloom Sarees',
        'cta_secondary_url' => 'collection.php?category=sarees',
        'image' => 'assets/images/hero-bridal.jpg',
        'video' => '', // Drop an MP4 path like 'assets/videos/hero-bridal.mp4' to play video instead of image
        'position' => 'right 22%',
        'tab' => 'Bridal Edit',
    ],
    [
        'eyebrow' => 'Handloom Heritage',
        'title' => 'Every Thread.',
        'title_em' => 'A Living Legacy.',
        'sub' => 'Directly commissioned with master pit-loom weavers across Kanchipuram and Varanasi — heirloom zari purity wrapped in breathable muslin.',
        'cta_primary_label' => 'Shop Handloom Silks',
        'cta_primary_url' => 'collection.php?tag=Handloom',
        'cta_secondary_label' => 'View Sarees',
        'cta_secondary_url' => 'collection.php?category=sarees',
        'image' => 'assets/images/editorial-craft.jpg',
        'video' => '',
        'position' => 'center center',
        'tab' => 'Craft Story',
    ],
    [
        'eyebrow' => 'The AARA Capsule',
        'title' => 'Effortless Drapes.',
        'title_em' => 'Modern Grace.',
        'sub' => 'Pre-pleated tissue sarees, champagne rose cape gowns, and tailored co-ord sets engineered to slip on in under two minutes.',
        'cta_primary_label' => 'Shop AARA Edit',
        'cta_primary_url' => 'collection.php?collection=aara',
        'cta_secondary_label' => 'Indo-Western',
        'cta_secondary_url' => 'collection.php?category=indo-western',
        'image' => 'assets/images/prod-indowestern.jpg',
        'video' => '',
        'position' => '72% 18%',
        'tab' => 'AARA Edit',
    ],
    [
        'eyebrow' => 'Finishing Touches',
        'title' => 'Crafted to Crown.',
        'title_em' => 'Every Celebration.',
        'sub' => 'Hand-set uncut Kundan chokers, pearl chandelier jhumkas, and gold-embroidered raw silk potli clutches in velvet keepsake boxes.',
        'cta_primary_label' => 'Shop Jewellery',
        'cta_primary_url' => 'collection.php?category=accessories',
        'cta_secondary_label' => 'Ready to Ship',
        'cta_secondary_url' => 'collection.php?tag=Ready+to+Ship',
        'image' => 'assets/images/prod-jewellery.jpg',
        'video' => '',
        'position' => 'center center',
        'tab' => 'Jewellery',
    ],
];

$CATEGORIES = [
    [
        'slug' => 'sarees',
        'name' => 'Sarees',
        'subtitle' => 'Kanjivaram, Banarasi & Pre-Draped',
        'count' => 148,
        'image' => 'assets/images/prod-saree-kanjivaram.jpg',
    ],
    [
        'slug' => 'lehengas',
        'name' => 'Lehengas',
        'subtitle' => 'Bridal Velvet & Festive Sets',
        'count' => 84,
        'image' => 'assets/images/hero-bridal.jpg',
    ],
    [
        'slug' => 'salwar-suits',
        'name' => 'Salwar Suits',
        'subtitle' => 'Anarkalis & Kurta Ensembles',
        'count' => 112,
        'image' => 'assets/images/prod-saree-kanjivaram.jpg',
    ],
    [
        'slug' => 'indo-western',
        'name' => 'Indo-Western',
        'subtitle' => 'Cape Gowns & Fusion Drapes',
        'count' => 56,
        'image' => 'assets/images/prod-indowestern.jpg',
    ],
    [
        'slug' => 'cord-sets',
        'name' => 'Co-Ord Sets',
        'subtitle' => 'Effortless Modern Ethnic',
        'count' => 38,
        'image' => 'assets/images/prod-indowestern.jpg',
    ],
    [
        'slug' => 'mens',
        'name' => 'Menswear',
        'subtitle' => 'Sherwanis & Nehru Sets',
        'count' => 42,
        'image' => 'assets/images/prod-mens.jpg',
    ],
    [
        'slug' => 'accessories',
        'name' => 'Jewellery & Potlis',
        'subtitle' => 'Kundan, Pearls & Dupattas',
        'count' => 94,
        'image' => 'assets/images/prod-jewellery.jpg',
    ],
];

// Additional database-managed Women category filters shown on collection.php
$EXTRA_FILTER_CATEGORIES = [
    [
        'slug' => 'navratri-chaniya-cholis',
        'name' => 'Navratri Chaniya Cholis',
        'subtitle' => 'Vibrant mirror-work chaniya cholis crafted for Garba & nine festive nights.',
        'count' => 44,
        'image' => 'assets/images/prod-saree-kanjivaram.jpg',
    ],
    [
        'slug' => 'blouses',
        'name' => 'Blouses',
        'subtitle' => 'Bridal, embroidered, velvet, raw silk, sequin & custom stitched saree blouses.',
        'count' => 62,
        'image' => 'assets/images/hero-bridal.jpg',
    ],
    [
        'slug' => 'dupattas',
        'name' => 'Dupattas',
        'subtitle' => 'Hand-embroidered, silk, organza, Banarasi & designer finishing dupattas.',
        'count' => 38,
        'image' => 'assets/images/editorial-craft.jpg',
    ],
    [
        'slug' => 'jewellery',
        'name' => 'Jewellery',
        'subtitle' => 'Bridal Kundan, Polki, Temple, Jhumkas, Chokers & Under $99 finds.',
        'count' => 68,
        'image' => 'assets/images/prod-jewellery.jpg',
    ],
    [
        'slug' => 'bags',
        'name' => 'Bags & Clutches',
        'subtitle' => 'Bridal potlis, embroidered clutches, box clutches & Under $99 bags.',
        'count' => 46,
        'image' => 'assets/images/prod-jewellery.jpg',
    ],
];

$ALL_FILTER_CATEGORIES = array_merge($CATEGORIES, $EXTRA_FILTER_CATEGORIES);

$PRODUCTS = [
    [
        'id' => 'mc-saree-01',
        'sku' => 'MC-KNJ-1042',
        'name' => 'Rajkumari Crimson Kanjivaram Silk Saree',
        'category' => 'sarees',
        'category_label' => 'Sarees',
        'subcategories' => ['traditional-sarees', 'kanjivaram-sarees', 'silk-sarees', 'bridal-sarees', 'sarees-with-stitched-blouse'],
        'shoppers' => ['bride', 'wedding-guest', 'festive-host'],
        'collection' => 'aara',
        'fabric' => 'Kanjivaram Silk',
        'occasion' => 'Bridal',
        'color' => 'Crimson Red',
        'color_hex' => '#7C1D28',
        'price_usd' => 385,
        'compare_usd' => 440,
        'badge' => 'Bestseller',
        'tags' => ['Ready to Ship', 'Handloom'],
        'rating' => 4.9,
        'reviews' => 42,
        'dispatch' => 'Ships in 48 hours from USA',
        'image' => 'assets/images/prod-saree-kanjivaram.jpg',
        'gallery' => [
            'assets/images/prod-saree-kanjivaram.jpg',
            'assets/images/hero-bridal.jpg',
            'assets/images/editorial-craft.jpg',
        ],
        'description' => 'Woven over 21 days by master artisans in Kanchipuram, this heirloom crimson saree blends pure mulberry silk with antique gold zari korvai borders and intricate temple motifs along the pallu.',
        'details' => [
            'Pure Kanjivaram mulberry silk with tested zari',
            'Includes matching unstitched silk blouse piece (0.9 m)',
            'Complimentary fall & pico finishing on request',
            'Saree length: 5.5 m | Width: 45 in',
        ],
        'sizes' => ['Unstitched Blouse', 'XS (32)', 'S (34)', 'M (36)', 'L (38)', 'XL (40)', 'Custom Fit'],
    ],
    [
        'id' => 'mc-saree-02',
        'sku' => 'MC-BNR-2088',
        'name' => 'Noorani Ivory Tissue Pre-Draped Saree',
        'category' => 'sarees',
        'category_label' => 'Sarees',
        'subcategories' => ['pre-draped-sarees', 'tissue-sarees', 'party-wear-sarees', 'sarees-with-stitched-blouse', 'silk-sarees'],
        'shoppers' => ['bridesmaid', 'wedding-guest'],
        'collection' => 'aara',
        'fabric' => 'Tissue Silk',
        'occasion' => 'Reception',
        'color' => 'Ivory Gold',
        'color_hex' => '#DFD3BA',
        'price_usd' => 295,
        'compare_usd' => null,
        'badge' => 'New Arrival',
        'tags' => ['Pre-Draped', 'Ready to Ship'],
        'rating' => 4.8,
        'reviews' => 29,
        'dispatch' => 'Ships in 3–5 business days',
        'image' => 'assets/images/prod-indowestern.jpg',
        'gallery' => [
            'assets/images/prod-indowestern.jpg',
            'assets/images/prod-jewellery.jpg',
            'assets/images/editorial-craft.jpg',
        ],
        'description' => 'Effortless glamour meets timeless Banarasi artistry. Crafted in luminous ivory tissue silk with pearl-edged borders, this pre-pleated saree slips on in under two minutes with a concealed zip waistband.',
        'details' => [
            'Pre-stitched pleats with adjustable waist clasp',
            'Hand-sewn pearl & antique zari scalloped trim',
            'Includes tailored padded satin-lined blouse',
            'Ideal for cocktail receptions & daytime pheras',
        ],
        'sizes' => ['XS (32)', 'S (34)', 'M (36)', 'L (38)', 'XL (40)', 'Custom Fit'],
    ],
    [
        'id' => 'mc-lehenga-01',
        'sku' => 'MC-LHG-3015',
        'name' => 'Zoya Emerald Velvet Zardozi Lehenga',
        'category' => 'lehengas',
        'category_label' => 'Lehengas',
        'subcategories' => ['bridal-lehengas', 'embroidered-lehengas', 'traditional-lehengas'],
        'shoppers' => ['bride'],
        'collection' => 'bridal',
        'fabric' => 'Micro Velvet',
        'occasion' => 'Bridal',
        'color' => 'Emerald Green',
        'color_hex' => '#144434',
        'price_usd' => 640,
        'compare_usd' => 780,
        'badge' => 'Limited Edition',
        'tags' => ['Bridal Couture', 'Hand-Embroidered'],
        'rating' => 5.0,
        'reviews' => 18,
        'dispatch' => 'Made to order · Ships in 10–14 days',
        'image' => 'assets/images/hero-bridal.jpg',
        'gallery' => [
            'assets/images/hero-bridal.jpg',
            'assets/images/prod-saree-kanjivaram.jpg',
            'assets/images/editorial-craft.jpg',
        ],
        'description' => 'Command every room in deep emerald micro velvet richly adorned with antique gold zardozi, dabka, and nakshi floral vines. Finished with a gossamer organza dupatta and generous flared can-can skirt.',
        'details' => [
            '16-kali heavily embroidered velvet lehenga with double can-can',
            'Handcrafted antique gold zardozi & sequin jaal work',
            'Sweetheart-neck velvet blouse (tailored to measure)',
            'Sheer organza dupatta with scalloped four-sided border',
        ],
        'sizes' => ['XS (32)', 'S (34)', 'M (36)', 'L (38)', 'XL (40)', 'Custom Fit'],
    ],
    [
        'id' => 'mc-lehenga-02',
        'sku' => 'MC-LHG-3044',
        'name' => 'Padmavati Maroon Bridal Velvet Lehenga',
        'category' => 'lehengas',
        'category_label' => 'Lehengas',
        'subcategories' => ['bridal-lehengas', 'traditional-lehengas', 'embroidered-lehengas'],
        'shoppers' => ['bride'],
        'collection' => 'bridal',
        'fabric' => 'Micro Velvet',
        'occasion' => 'Bridal',
        'color' => 'Deep Maroon',
        'color_hex' => '#4E111E',
        'price_usd' => 795,
        'compare_usd' => 920,
        'badge' => 'Signature Bridal',
        'tags' => ['Bridal Couture', 'Double Dupatta'],
        'rating' => 5.0,
        'reviews' => 31,
        'dispatch' => 'Made to order · Ships in 12–16 days',
        'image' => 'assets/images/prod-saree-kanjivaram.jpg',
        'gallery' => [
            'assets/images/prod-saree-kanjivaram.jpg',
            'assets/images/hero-bridal.jpg',
            'assets/images/prod-jewellery.jpg',
        ],
        'description' => 'Our crown-jewel bridal lehenga in royal burgundy velvet featuring heritage architectural arches in antique dabka and resham work. Complete with a coordinated double dupatta styling set for the ceremony.',
        'details' => [
            'Royal maroon micro velvet with full heirloom zardozi panel',
            'Includes primary net veil dupatta & silk shoulder drape',
            'Customizable sleeve length and blouse neckline',
            'Complimentary video sizing consultation included',
        ],
        'sizes' => ['XS (32)', 'S (34)', 'M (36)', 'L (38)', 'XL (40)', 'Custom Fit'],
    ],
    [
        'id' => 'mc-suit-01',
        'sku' => 'MC-SLW-4012',
        'name' => 'Meher Burgundy Silk Anarkali Suit Set',
        'category' => 'salwar-suits',
        'category_label' => 'Salwar Suits',
        'subcategories' => ['anarkali-suits', 'plus-size-suits'],
        'shoppers' => ['wedding-guest', 'festive-host', 'plus-size'],
        'collection' => 'aara',
        'fabric' => 'Chanderi Silk',
        'occasion' => 'Festive',
        'color' => 'Burgundy',
        'color_hex' => '#5E1422',
        'price_usd' => 215,
        'compare_usd' => 260,
        'badge' => 'Bestseller',
        'tags' => ['Ready to Ship'],
        'rating' => 4.9,
        'reviews' => 54,
        'dispatch' => 'Ships in 48 hours from USA',
        'image' => 'assets/images/prod-saree-kanjivaram.jpg',
        'gallery' => [
            'assets/images/prod-saree-kanjivaram.jpg',
            'assets/images/editorial-craft.jpg',
        ],
        'description' => 'Graceful movement and restrained opulence. This wine-burgundy Chanderi silk Anarkali features delicate gota patti and zardozi yoke embroidery paired with a feather-light silk organza dupatta.',
        'details' => [
            '3-piece set: Anarkali kurta, tapered silk churidar, organza dupatta',
            'Full butter-crepe breathable lining for all-evening comfort',
            'Hand-embroidered neckline and sleeve cuffs',
            'Model is 5\'7" and wears size S',
        ],
        'sizes' => ['XS (32)', 'S (34)', 'M (36)', 'L (38)', 'XL (40)', 'XXL (42)'],
    ],
    [
        'id' => 'mc-indo-01',
        'sku' => 'MC-IND-5021',
        'name' => 'Aanya Champagne Rose Cape Gown',
        'category' => 'indo-western',
        'category_label' => 'Indo-Western',
        'subcategories' => ['cape-gowns'],
        'shoppers' => ['bridesmaid', 'wedding-guest'],
        'collection' => 'aara',
        'fabric' => 'Georgette',
        'occasion' => 'Reception',
        'color' => 'Champagne Rose',
        'color_hex' => '#C99A8E',
        'price_usd' => 265,
        'compare_usd' => null,
        'badge' => 'New Arrival',
        'tags' => ['Pre-Draped', 'Ready to Ship'],
        'rating' => 4.8,
        'reviews' => 23,
        'dispatch' => 'Ships in 48 hours from USA',
        'image' => 'assets/images/prod-indowestern.jpg',
        'gallery' => [
            'assets/images/prod-indowestern.jpg',
            'assets/images/prod-jewellery.jpg',
        ],
        'description' => 'A fluid modern silhouette designed for cocktail soirées and sangeet nights. Cut from pleated georgette in dusty champagne rose with a draped cape overlay dusted with tonal sequins.',
        'details' => [
            'Built-in structured bodice with concealed side zip',
            'Detachable hand-beaded cape overlay',
            'Lightweight georgette ideal for destination weddings',
            'Dry clean only',
        ],
        'sizes' => ['XS (32)', 'S (34)', 'M (36)', 'L (38)', 'XL (40)'],
    ],
    [
        'id' => 'mc-cord-01',
        'sku' => 'MC-CRD-6010',
        'name' => 'Saffron Mist Embroidered Co-Ord Set',
        'category' => 'cord-sets',
        'category_label' => 'Co-Ord Sets',
        'subcategories' => ['co-ord-sets'],
        'shoppers' => ['festive-host', 'wedding-guest'],
        'collection' => 'navaratri',
        'fabric' => 'Raw Silk',
        'occasion' => 'Festive',
        'color' => 'Mustard Gold',
        'color_hex' => '#B9852E',
        'price_usd' => 165,
        'compare_usd' => 195,
        'badge' => 'Trending',
        'tags' => ['Ready to Ship'],
        'rating' => 4.7,
        'reviews' => 36,
        'dispatch' => 'Ships in 48 hours from USA',
        'image' => 'assets/images/prod-indowestern.jpg',
        'gallery' => [
            'assets/images/prod-indowestern.jpg',
            'assets/images/editorial-craft.jpg',
        ],
        'description' => 'Where sharp tailoring meets festive Indian craftsmanship. Our saffron-gold silk co-ord set pairs an elongated embroidered blazer kurta with fluid wide-leg trousers for effortless daytime celebrations.',
        'details' => [
            '2-piece set: Tailored embroidered tunic & pleated wide-leg pants',
            'Functional side pockets and silk-covered buttons',
            'Breathable pure cotton-silk inner lining',
            'Wear together or style separately post-festive season',
        ],
        'sizes' => ['XS (32)', 'S (34)', 'M (36)', 'L (38)', 'XL (40)'],
    ],
    [
        'id' => 'mc-mens-01',
        'sku' => 'MC-MEN-7008',
        'name' => 'Aarav Ivory Silk Nehru Jacket Set',
        'category' => 'mens',
        'category_label' => 'Menswear',
        'subcategories' => ['kurta-sets', 'jackets', 'wedding-wear'],
        'collection' => 'bridal',
        'fabric' => 'Raw Silk',
        'occasion' => 'Sangeet',
        'color' => 'Ivory Gold',
        'color_hex' => '#E9E0D1',
        'price_usd' => 245,
        'compare_usd' => null,
        'badge' => 'Bestseller',
        'tags' => ['Ready to Ship'],
        'rating' => 4.9,
        'reviews' => 21,
        'dispatch' => 'Ships in 48 hours from USA',
        'image' => 'assets/images/prod-mens.jpg',
        'gallery' => [
            'assets/images/prod-mens.jpg',
            'assets/images/editorial-craft.jpg',
        ],
        'description' => 'Understated regal dressing for groomsmen and festive hosts. Tailored from textured ivory raw silk featuring tonal thread embroidery on the mandarin collar and antique brass heirloom buttons.',
        'details' => [
            '3-piece set: Embroidered Nehru jacket, kurta, and churidar trouser',
            'Hand-finished antique gold buttons and pocket square slit',
            'Tailored slim-comfort fit with side vents',
            'Pairs seamlessly with our ivory & maroon bridal edits',
        ],
        'sizes' => ['S (36)', 'M (38)', 'L (40)', 'XL (42)', 'XXL (44)'],
    ],
    [
        'id' => 'mc-jewel-01',
        'sku' => 'MC-JWL-8019',
        'name' => 'Maharani Kundan Choker & Potli Suite',
        'category' => 'accessories',
        'alt_categories' => ['jewellery', 'bags'],
        'subcategories' => ['bridal-jewellery-sets', 'kundan-jewellery', 'choker-sets', 'potli-bags', 'bridal-clutches'],
        'category_label' => 'Jewellery & Potlis',
        'shoppers' => ['bride', 'bridesmaid', 'wedding-guest'],
        'collection' => 'bridal',
        'fabric' => 'Antique Gold',
        'occasion' => 'Bridal',
        'color' => 'Antique Gold',
        'color_hex' => '#B5914F',
        'price_usd' => 145,
        'compare_usd' => 175,
        'badge' => 'Limited Edition',
        'tags' => ['Ready to Ship', 'Gift Boxed'],
        'rating' => 4.9,
        'reviews' => 47,
        'dispatch' => 'Ships in 24 hours from USA',
        'image' => 'assets/images/prod-jewellery.jpg',
        'gallery' => [
            'assets/images/prod-jewellery.jpg',
            'assets/images/hero-bridal.jpg',
        ],
        'description' => 'Complete your bridal or festive ensemble with our hand-set uncut Kundan choker, matching chandelier jhumkas, and gold-embroidered raw silk potli clutch accented with freshwater pearl drops.',
        'details' => [
            '22k antique gold matte finish with meenakari reverse detailing',
            'Includes adjustable silk dori choker, jhumkas & raw silk potli',
            'Hypoallergenic sterling-silver-plated ear posts',
            'Presented in a velvet heirloom keepsake box',
        ],
        'sizes' => ['One Size'],
    ],
    [
        'id' => 'mc-nav-01',
        'sku' => 'MC-NAV-9004',
        'name' => 'Rangoli Mirror-Work Navaratri Chaniya Choli',
        'category' => 'lehengas',
        'alt_categories' => ['navratri-chaniya-cholis'],
        'category_label' => 'Lehengas',
        'subcategories' => ['traditional-chaniya-cholis', 'mirror-work', 'embroidered-chaniya-cholis', 'garba-collections', 'traditional-lehengas', 'party-wear-lehengas'],
        'shoppers' => ['festive-host', 'teen-junior', 'bridesmaid'],
        'collection' => 'navaratri',
        'fabric' => 'Raw Silk',
        'occasion' => 'Festive',
        'color' => 'Ruby & Teal',
        'color_hex' => '#8E1E3A',
        'price_usd' => 235,
        'compare_usd' => 280,
        'badge' => 'Navaratri Edit',
        'tags' => ['Ready to Ship', 'Hand-Embroidered'],
        'rating' => 4.9,
        'reviews' => 63,
        'dispatch' => 'Ships in 48 hours from USA',
        'image' => 'assets/images/prod-saree-kanjivaram.jpg',
        'gallery' => [
            'assets/images/prod-saree-kanjivaram.jpg',
            'assets/images/prod-jewellery.jpg',
        ],
        'description' => 'Crafted for nine radiant nights of Garba and Dandiya. Bursting with real abhala mirror work, traditional kutchi patchwork borders, and an airy 6-meter flair that moves effortlessly with every twirl.',
        'details' => [
            '3-piece set: Flared mirror-work skirt, tie-back choli, bandhani dupatta',
            'Lightweight breathable cotton-silk blend built for dancing',
            'Available in Women & Teen sizing',
            'Vibrant hand-dyed colorfast artisanal pigments',
        ],
        'sizes' => ['Teen (30)', 'XS (32)', 'S (34)', 'M (36)', 'L (38)', 'XL (40)'],
    ],
    [
        'id' => 'mc-saree-03',
        'sku' => 'MC-BNR-2104',
        'name' => 'Royal Heritage Banarasi Zari Brocade Saree',
        'category' => 'sarees',
        'category_label' => 'Sarees',
        'subcategories' => ['banarasi-sarees', 'traditional-sarees', 'silk-sarees', 'bridal-sarees'],
        'shoppers' => ['bride', 'wedding-guest'],
        'collection' => 'bridal',
        'fabric' => 'Banarasi Silk',
        'occasion' => 'Bridal',
        'color' => 'Deep Maroon',
        'color_hex' => '#4E111E',
        'price_usd' => 425,
        'compare_usd' => 495,
        'badge' => 'Heirloom Piece',
        'tags' => ['Handloom', 'Bridal Couture'],
        'rating' => 5.0,
        'reviews' => 16,
        'dispatch' => 'Ships in 3–5 business days',
        'image' => 'assets/images/hero-bridal.jpg',
        'gallery' => [
            'assets/images/hero-bridal.jpg',
            'assets/images/prod-saree-kanjivaram.jpg',
            'assets/images/editorial-craft.jpg',
        ],
        'description' => 'An unmistakable heirloom woven on traditional pit looms in Varanasi. Rich kadhua floral brocade shimmers across a deep maroon ground, framed by a broad antique gold pallu.',
        'details' => [
            'GI-certified handloom Banarasi katan silk',
            'Authentic antique gold kadhua weaving technique',
            'Includes matching brocade blouse piece',
            'Comes with breathable muslin heirloom storage bag',
        ],
        'sizes' => ['Unstitched Blouse', 'XS (32)', 'S (34)', 'M (36)', 'L (38)', 'XL (40)', 'Custom Fit'],
    ],
    [
        'id' => 'mc-suit-02',
        'sku' => 'MC-SLW-4058',
        'name' => 'Kesar Festive Silk Kurta & Dupatta Ensemble',
        'category' => 'salwar-suits',
        'category_label' => 'Salwar Suits',
        'subcategories' => ['palazzo-suits', 'simple-kurta-sets'],
        'shoppers' => ['festive-host', 'wedding-guest'],
        'collection' => 'navaratri',
        'fabric' => 'Tissue Silk',
        'occasion' => 'Sangeet',
        'color' => 'Ivory Gold',
        'color_hex' => '#D8C7A8',
        'price_usd' => 189,
        'compare_usd' => null,
        'badge' => 'New Arrival',
        'tags' => ['Ready to Ship'],
        'rating' => 4.8,
        'reviews' => 19,
        'dispatch' => 'Ships in 48 hours from USA',
        'image' => 'assets/images/prod-indowestern.jpg',
        'gallery' => [
            'assets/images/prod-indowestern.jpg',
            'assets/images/prod-jewellery.jpg',
        ],
        'description' => 'Luminous and refined for intimate poojas, haldi mornings, and festive lunches. Crafted in woven ivory tissue silk with subtle antique zari scallops and soft palazzo trousers.',
        'details' => [
            '3-piece set: Straight kurta, pleated palazzo, sheer tissue dupatta',
            'Soft cotton-mul lining for effortless drape',
            'Delicate hand-tacked zari lace hem',
            'Dry clean recommended',
        ],
        'sizes' => ['XS (32)', 'S (34)', 'M (36)', 'L (38)', 'XL (40)'],
    ],
    [
        'id' => 'mc-jewel-02',
        'sku' => 'MC-JWL-8042',
        'name' => 'Chandrika Antique Pearl Jhumka & Tikka Set',
        'category' => 'jewellery',
        'category_label' => 'Jewellery',
        'subcategories' => ['earrings', 'jhumkas', 'maang-tikka', 'kundan-jewellery', 'temple-jewellery'],
        'shoppers' => ['bride', 'bridesmaid', 'wedding-guest', 'festive-host'],
        'collection' => 'aara',
        'fabric' => 'Antique Gold',
        'occasion' => 'Festive',
        'color' => 'Antique Gold',
        'color_hex' => '#B5914F',
        'price_usd' => 79,
        'compare_usd' => 99,
        'badge' => 'New Arrival',
        'tags' => ['Ready to Ship', 'Gift Boxed'],
        'rating' => 4.8,
        'reviews' => 27,
        'dispatch' => 'Ships in 24 hours from USA',
        'image' => 'assets/images/prod-jewellery.jpg',
        'gallery' => ['assets/images/prod-jewellery.jpg', 'assets/images/prod-saree-kanjivaram.jpg'],
        'description' => 'Lightweight 22k antique gold-plated Kundan jhumkas paired with a matching pearl-drop maang tikka. Crafted under $99 for effortless festive and wedding guest styling.',
        'details' => [
            'Material: Brass alloy with 22k matte gold plating',
            'Stone type: Uncut Kundan & freshwater pearl drops',
            'Earring length: 2.8 in | Closure: Push-back stud',
            'Includes velvet keepsake box · 6-month plating care warranty',
        ],
        'sizes' => ['One Size'],
    ],
    [
        'id' => 'mc-bag-01',
        'sku' => 'MC-BAG-9105',
        'name' => 'Zari Royal Velvet Potli Bag',
        'category' => 'bags',
        'category_label' => 'Bags & Clutches',
        'subcategories' => ['potli-bags', 'bridal-clutches', 'embroidered-bags', 'traditional-ethnic-bags', 'party-wear-bags'],
        'shoppers' => ['bride', 'bridesmaid', 'wedding-guest', 'festive-host'],
        'collection' => 'bridal',
        'fabric' => 'Micro Velvet',
        'occasion' => 'Bridal',
        'color' => 'Deep Maroon',
        'color_hex' => '#4E111E',
        'price_usd' => 68,
        'compare_usd' => 88,
        'badge' => 'Bestseller',
        'tags' => ['Ready to Ship', 'Gift Boxed'],
        'rating' => 4.9,
        'reviews' => 39,
        'dispatch' => 'Ships in 24 hours from USA',
        'image' => 'assets/images/prod-jewellery.jpg',
        'gallery' => ['assets/images/prod-jewellery.jpg', 'assets/images/hero-bridal.jpg'],
        'description' => 'Hand-embroidered deep maroon velvet potli finished with antique zardozi borders, braided gold drawstring, and pearl handle. Priced under $99 and spacious enough for phones and essentials.',
        'details' => [
            'Dimensions: 8.5 in (L) × 4.5 in (W) × 9 in (H)',
            'Lining: Raw silk interior with 1 zip compartment',
            'Closure: Drawstring with beaded tassels',
            'Handle: Braided pearl & antique gold wrist strap',
        ],
        'sizes' => ['One Size'],
    ],
];

$TESTIMONIALS = [
    [
        'quote' => 'My Kanjivaram arrived in Dallas in three days wrapped in a muslin heirloom bag. The zari sheen in person looks straight out of a Chennai showroom.',
        'author' => 'Ananya R.',
        'location' => 'Dallas, TX',
        'item' => 'Rajkumari Crimson Kanjivaram',
        'rating' => 5,
    ],
    [
        'quote' => 'The video sizing consultation for my bridal velvet lehenga made all the difference. Zero alterations needed when it reached New Jersey!',
        'author' => 'Priya & Kabir M.',
        'location' => 'Jersey City, NJ',
        'item' => 'Padmavati Bridal Lehenga',
        'rating' => 5,
    ],
    [
        'quote' => 'Finally an Indian ethnic boutique that feels calm, modern, and effortless to shop. The pre-draped ivory saree stole every compliment at my sister’s reception.',
        'author' => 'Meera K.',
        'location' => 'San Jose, CA',
        'item' => 'Noorani Ivory Tissue Saree',
        'rating' => 5,
    ],
];

function get_product_by_id(string $id): ?array
{
    global $PRODUCTS;
    foreach ($PRODUCTS as $product) {
        if ($product['id'] === $id) {
            return $product;
        }
    }
    return null;
}

function get_category_by_slug(string $slug): ?array
{
    global $ALL_FILTER_CATEGORIES;
    foreach ($ALL_FILTER_CATEGORIES as $cat) {
        if ($cat['slug'] === $slug) {
            return $cat;
        }
    }
    return null;
}

/**
 * Merge live database-managed published products into $PRODUCTS.
 * Falls back cleanly to the seed array above if DB is unavailable.
 */
require_once __DIR__ . '/product-repo.php';
$PRODUCTS = mc_get_storefront_products_from_db($PRODUCTS);

/**
 * Derive product embroidery/work, custom stitching availability, and discount %
 * automatically from existing catalog metadata.
 */
foreach ($PRODUCTS as $idx => &$p) {
    $haystack = strtolower(($p['name'] ?? '') . ' ' . ($p['description'] ?? '') . ' ' . implode(' ', $p['tags'] ?? []));
    $work = [];
    if (str_contains($haystack, 'zardozi') || str_contains($haystack, 'dabka')) $work[] = 'Zardozi';
    if (str_contains($haystack, 'zari') || str_contains($haystack, 'brocade')) $work[] = 'Zari Weaving';
    if (str_contains($haystack, 'mirror') || str_contains($haystack, 'abhala')) $work[] = 'Mirror Work';
    if (str_contains($haystack, 'gota')) $work[] = 'Gota Patti';
    if (str_contains($haystack, 'sequin') || str_contains($haystack, 'bead')) $work[] = 'Sequin & Bead';
    if (str_contains($haystack, 'pearl')) $work[] = 'Pearl Trim';
    if (str_contains($haystack, 'kundan')) $work[] = 'Kundan Work';
    if (str_contains($haystack, 'embroider')) $work[] = 'Thread Embroidery';
    if (empty($work)) $work[] = 'Handloom Finish';
    $p['embroidery'] = array_values(array_unique($work));

    $sizesStr = implode(' ', $p['sizes'] ?? []);
    $p['custom_stitching'] = (stripos($sizesStr, 'Custom Fit') !== false || stripos($sizesStr, 'Unstitched') !== false || stripos($haystack, 'tailored') !== false);
    $p['discount_pct'] = (!empty($p['compare_usd']) && $p['compare_usd'] > $p['price_usd'])
        ? (int)round((($p['compare_usd'] - $p['price_usd']) / $p['compare_usd']) * 100)
        : 0;
    $p['popularity'] = (int)($p['reviews'] ?? 0) * (float)($p['rating'] ?? 4.5);
    $p['is_new'] = stripos((string)($p['badge'] ?? ''), 'new') !== false ? 1 : 0;
    $p['newest_rank'] = count($PRODUCTS) - $idx;
}
unset($p);

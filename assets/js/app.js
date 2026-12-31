/**
 * Maharani Collections — Interactive Storefront Engine
 * Handles Cart Drawer, Wishlist, USD/INR Currency Switcher,
 * Live Search Overlay, Quick View, Collection Filtering & PDP Controls
 */
(function () {
    'use strict';

    const CATALOG = Array.isArray(window.MC_CATALOG) ? window.MC_CATALOG : [];
    const FREE_SHIP_USD = Number(window.MC_FREE_SHIPPING_USD || 199);
    const USD_TO_INR = 84;

    const STORAGE_CART = 'mc_cart_v1';
    const STORAGE_WISH = 'mc_wish_v1';
    const STORAGE_CURR = 'mc_currency_v1';

    let cart = readStorage(STORAGE_CART, []);
    let wishlist = readStorage(STORAGE_WISH, []);
    let currency = localStorage.getItem(STORAGE_CURR) || 'USD';

    /* ---------- Helpers ---------- */
    function readStorage(key, fallback) {
        try {
            const raw = localStorage.getItem(key);
            return raw ? JSON.parse(raw) : fallback;
        } catch (err) {
            return fallback;
        }
    }

    function writeStorage(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
        } catch (err) {
            // ignore storage errors
        }
    }

    function findProduct(id) {
        return CATALOG.find(item => item.id === id) || null;
    }

    function formatPrice(usdAmount) {
        const val = Number(usdAmount || 0);
        if (currency === 'INR') {
            return '₹' + Math.round(val * USD_TO_INR).toLocaleString('en-IN');
        }
        return '$' + Math.round(val).toLocaleString('en-US');
    }

    function applyCurrencyToDOM() {
        document.querySelectorAll('[data-price-usd]').forEach(el => {
            el.textContent = formatPrice(el.dataset.priceUsd);
        });
        const sel = document.getElementById('mcCurrencySelect');
        if (sel && sel.value !== currency) {
            sel.value = currency;
        }
        const priceRange = document.getElementById('mcPriceRange');
        const priceLabel = document.getElementById('mcPriceRangeLabel');
        if (priceRange && priceLabel) {
            priceLabel.textContent = 'Up to ' + formatPrice(priceRange.value);
        }
        renderCart();
        renderWishlist();
    }

    function toast(message) {
        const wrap = document.getElementById('mcToasts');
        if (!wrap) return;
        const el = document.createElement('div');
        el.className = 'mc-toast';
        el.textContent = message;
        wrap.appendChild(el);
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transition = 'opacity 0.25s ease';
            setTimeout(() => el.remove(), 260);
        }, 2800);
    }

    /* ---------- Drawers & Modals ---------- */
    const backdrop = document.getElementById('mcBackdrop');

    function closeAllOverlays() {
        document.querySelectorAll('.mc-drawer.is-open').forEach(d => {
            d.classList.remove('is-open');
            d.setAttribute('aria-hidden', 'true');
        });
        document.querySelectorAll('.mc-modal').forEach(m => {
            m.hidden = true;
            m.setAttribute('aria-hidden', 'true');
        });
        const search = document.getElementById('mcSearchOverlay');
        if (search) {
            search.hidden = true;
            search.setAttribute('aria-hidden', 'true');
        }
        if (backdrop) backdrop.hidden = true;
        document.body.style.overflow = '';
    }

    function openDrawer(id) {
        closeAllOverlays();
        const drawer = document.getElementById(id);
        if (!drawer) return;
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        if (backdrop) backdrop.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function openModal(id) {
        closeAllOverlays();
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeAllOverlays);
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeAllOverlays();
    });

    /* ---------- Cart Engine ---------- */
    function addToCart(productId, size, qty = 1) {
        const prod = findProduct(productId);
        if (!prod) return;
        const chosenSize = size || (prod.sizes && prod.sizes[0]) || 'Standard';
        const existing = cart.find(line => line.id === productId && line.size === chosenSize);
        if (existing) {
            existing.qty += qty;
        } else {
            cart.push({ id: productId, size: chosenSize, qty });
        }
        writeStorage(STORAGE_CART, cart);
        renderCart();
        openDrawer('mcCartDrawer');
        toast(`Added "${prod.name}" to your bag`);
    }

    function updateCartQty(index, delta) {
        if (!cart[index]) return;
        cart[index].qty += delta;
        if (cart[index].qty <= 0) {
            cart.splice(index, 1);
        }
        writeStorage(STORAGE_CART, cart);
        renderCart();
    }

    function removeCartItem(index) {
        cart.splice(index, 1);
        writeStorage(STORAGE_CART, cart);
        renderCart();
    }

    function renderCart() {
        const countBadge = document.getElementById('mcCartCount');
        const drawerCount = document.getElementById('mcCartDrawerCount');
        const container = document.getElementById('mcCartItems');
        const footer = document.getElementById('mcCartFooter');
        const subtotalEl = document.getElementById('mcCartSubtotal');
        const shipMsg = document.getElementById('mcShippingMsg');
        const shipFill = document.getElementById('mcShippingFill');

        const totalQty = cart.reduce((sum, l) => sum + l.qty, 0);
        const subtotalUsd = cart.reduce((sum, l) => {
            const p = findProduct(l.id);
            return sum + (p ? p.price_usd * l.qty : 0);
        }, 0);

        if (countBadge) {
            countBadge.textContent = String(totalQty);
            countBadge.hidden = totalQty === 0;
        }
        if (drawerCount) drawerCount.textContent = `(${totalQty})`;

        if (shipMsg && shipFill) {
            const remaining = Math.max(0, FREE_SHIP_USD - subtotalUsd);
            const pct = Math.min(100, (subtotalUsd / FREE_SHIP_USD) * 100);
            shipFill.style.width = `${pct}%`;
            if (remaining === 0 && subtotalUsd > 0) {
                shipMsg.innerHTML = '✦ You unlocked <strong>complimentary US Express Shipping</strong>!';
            } else {
                shipMsg.innerHTML = `Add <strong>${formatPrice(remaining)}</strong> more for complimentary US Express Shipping.`;
            }
        }

        if (!container) return;

        if (cart.length === 0) {
            container.innerHTML = `
                <div class="mc-empty-state">
                    <span class="mc-empty-state__icon">❖</span>
                    <h4>Your bag is currently empty</h4>
                    <p>Explore heirloom silks, bridal lehengas, and festive silhouettes curated for your next celebration.</p>
                    <a href="collection.php" class="mc-btn mc-btn--primary">Explore Collections</a>
                </div>`;
            if (footer) footer.hidden = true;
            return;
        }

        container.innerHTML = cart.map((line, idx) => {
            const prod = findProduct(line.id);
            if (!prod) return '';
            const lineTotal = formatPrice(prod.price_usd * line.qty);
            return `
                <div class="mc-cart-item">
                    <img src="${prod.image}" alt="${prod.name}">
                    <div>
                        <a href="product.php?id=${encodeURIComponent(prod.id)}" class="mc-cart-item__title">${prod.name}</a>
                        <p class="mc-cart-item__meta">${prod.color} · ${line.size}</p>
                        <div class="mc-cart-item__row">
                            <div class="mc-mini-qty">
                                <button type="button" data-cart-dec="${idx}" aria-label="Decrease">−</button>
                                <span>${line.qty}</span>
                                <button type="button" data-cart-inc="${idx}" aria-label="Increase">+</button>
                            </div>
                            <strong>${lineTotal}</strong>
                        </div>
                        <button type="button" class="mc-remove-btn" data-cart-rem="${idx}">Remove</button>
                    </div>
                </div>`;
        }).join('');

        if (subtotalEl) subtotalEl.textContent = formatPrice(subtotalUsd);
        if (footer) footer.hidden = false;
    }

    /* ---------- Wishlist Engine ---------- */
    function toggleWishlist(id) {
        const prod = findProduct(id);
        if (!prod) return;
        const pos = wishlist.indexOf(id);
        if (pos >= 0) {
            wishlist.splice(pos, 1);
            toast(`Removed "${prod.name}" from favorites`);
        } else {
            wishlist.push(id);
            toast(`Saved "${prod.name}" to favorites`);
        }
        writeStorage(STORAGE_WISH, wishlist);
        syncWishlistButtons();
        renderWishlist();
    }

    function syncWishlistButtons() {
        document.querySelectorAll('.js-toggle-wish').forEach(btn => {
            const id = btn.dataset.id;
            btn.classList.toggle('is-wished', wishlist.includes(id));
        });
    }

    function renderWishlist() {
        const badge = document.getElementById('mcWishCount');
        const countEl = document.getElementById('mcWishDrawerCount');
        const wrap = document.getElementById('mcWishItems');

        if (badge) {
            badge.textContent = String(wishlist.length);
            badge.hidden = wishlist.length === 0;
        }
        if (countEl) countEl.textContent = `(${wishlist.length})`;
        if (!wrap) return;

        if (wishlist.length === 0) {
            wrap.innerHTML = `
                <div class="mc-empty-state">
                    <span class="mc-empty-state__icon">♡</span>
                    <h4>No saved pieces yet</h4>
                    <p>Tap the heart icon on any saree, lehenga, or jewellery suite to build your celebration shortlist.</p>
                    <a href="collection.php" class="mc-btn mc-btn--primary">Browse Catalog</a>
                </div>`;
            return;
        }

        wrap.innerHTML = wishlist.map(id => {
            const p = findProduct(id);
            if (!p) return '';
            return `
                <div class="mc-cart-item">
                    <img src="${p.image}" alt="${p.name}">
                    <div>
                        <a href="product.php?id=${encodeURIComponent(p.id)}" class="mc-cart-item__title">${p.name}</a>
                        <p class="mc-cart-item__meta">${p.category_label} · ${formatPrice(p.price_usd)}</p>
                        <div class="mc-cart-item__row">
                            <button type="button" class="mc-btn mc-btn--primary mc-btn--sm js-quick-add" data-id="${p.id}">Move to Bag</button>
                            <button type="button" class="mc-remove-btn" data-wish-rem="${p.id}">Remove</button>
                        </div>
                    </div>
                </div>`;
        }).join('');
    }

    /* ---------- Search Overlay ---------- */
    function renderSearchResults(query) {
        const box = document.getElementById('mcSearchResults');
        if (!box) return;
        const q = (query || '').trim().toLowerCase();
        const matches = q
            ? CATALOG.filter(p =>
                p.name.toLowerCase().includes(q) ||
                p.category_label.toLowerCase().includes(q) ||
                p.fabric.toLowerCase().includes(q) ||
                p.occasion.toLowerCase().includes(q) ||
                p.collection.toLowerCase().includes(q) ||
                (p.tags || []).some(t => t.toLowerCase().includes(q))
            )
            : CATALOG.slice(0, 6);

        if (matches.length === 0) {
            box.innerHTML = `<p style="grid-column:1/-1;color:var(--ink-muted);padding:24px 0;">No pieces matched "<strong>${query}</strong>". Try searching for Kanjivaram, Bridal, Pre-Draped, or Kundan.</p>`;
            return;
        }

        box.innerHTML = matches.slice(0, 9).map(p => `
            <a href="product.php?id=${encodeURIComponent(p.id)}" class="mc-search-hit">
                <img src="${p.image}" alt="${p.name}">
                <div>
                    <h4>${p.name}</h4>
                    <span>${formatPrice(p.price_usd)}</span>
                </div>
            </a>`).join('');
    }

    /* ---------- Quick View Modal ---------- */
    function openQuickView(id) {
        const p = findProduct(id);
        const content = document.getElementById('mcQuickViewContent');
        if (!p || !content) return;
        content.innerHTML = `
            <div class="mc-qv-img">
                <img src="${p.image}" alt="${p.name}">
            </div>
            <div class="mc-qv-info">
                <p class="mc-eyebrow">${p.category_label} · ${p.fabric}</p>
                <h3>${p.name}</h3>
                <div class="mc-pdp__price-row" style="margin-bottom:8px;">
                    <span class="mc-pdp__price">${formatPrice(p.price_usd)}</span>
                    ${p.compare_usd ? `<span class="mc-price-compare">${formatPrice(p.compare_usd)}</span>` : ''}
                </div>
                <p>${p.description}</p>
                <div style="margin-bottom:16px;">
                    <span style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:8px;">Select Size</span>
                    <div class="mc-size-grid">
                        ${p.sizes.slice(0, 5).map((s, i) => `<button type="button" class="mc-size-pill ${i === 0 ? 'is-active' : ''} js-qv-size" data-size="${s}">${s}</button>`).join('')}
                    </div>
                </div>
                <div style="display:grid;gap:10px;">
                    <button type="button" class="mc-btn mc-btn--primary mc-btn--full" id="mcQvAddBtn" data-id="${p.id}">Add to Bag</button>
                    <a href="product.php?id=${encodeURIComponent(p.id)}" class="mc-btn mc-btn--outline mc-btn--full">View Full Details</a>
                </div>
            </div>`;
        openModal('mcQuickViewModal');
    }

    /* ---------- Homepage Quick Filter Tabs ---------- */
    document.querySelectorAll('.js-home-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.js-home-tab').forEach(t => t.classList.remove('is-active'));
            tab.classList.add('is-active');
            const filter = tab.dataset.filter;
            document.querySelectorAll('#mcHomeProductGrid .mc-grid-item').forEach(item => {
                item.hidden = filter !== 'all' && item.dataset.category !== filter;
            });
        });
    });

    /* ---------- Collection Page Multi-Facet Filter Engine ---------- */
    function initCollectionFilters() {
        const layout = document.querySelector('.mc-col-layout');
        const grid = document.getElementById('mcCollectionGrid');
        if (!layout || !grid) return;

        const priceRange = document.getElementById('mcPriceRange');
        const priceLabel = document.getElementById('mcPriceRangeLabel');
        const sortSelect = document.getElementById('mcSortSelect');
        const pageSizeSelect = document.getElementById('mcPageSize');
        const subcategorySelect = document.getElementById('mcSubcategorySelect');
        const discountSelect = document.getElementById('mcDiscountSelect');
        const ratingSelect = document.getElementById('mcRatingSelect');
        const saleToggle = document.getElementById('mcSaleOnlyToggle');
        const madeToOrderToggle = document.getElementById('mcMadeToOrderToggle');
        const customStitchToggle = document.getElementById('mcCustomStitchToggle');
        const paginationEl = document.getElementById('mcPagination');
        const countEl = document.getElementById('mcResultCount');
        const emptyEl = document.getElementById('mcColEmpty');
        const chipsEl = document.getElementById('mcActiveChips');
        const browseStrip = document.getElementById('mcBrowseStrip');
        const navIndex = window.MC_NAV_INDEX || { categories: {}, subcategories: {}, collections: {} };
        let currentPage = 1;

        const params = new URLSearchParams(window.location.search);
        let activeCollection = layout.dataset.initCollection || params.get('collection') || '';
        let activeSubcategory = layout.dataset.initSubcategory || params.get('subcategory') || '';
        let activeShopper = layout.dataset.initShopper || params.get('shopper') || '';
        const initBrowse = layout.dataset.initBrowse || params.get('browse') || '';
        const initMinPriceRaw = layout.dataset.initMinPrice || params.get('min_price') || '';
        let activeMinPrice = initMinPriceRaw && !Number.isNaN(Number(initMinPriceRaw)) ? Number(initMinPriceRaw) : 0;
        const initMaxPriceRaw = layout.dataset.initMaxPrice || params.get('max_price') || '';
        const initMaxPrice = initMaxPriceRaw && !Number.isNaN(Number(initMaxPriceRaw)) ? Number(initMaxPriceRaw) : 0;
        const initSale = (layout.dataset.initSale || params.get('sale') || '') === '1';

        if (initMaxPrice > 0 && priceRange) {
            const clamped = Math.max(Number(priceRange.min), Math.min(Number(priceRange.max), initMaxPrice));
            priceRange.value = String(clamped);
        }
        if (initSale && saleToggle) {
            saleToggle.checked = true;
        }

        // Pre-check checkboxes matching URL parameters
        const initPairs = [
            ['category', layout.dataset.initCategory || params.get('category')],
            ['occasion', layout.dataset.initOccasion || params.get('occasion')],
            ['fabric', layout.dataset.initFabric || params.get('fabric')],
            ['color', layout.dataset.initColor || params.get('color')],
            ['tag', layout.dataset.initTag || params.get('tag')],
        ];
        initPairs.forEach(([facet, val]) => {
            if (!val) return;
            document.querySelectorAll(`.js-filter-input[data-facet="${facet}"]`).forEach(input => {
                if (input.value.toLowerCase() === val.toLowerCase()) {
                    input.checked = true;
                }
            });
        });

        const initSort = params.get('sort');
        if (initSort && sortSelect && Array.from(sortSelect.options).some(o => o.value === initSort)) {
            sortSelect.value = initSort;
        }

        // Update hero title/subtitle/breadcrumb dynamically for static GitHub Pages URLs
        const titleEl = document.getElementById('mcColTitle');
        const subEl = document.getElementById('mcColSub');
        const crumbEl = document.getElementById('mcColCrumb');
        function setHeading(title, sub) {
            if (titleEl && title) titleEl.textContent = title;
            if (crumbEl && title) crumbEl.textContent = title;
            if (subEl && sub) subEl.textContent = sub;
        }
        const initCatVal = layout.dataset.initCategory || params.get('category') || '';
        const initOccVal = layout.dataset.initOccasion || params.get('occasion') || '';
        const initColVal = layout.dataset.initColor || params.get('color') || '';
        const initFabVal = layout.dataset.initFabric || params.get('fabric') || '';
        const initTagVal = layout.dataset.initTag || params.get('tag') || '';

        if (activeSubcategory && navIndex.subcategories && navIndex.subcategories[activeSubcategory]) {
            const meta = navIndex.subcategories[activeSubcategory];
            setHeading(meta.title, meta.subtitle);
        } else if (initCatVal && initMaxPrice > 0 && navIndex.categories && navIndex.categories[initCatVal]) {
            const meta = navIndex.categories[initCatVal];
            setHeading(`${meta.title} Under $${initMaxPrice}`, `Curated ${meta.title.toLowerCase()} priced thoughtfully at or under $${initMaxPrice}.`);
        } else if (initCatVal && navIndex.categories && navIndex.categories[initCatVal]) {
            const meta = navIndex.categories[initCatVal];
            setHeading(meta.title, meta.subtitle);
        } else if (initSale) {
            setHeading('Sale & Discount', 'Limited-time markdowns on selected sarees, lehengas, salwar suits, and festive accessories.');
        } else if (activeCollection && navIndex.collections && navIndex.collections[activeCollection]) {
            const meta = navIndex.collections[activeCollection];
            setHeading(meta.title, meta.subtitle);
        } else if (initOccVal) {
            setHeading(`${initOccVal} Edit`, `Curated silhouettes tailored for unforgettable ${initOccVal.toLowerCase()} celebrations.`);
        } else if (initColVal) {
            setHeading(`${initColVal} Edit`, `Handpicked ensembles styled in timeless ${initColVal.toLowerCase()} tones.`);
        } else if (initFabVal) {
            setHeading(`${initFabVal} Edit`, `Authentic silhouettes crafted in ${initFabVal.toLowerCase()}.`);
        } else if (initBrowse === 'occasion') {
            setHeading('Shop by Occasion', 'Select a celebration to discover curated bridal, reception, sangeet, and festive ensembles.');
        } else if (initBrowse === 'colour') {
            setHeading('Shop by Colour', 'Explore palettes ranging from heirloom crimson and emerald to luminous ivory gold.');
        } else if (initBrowse === 'fabric') {
            setHeading('Shop by Fabric', 'Browse pure Kanjivaram, Banarasi, Chanderi, velvet, georgette, raw silk, and tissue weaves.');
        } else if (initBrowse === 'budget') {
            setHeading('Shop by Budget', 'Filter handcrafted Indian couture effortlessly across everyday, festive, and bridal price tiers.');
        } else if (activeShopper) {
            const label = activeShopper.replace(/-/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
            setHeading(`Shop for ${label}`, `Curated silhouettes tailored specially for ${label.toLowerCase()} styling.`);
        } else if (activeMinPrice > 0 && initMaxPrice > 0) {
            setHeading(`$${activeMinPrice} – $${initMaxPrice}`, `Handcrafted Indian couture curated within the $${activeMinPrice} to $${initMaxPrice} price range.`);
        } else if (activeMinPrice > 0) {
            setHeading(`Luxury ($${activeMinPrice}+)`, `Heirloom bridal and handloom pieces priced at $${activeMinPrice} and above.`);
        } else if (initTagVal) {
            setHeading(initTagVal, `Handpicked pieces tagged "${initTagVal}" from our seasonal archive.`);
        }

        // Render guided quick-browse chips when user picks Shop by Occasion / Colour / Fabric / Budget
        if (browseStrip && initBrowse) {
            const isStaticHtml = window.location.pathname.endsWith('.html');
            const colBase = isStaticHtml ? 'collection.html' : 'collection.php';
            let label = '';
            let items = [];
            if (initBrowse === 'occasion') {
                label = 'Occasion:';
                items = Array.from(new Set(CATALOG.map(p => p.occasion))).sort()
                    .map(v => ({ text: v, href: `${colBase}?occasion=${encodeURIComponent(v)}` }));
            } else if (initBrowse === 'colour') {
                label = 'Colour:';
                const colorMap = new Map();
                CATALOG.forEach(p => { if (!colorMap.has(p.color)) colorMap.set(p.color, p.color_hex); });
                items = Array.from(colorMap.entries()).sort((a, b) => a[0].localeCompare(b[0]))
                    .map(([v, hex]) => ({ text: v, hex, href: `${colBase}?color=${encodeURIComponent(v)}` }));
            } else if (initBrowse === 'fabric') {
                label = 'Fabric:';
                items = Array.from(new Set(CATALOG.map(p => p.fabric))).sort()
                    .map(v => ({ text: v, href: `${colBase}?fabric=${encodeURIComponent(v)}` }));
            } else if (initBrowse === 'budget') {
                label = 'Budget:';
                items = [
                    { text: 'Under $199', href: `${colBase}?max_price=199` },
                    { text: 'Under $250', href: `${colBase}?max_price=250` },
                    { text: 'Under $400', href: `${colBase}?max_price=400` },
                    { text: 'Luxury ($400+)', href: `${colBase}?collection=bridal` },
                    { text: 'Sale & Discount', href: `${colBase}?sale=1` },
                ];
            }
            if (items.length) {
                browseStrip.hidden = false;
                browseStrip.innerHTML = `<span class="mc-browse-strip__label">${label}</span>` +
                    items.map(it => {
                        const dot = it.hex ? `<span class="mc-browse-dot" style="background:${it.hex}"></span>` : '';
                        return `<a href="${it.href}" class="mc-browse-pill">${dot}${it.text}</a>`;
                    }).join('');
            }
        }

        function matchesCollection(p, col) {
            if (!col) return true;
            if (col === 'new-arrivals') return /new/i.test(p.badge || '');
            if (col === 'bestsellers') return /bestseller/i.test(p.badge || '') || Number(p.rating) >= 4.9;
            if (col === 'ready-to-ship') return (p.tags || []).includes('Ready to Ship');
            return p.collection === col;
        }

        function applyFilters(resetPage = false) {
            if (resetPage) currentPage = 1;
            const facets = { category: [], occasion: [], fabric: [], color: [], tag: [], size: [], embroidery: [] };
            document.querySelectorAll('.js-filter-input:checked').forEach(input => {
                if (facets[input.dataset.facet]) {
                    facets[input.dataset.facet].push(input.value);
                }
            });
            const selectedSub = subcategorySelect ? subcategorySelect.value : activeSubcategory;
            const minDiscount = discountSelect ? Number(discountSelect.value) : 0;
            const minRating = ratingSelect ? Number(ratingSelect.value) : 0;
            const maxPrice = priceRange ? Number(priceRange.value) : 9999;
            const saleOnly = saleToggle ? saleToggle.checked : false;
            const mtoOnly = madeToOrderToggle ? madeToOrderToggle.checked : false;
            const customStitchOnly = customStitchToggle ? customStitchToggle.checked : false;
            if (priceLabel) priceLabel.textContent = 'Up to ' + formatPrice(maxPrice);

            let filtered = CATALOG.filter(p => {
                if (activeCollection && !matchesCollection(p, activeCollection)) return false;
                if (selectedSub && !(p.subcategories || []).includes(selectedSub)) return false;
                if (activeShopper && !(p.shoppers || []).includes(activeShopper)) return false;
                if (facets.category.length) {
                    const pCats = [p.category, ...(p.alt_categories || [])];
                    if (!facets.category.some(c => pCats.includes(c))) return false;
                }
                if (facets.occasion.length && !facets.occasion.includes(p.occasion)) return false;
                if (facets.fabric.length && !facets.fabric.includes(p.fabric)) return false;
                if (facets.color.length && !facets.color.includes(p.color)) return false;
                if (facets.tag.length && !facets.tag.every(t => (p.tags || []).includes(t))) return false;
                if (facets.size.length) {
                    const pSizes = (p.sizes || []).map(s => String(s).replace(/\s*\(.*?\)/, '').trim());
                    if (!facets.size.some(s => pSizes.includes(s))) return false;
                }
                if (facets.embroidery.length) {
                    const pEmb = p.embroidery || [];
                    if (!facets.embroidery.some(e => pEmb.includes(e))) return false;
                }
                if (mtoOnly && (p.tags || []).includes('Ready to Ship')) return false;
                if (customStitchOnly && !p.custom_stitching) return false;
                if (minRating > 0 && Number(p.rating) < minRating) return false;
                const disc = Number(p.discount_pct || 0);
                if (minDiscount > 0 && disc < minDiscount) return false;
                if (saleOnly && !(p.compare_usd && Number(p.compare_usd) > Number(p.price_usd))) return false;
                if (activeMinPrice > 0 && p.price_usd < activeMinPrice) return false;
                if (p.price_usd > maxPrice) return false;
                return true;
            });

            const sortBy = sortSelect ? sortSelect.value : 'featured';
            if (sortBy === 'newest') filtered.sort((a, b) => (Number(b.is_new || 0) - Number(a.is_new || 0)) || (Number(b.newest_rank || 0) - Number(a.newest_rank || 0)));
            if (sortBy === 'bestselling') filtered.sort((a, b) => (Number(b.reviews || 0) - Number(a.reviews || 0)));
            if (sortBy === 'popularity') filtered.sort((a, b) => (Number(b.popularity || 0) - Number(a.popularity || 0)));
            if (sortBy === 'price-asc') filtered.sort((a, b) => a.price_usd - b.price_usd);
            if (sortBy === 'price-desc') filtered.sort((a, b) => b.price_usd - a.price_usd);

            const pageSize = pageSizeSelect ? Math.max(1, Number(pageSizeSelect.value)) : 9;
            const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
            if (currentPage > totalPages) currentPage = totalPages;
            const start = (currentPage - 1) * pageSize;
            const pageItems = filtered.slice(start, start + pageSize);

            const orderMap = new Map(pageItems.map((item, i) => [item.id, i]));
            const cards = Array.from(grid.querySelectorAll('.mc-card'));
            cards.forEach(card => {
                const pid = card.dataset.productId;
                const visible = orderMap.has(pid);
                card.hidden = !visible;
                card.style.order = visible ? String(orderMap.get(pid)) : '999';
            });

            if (countEl) {
                const shown = filtered.length === 0 ? '0 pieces' : `Showing ${start + 1}–${Math.min(start + pageItems.length, filtered.length)} of ${filtered.length} ${filtered.length === 1 ? 'piece' : 'pieces'}`;
                countEl.textContent = shown;
            }
            if (emptyEl) emptyEl.hidden = filtered.length > 0;

            if (paginationEl) {
                if (totalPages <= 1) {
                    paginationEl.hidden = true;
                    paginationEl.innerHTML = '';
                } else {
                    paginationEl.hidden = false;
                    let html = `<button type="button" class="mc-page-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>← Prev</button>`;
                    for (let i = 1; i <= totalPages; i++) {
                        html += `<button type="button" class="mc-page-btn ${i === currentPage ? 'is-active' : ''}" data-page="${i}">${i}</button>`;
                    }
                    html += `<button type="button" class="mc-page-btn" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>Next →</button>`;
                    paginationEl.innerHTML = html;
                    paginationEl.querySelectorAll('.mc-page-btn').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const next = Number(btn.dataset.page);
                            if (next < 1 || next > totalPages || next === currentPage) return;
                            currentPage = next;
                            applyFilters(false);
                            grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        });
                    });
                }
            }

            if (chipsEl) {
                const chipList = [];
                if (activeCollection) chipList.push(`<span class="mc-chip">Edit: ${activeCollection}</span>`);
                if (selectedSub) {
                    const subMeta = navIndex.subcategories && navIndex.subcategories[selectedSub];
                    chipList.push(`<span class="mc-chip">${subMeta ? subMeta.title : selectedSub}</span>`);
                }
                if (activeShopper) {
                    const sLabel = activeShopper.replace(/-/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
                    chipList.push(`<span class="mc-chip">For: ${sLabel}</span>`);
                }
                if (activeMinPrice > 0) chipList.push(`<span class="mc-chip">From ${formatPrice(activeMinPrice)}</span>`);
                if (saleOnly) chipList.push(`<span class="mc-chip">Sale &amp; Discount</span>`);
                if (mtoOnly) chipList.push(`<span class="mc-chip">Made to Order</span>`);
                if (customStitchOnly) chipList.push(`<span class="mc-chip">Custom Stitching</span>`);
                if (minDiscount > 0) chipList.push(`<span class="mc-chip">${minDiscount}%+ Off</span>`);
                if (minRating > 0) chipList.push(`<span class="mc-chip">${minRating}★+</span>`);
                if (priceRange && Number(priceRange.value) < Number(priceRange.max)) {
                    chipList.push(`<span class="mc-chip">Under ${formatPrice(maxPrice)}</span>`);
                }
                Object.values(facets).flat().forEach(val => chipList.push(`<span class="mc-chip">${val}</span>`));
                chipsEl.innerHTML = chipList.join('');
            }
        }

        function resetAll() {
            activeCollection = '';
            activeSubcategory = '';
            activeShopper = '';
            activeMinPrice = 0;
            currentPage = 1;
            document.querySelectorAll('.js-filter-input').forEach(i => { i.checked = false; });
            if (subcategorySelect) subcategorySelect.value = '';
            if (discountSelect) discountSelect.value = '0';
            if (ratingSelect) ratingSelect.value = '0';
            if (saleToggle) saleToggle.checked = false;
            if (madeToOrderToggle) madeToOrderToggle.checked = false;
            if (customStitchToggle) customStitchToggle.checked = false;
            if (priceRange) priceRange.value = priceRange.max || 900;
            if (sortSelect) sortSelect.value = 'featured';
            if (browseStrip) browseStrip.hidden = true;
            setHeading('All Collections', 'Explore handcrafted sarees, bridal lehengas, Anarkali suits, Indo-Western couture, blouses, dupattas, menswear, and Kundan accessories.');
            applyFilters(true);
        }

        document.querySelectorAll('.js-filter-input').forEach(el => el.addEventListener('change', () => applyFilters(true)));
        if (subcategorySelect) subcategorySelect.addEventListener('change', () => { activeSubcategory = subcategorySelect.value; applyFilters(true); });
        if (discountSelect) discountSelect.addEventListener('change', () => applyFilters(true));
        if (ratingSelect) ratingSelect.addEventListener('change', () => applyFilters(true));
        if (saleToggle) saleToggle.addEventListener('change', () => applyFilters(true));
        if (madeToOrderToggle) madeToOrderToggle.addEventListener('change', () => applyFilters(true));
        if (customStitchToggle) customStitchToggle.addEventListener('change', () => applyFilters(true));
        if (priceRange) priceRange.addEventListener('input', () => applyFilters(true));
        if (sortSelect) sortSelect.addEventListener('change', () => applyFilters(true));
        if (pageSizeSelect) pageSizeSelect.addEventListener('change', () => applyFilters(true));
        document.getElementById('mcClearFilters')?.addEventListener('click', resetAll);
        document.getElementById('mcEmptyReset')?.addEventListener('click', resetAll);

        // Mobile filter panel toggle
        const panel = document.getElementById('mcFilterPanel');
        document.getElementById('mcFilterToggle')?.addEventListener('click', () => panel?.classList.add('is-open'));
        document.getElementById('mcFilterClose')?.addEventListener('click', () => panel?.classList.remove('is-open'));

        applyFilters();
    }

    /* ---------- PDP Interactions ---------- */
    function initPDP() {
        const mainImg = document.getElementById('mcPdpMainImg');
        document.querySelectorAll('.js-pdp-thumb').forEach(thumb => {
            thumb.addEventListener('click', () => {
                document.querySelectorAll('.js-pdp-thumb').forEach(t => t.classList.remove('is-active'));
                thumb.classList.add('is-active');
                if (mainImg) mainImg.src = thumb.dataset.src;
            });
        });

        let selectedSize = document.querySelector('.js-pdp-size.is-active')?.dataset.size || '';
        document.querySelectorAll('.js-pdp-size').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.js-pdp-size').forEach(b => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                selectedSize = btn.dataset.size;
            });
        });

        const qtyInput = document.getElementById('mcQtyInput');
        document.getElementById('mcQtyMinus')?.addEventListener('click', () => {
            if (!qtyInput) return;
            qtyInput.value = String(Math.max(1, Number(qtyInput.value) - 1));
        });
        document.getElementById('mcQtyPlus')?.addEventListener('click', () => {
            if (!qtyInput) return;
            qtyInput.value = String(Math.min(10, Number(qtyInput.value) + 1));
        });

        document.querySelector('.js-pdp-add')?.addEventListener('click', e => {
            const id = e.currentTarget.dataset.id;
            const qty = qtyInput ? Number(qtyInput.value) : 1;
            addToCart(id, selectedSize, qty);
        });

        document.getElementById('mcZipForm')?.addEventListener('submit', e => {
            e.preventDefault();
            const zip = document.getElementById('mcZipInput')?.value.trim();
            const res = document.getElementById('mcZipResult');
            if (!zip || !res) return;
            res.hidden = false;
            const isIndiaPin = /^\d{6}$/.test(zip);
            res.textContent = isIndiaPin
                ? `✓ Express international delivery available to PIN ${zip} (est. 6–8 business days).`
                : `✓ Express US delivery available to ZIP ${zip} (est. 3–5 business days, free over ${formatPrice(FREE_SHIP_USD)}).`;
        });
    }

    /* ---------- Global Delegated Click Events ---------- */
    document.addEventListener('click', e => {
        const closeDrawerBtn = e.target.closest('[data-close-drawer]');
        if (closeDrawerBtn) {
            closeAllOverlays();
            return;
        }
        const closeModalBtn = e.target.closest('[data-close-modal]');
        if (closeModalBtn) {
            closeAllOverlays();
            return;
        }
        if (e.target.classList.contains('mc-modal')) {
            closeAllOverlays();
            return;
        }
        const wishBtn = e.target.closest('.js-toggle-wish');
        if (wishBtn) {
            toggleWishlist(wishBtn.dataset.id);
            return;
        }
        const quickAddBtn = e.target.closest('.js-quick-add');
        if (quickAddBtn) {
            addToCart(quickAddBtn.dataset.id, null, 1);
            return;
        }
        const quickViewBtn = e.target.closest('.js-quick-view');
        if (quickViewBtn) {
            openQuickView(quickViewBtn.dataset.id);
            return;
        }
        const sizeGuideBtn = e.target.closest('.js-open-size-guide');
        if (sizeGuideBtn) {
            e.preventDefault();
            openModal('mcSizeGuideModal');
            return;
        }
        const storeBtn = e.target.closest('.js-open-store-modal');
        if (storeBtn) {
            e.preventDefault();
            openModal('mcStoreModal');
            return;
        }
        const qvSizeBtn = e.target.closest('.js-qv-size');
        if (qvSizeBtn) {
            qvSizeBtn.parentElement.querySelectorAll('.js-qv-size').forEach(b => b.classList.remove('is-active'));
            qvSizeBtn.classList.add('is-active');
            return;
        }
        if (e.target.id === 'mcQvAddBtn') {
            const modal = document.getElementById('mcQuickViewModal');
            const size = modal?.querySelector('.js-qv-size.is-active')?.dataset.size || null;
            addToCart(e.target.dataset.id, size, 1);
            return;
        }
        if (e.target.dataset.cartInc !== undefined) {
            updateCartQty(Number(e.target.dataset.cartInc), 1);
            return;
        }
        if (e.target.dataset.cartDec !== undefined) {
            updateCartQty(Number(e.target.dataset.cartDec), -1);
            return;
        }
        if (e.target.dataset.cartRem !== undefined) {
            removeCartItem(Number(e.target.dataset.cartRem));
            return;
        }
        if (e.target.dataset.wishRem) {
            toggleWishlist(e.target.dataset.wishRem);
            return;
        }
        const chip = e.target.closest('.js-search-chip');
        if (chip) {
            const input = document.getElementById('mcSearchInput');
            if (input) {
                input.value = chip.dataset.q;
                renderSearchResults(input.value);
            }
        }
    });

    /* ---------- Wire Header Triggers ---------- */
    document.getElementById('mcCartOpen')?.addEventListener('click', () => openDrawer('mcCartDrawer'));
    document.getElementById('mcWishOpen')?.addEventListener('click', () => openDrawer('mcWishDrawer'));
    document.getElementById('mcMobileMenuOpen')?.addEventListener('click', () => openDrawer('mcMobileDrawer'));

    document.getElementById('mcSearchOpen')?.addEventListener('click', () => {
        closeAllOverlays();
        const ov = document.getElementById('mcSearchOverlay');
        if (!ov) return;
        ov.hidden = false;
        ov.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        const input = document.getElementById('mcSearchInput');
        renderSearchResults(input?.value || '');
        setTimeout(() => input?.focus(), 60);
    });
    document.getElementById('mcSearchClose')?.addEventListener('click', closeAllOverlays);
    document.getElementById('mcSearchInput')?.addEventListener('input', e => renderSearchResults(e.target.value));

    document.getElementById('mcCurrencySelect')?.addEventListener('change', e => {
        currency = e.target.value;
        localStorage.setItem(STORAGE_CURR, currency);
        applyCurrencyToDOM();
        toast(`Prices updated to ${currency}`);
    });

    document.getElementById('mcCheckoutBtn')?.addEventListener('click', () => {
        toast('Demo checkout ready — connect Stripe/Shopify checkout to go live!');
    });

    document.getElementById('mcNewsletterForm')?.addEventListener('submit', e => {
        e.preventDefault();
        const input = document.getElementById('mcNewsletterEmail');
        if (input) input.value = '';
        toast('Welcome to Maharani Collections — private preview access confirmed.');
    });

    // Subtle header shadow on scroll
    const header = document.getElementById('mcHeader');
    window.addEventListener('scroll', () => {
        header?.classList.toggle('is-scrolled', window.scrollY > 12);
    }, { passive: true });

    /* ---------- Featured Stacked Coverflow Carousel ---------- */
    function initCoverflow() {
        const root = document.getElementById('mcCoverflow');
        if (!root) return;
        const cards = Array.from(root.querySelectorAll('.mc-cf-card'));
        const prevBtn = document.getElementById('mcCfPrev');
        const nextBtn = document.getElementById('mcCfNext');
        const dotsWrap = document.getElementById('mcCfDots');
        const total = cards.length;
        if (total === 0) return;

        let active = 0;
        let timer = null;
        let touchStartX = 0;

        if (dotsWrap) {
            dotsWrap.innerHTML = cards.map((_, i) =>
                `<button type="button" class="mc-cf-dot${i === 0 ? ' is-active' : ''}" data-cf-dot="${i}" aria-label="Go to slide ${i + 1}"></button>`
            ).join('');
        }

        function relativeOffset(idx, center) {
            let diff = idx - center;
            const half = Math.floor(total / 2);
            if (diff > half) diff -= total;
            if (diff < -half) diff += total;
            return diff;
        }

        function render() {
            cards.forEach((card, i) => {
                const offset = relativeOffset(i, active);
                if (offset >= -2 && offset <= 2) {
                    card.setAttribute('data-pos', String(offset));
                    card.setAttribute('aria-hidden', offset === 0 ? 'false' : 'true');
                } else {
                    card.setAttribute('data-pos', 'hidden');
                    card.setAttribute('aria-hidden', 'true');
                }
            });
            dotsWrap?.querySelectorAll('.mc-cf-dot').forEach((dot, i) => {
                dot.classList.toggle('is-active', i === active);
            });
        }

        function go(nextIndex) {
            active = ((nextIndex % total) + total) % total;
            render();
        }

        function startAuto() {
            stopAuto();
            timer = setInterval(() => go(active + 1), 4600);
        }

        function stopAuto() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        prevBtn?.addEventListener('click', () => { go(active - 1); startAuto(); });
        nextBtn?.addEventListener('click', () => { go(active + 1); startAuto(); });

        cards.forEach((card, i) => {
            card.addEventListener('click', e => {
                if (i !== active) {
                    e.preventDefault();
                    go(i);
                    startAuto();
                }
            });
        });

        dotsWrap?.addEventListener('click', e => {
            const dot = e.target.closest('[data-cf-dot]');
            if (!dot) return;
            go(Number(dot.dataset.cfDot));
            startAuto();
        });

        root.addEventListener('keydown', e => {
            if (e.key === 'ArrowLeft') { go(active - 1); startAuto(); }
            if (e.key === 'ArrowRight') { go(active + 1); startAuto(); }
        });

        root.addEventListener('mouseenter', stopAuto);
        root.addEventListener('mouseleave', startAuto);

        root.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].clientX;
            stopAuto();
        }, { passive: true });

        root.addEventListener('touchend', e => {
            const dx = e.changedTouches[0].clientX - touchStartX;
            if (Math.abs(dx) > 40) {
                go(dx < 0 ? active + 1 : active - 1);
            }
            startAuto();
        }, { passive: true });

        render();
        startAuto();
    }

    /* ---------- Cinematic Hero Video / Multi-Slide Carousel ---------- */
    function initHeroSlider() {
        const root = document.getElementById('mcHeroSlider');
        if (!root) return;
        const slides = Array.from(root.querySelectorAll('.mc-hero-slide'));
        const navBtns = Array.from(root.querySelectorAll('[data-hero-go]'));
        const prevBtn = document.getElementById('mcHeroPrev');
        const nextBtn = document.getElementById('mcHeroNext');
        const pauseBtn = document.getElementById('mcHeroPause');
        const pauseIcon = document.getElementById('mcHeroPauseIcon');
        const total = slides.length;
        if (total <= 1) return;

        const SLIDE_MS = 6000;
        let current = 0;
        let paused = false;
        let timer = null;
        let touchStartX = 0;

        function syncVideos(activeIdx) {
            slides.forEach((slide, i) => {
                const video = slide.querySelector('video');
                if (!video) return;
                if (i === activeIdx && !paused) {
                    video.play().catch(() => {});
                } else {
                    video.pause();
                }
            });
        }

        function resetProgressAnim(btn) {
            const fill = btn?.querySelector('.mc-hero-prog-fill');
            if (!fill) return;
            fill.style.animation = 'none';
            // Force reflow so the progress bar restarts smoothly from 0
            void fill.offsetWidth;
            fill.style.animation = '';
        }

        function show(index) {
            current = ((index % total) + total) % total;
            slides.forEach((slide, i) => {
                const active = i === current;
                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            });
            navBtns.forEach((btn, i) => {
                const active = i === current;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
                if (active) resetProgressAnim(btn);
            });
            syncVideos(current);
            schedule();
        }

        function schedule() {
            if (timer) {
                clearTimeout(timer);
                timer = null;
            }
            if (!paused) {
                timer = setTimeout(() => show(current + 1), SLIDE_MS);
            }
        }

        function setPaused(nextState) {
            paused = nextState;
            root.classList.toggle('is-paused', paused);
            if (pauseIcon) pauseIcon.textContent = paused ? '▶' : '❚❚';
            if (pauseBtn) pauseBtn.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
            syncVideos(current);
            schedule();
        }

        prevBtn?.addEventListener('click', () => show(current - 1));
        nextBtn?.addEventListener('click', () => show(current + 1));
        pauseBtn?.addEventListener('click', () => setPaused(!paused));

        navBtns.forEach(btn => {
            btn.addEventListener('click', () => show(Number(btn.dataset.heroGo)));
        });

        root.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].clientX;
        }, { passive: true });

        root.addEventListener('touchend', e => {
            const dx = e.changedTouches[0].clientX - touchStartX;
            if (Math.abs(dx) > 45) {
                show(dx < 0 ? current + 1 : current - 1);
            }
        }, { passive: true });

        show(0);
    }

    /* ---------- Advanced Mega Menu Tabs & Keyboard Access ---------- */
    function initMegaMenu() {
        document.querySelectorAll('.mc-mega--advanced').forEach(panel => {
            const tabs = panel.querySelectorAll('.mc-mega-tab');
            const main = panel.querySelector('.mc-mega-adv__main');
            const sections = panel.querySelectorAll('[data-mega-section]');
            const cols = panel.querySelectorAll('.mc-mega-adv__col');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const target = tab.dataset.megaTab;
                    tabs.forEach(t => {
                        const active = t === tab;
                        t.classList.toggle('is-active', active);
                        t.setAttribute('aria-selected', active ? 'true' : 'false');
                    });

                    if (target === 'all') {
                        main?.classList.remove('is-filtered');
                        sections.forEach(sec => { sec.hidden = false; });
                        cols.forEach(col => { col.hidden = false; });
                    } else {
                        main?.classList.add('is-filtered');
                        sections.forEach(sec => {
                            sec.hidden = sec.dataset.megaSection !== target;
                        });
                        cols.forEach(col => {
                            const hasVisible = Array.from(col.querySelectorAll('[data-mega-section]')).some(s => !s.hidden);
                            col.hidden = !hasVisible;
                        });
                    }
                });
            });
        });

        // Keyboard Escape closes open mega menu and restores on next hover
        document.addEventListener('keydown', e => {
            if (e.key !== 'Escape') return;
            document.querySelectorAll('.mc-nav__item.has-mega').forEach(li => {
                li.classList.add('is-closed');
                li.querySelector('.mc-nav__link')?.setAttribute('aria-expanded', 'false');
            });
        });

        document.querySelectorAll('.mc-nav__item.has-mega').forEach(li => {
            const link = li.querySelector('.mc-nav__link');
            li.addEventListener('mouseenter', () => {
                li.classList.remove('is-closed');
                link?.setAttribute('aria-expanded', 'true');
            });
            li.addEventListener('mouseleave', () => {
                li.classList.remove('is-closed');
                link?.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* ---------- Product Card Inline Gallery Dots ---------- */
    document.addEventListener('click', e => {
        const dot = e.target.closest('.js-card-gallery-dot');
        if (!dot) return;
        e.preventDefault();
        e.stopPropagation();
        const card = dot.closest('.mc-card');
        if (!card) return;
        const primaryImg = card.querySelector('.mc-card__img--primary');
        if (primaryImg && dot.dataset.src) {
            primaryImg.src = dot.dataset.src;
        }
        card.querySelectorAll('.js-card-gallery-dot').forEach(d => d.classList.remove('is-active'));
        dot.classList.add('is-active');
    });

    /* ---------- Boot ---------- */
    initMegaMenu();
    syncWishlistButtons();
    applyCurrencyToDOM();
    initHeroSlider();
    initCoverflow();
    initCollectionFilters();
    initPDP();
})();

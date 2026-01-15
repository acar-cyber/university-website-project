<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bebek Ürünleri - LCW</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        
        .category-page {
            padding: 40px 60px;
            min-height: calc(100vh - var(--header-offset) - 50px);
            background-color: #f8f8f8;
        }

        .category-title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
        }

        .content-wrapper {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

       
        .sidebar-filters {
            width: 250px;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 20px; 
        }
        .alt-cizgi {
            border-color:white;
            border-bottom: 2px solid black;
            padding-bottom: 4px;
        }


        .filter-group {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .filter-group h3 {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .filter-options {
            padding-left: 5px;
            max-height: 200px;
            overflow-y: auto;
    
        }

        .filter-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
            color: #555;
        }
        
        .filter-group input[type="checkbox"] {
            margin-right: 8px;
        }

        .price-filter { margin-top: 4px; }
        .price-inputs { display: flex; gap: 8px; align-items: center; }
        .price-inputs input { width: 100%; padding: 6px 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px; }
        .price-sep { color: #777; }
        .price-labels { display: flex; justify-content: space-between; font-size: 12px; color: #777; margin-top: 6px; }
        .price-slider { position: relative; height: 22px; margin-top: 8px; }
        .price-track { position: absolute; left: 0; right: 0; top: 50%; transform: translateY(-50%); height: 4px; background: #ddd; border-radius: 999px; }
        .price-range-fill { position: absolute; top: 50%; transform: translateY(-50%); height: 4px; background: #999; border-radius: 999px; left: 0; right: 0; }
        .price-slider input[type="range"] { position: absolute; left: 0; top: 0; width: 100%; height: 22px; margin: 0; background: transparent; pointer-events: none; -webkit-appearance: none; }
        .price-slider input[type="range"]::-webkit-slider-thumb { pointer-events: auto; -webkit-appearance: none; width: 16px; height: 16px; border-radius: 999px; background: #fff; border: 2px solid #999; }
        .price-slider input[type="range"]::-moz-range-thumb { pointer-events: auto; width: 16px; height: 16px; border-radius: 999px; background: #fff; border: 2px solid #999; }
        .price-slider input[type="range"]::-webkit-slider-runnable-track { height: 22px; background: transparent; }
        .price-slider input[type="range"]::-moz-range-track { height: 22px; background: transparent; }

        /* Product list and grid layout */
        .product-list {
            flex-grow: 1;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* 4-column grid */
            gap: 20px;
        }

        .product-card {
            background: #ffffff;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: box-shadow 0.2s;
            text-decoration: none;
            color: inherit;
        }

        .product-card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .product-details {
            padding: 15px 10px;
        }

        .product-details h4 {
            font-size: 14px;
            font-weight: 500;
            color: #333;
            margin-bottom: 5px;
            height: 35px; 
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-price {
            font-size: 16px;
            font-weight: bold;
            color: #007bff; 
            margin-top: 5px;
        }

        .product-rating {
            font-size: 12px;
            color: orange;
            margin-bottom: 5px;
        }
        
        .favorite-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 20px;
            color: #ccc;
            cursor: pointer;
            z-index: 10;
        }
        
        .product-card a {
            position: relative;
            display: block;
        }
        
      
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .pagination a {
            margin: 0 5px;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
            transition: background 0.2s;
        }

        .pagination a.active, .pagination a:hover {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }

        /* Sepete Ekle Butonu */
        .add-to-cart-btn {
            width: 90%;
            margin: 10px auto;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            display: block;
        }

        .add-to-cart-btn:hover {
            background: #0056b3;
        }

        .add-to-cart-btn.out-of-stock {
            background: #dc3545;
            cursor: not-allowed;
            opacity: 0.8;
        }

        .add-to-cart-btn.out-of-stock:hover {
            background: #dc3545;
        }

        .favorite-icon.active {
            color: red;
        }

    </style>
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <section class="category-page">
        <h1 class="category-title">ERKEK BEBEK ÜRÜNLERİ</h1>

        <div class="content-wrapper">
            <aside class="sidebar-filters">
                <div class="filter-group">
                    <h3>KATEGORİ <span style="font-size: 12px;">▼</span></h3>
                    <div class="filter-options" id="filter-categories"></div>
                </div>

                <div class="filter-group">
                    <h3>CİNSİYET <span style="font-size: 12px;">▼</span></h3>
                    <div class="filter-options" id="filter-genders"></div>
                </div>

                <div class="filter-group">
                    <h3>BEDEN <span style="font-size: 12px;">▼</span></h3>
                    <div class="filter-options" id="filter-sizes"></div>
                </div>
                
                <div class="filter-group" style="border-bottom: none;">
                    <h3>FİYAT ARALIĞI <span style="font-size: 12px;">▼</span></h3>
                    <div class="filter-options">
                        <div class="price-filter">
                            <div class="price-inputs">
                                <input type="number" id="price-min-input" placeholder="Min" />
                                <span class="price-sep">-</span>
                                <input type="number" id="price-max-input" placeholder="Max" />
                            </div>
                            <div class="price-labels">
                                <span id="price-abs-min">-</span>
                                <span id="price-abs-max">-</span>
                            </div>
                            <div class="price-slider">
                                <div class="price-track"></div>
                                <div class="price-range-fill" id="price-range-fill"></div>
                                <input type="range" id="price-min-range" />
                                <input type="range" id="price-max-range" />
                            </div>
                        </div>
                    </div>
                </div>

                <button class="btn" style="width: 100%; padding: 10px; margin-top: 10px; background: #007bff; color: white; border: none; border-radius: 4px; font-weight: bold;">FİLTRELE</button>
            </aside>

            <main class="product-list">
                <div style="text-align: right; margin-bottom: 15px;">
                    <label for="sort" style="font-size: 14px; color: #555;">Sırala:</label>
                    <select id="sort" style="padding: 5px; border-radius: 4px; border: 1px solid #ddd;">
                        <option>En Yeniler</option>
                        <option>Fiyata Göre (Artan)</option>
                        <option>Fiyata Göre (Azalan)</option>
                        <option>En Çok Satanlar</option>
                    </select>
                </div>

                <div class="product-grid" id="product-grid">
                    <!-- Products will be loaded via JavaScript -->
                </div>
                
                <div class="pagination">
                    <a href="#" class="active">1</a>
                    <a href="#">2</a>
                    <a href="#">3</a>
                    <a href="#">...</a>
                    <a href="#">Sonraki »</a>
                </div>
            </main>
        </div>
    </section>

    <script>
        // User session state
        let __isLoggedIn = false;
        let __currentUser = null;

        async function checkAuth() {
            try {
                const res = await fetch('check_auth.php', { credentials: 'same-origin' });
                const data = await res.json();
                __isLoggedIn = data.loggedIn === true;
                __currentUser = data.user || null;
                return __isLoggedIn;
            } catch (e) {
                __isLoggedIn = false;
                __currentUser = null;
                return false;
            }
        }

        // LocalStorage helpers (fallback)
        function getCart() {
            return JSON.parse(localStorage.getItem('cart')) || [];
        }

        function saveCart(cart) {
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
        }

        async function cartApi(action, payload) {
            const form = new FormData();
            form.append('action', action);
            Object.keys(payload || {}).forEach((k) => form.append(k, String(payload[k] ?? '')));
            const res = await fetch('cart_process.php', {
                method: 'POST',
                body: form,
                credentials: 'same-origin'
            });
            return await res.json();
        }

        function getFavorites() {
            return JSON.parse(localStorage.getItem('favorites')) || [];
        }

        function saveFavorites(favorites) {
            localStorage.setItem('favorites', JSON.stringify(favorites));
        }

        async function favoritesApi(action, productId) {
            const form = new FormData();
            form.append('action', action);
            form.append('product_id', String(productId));
            const res = await fetch('favorites_process.php', {
                method: 'POST',
                body: form,
                credentials: 'same-origin'
            });
            return await res.json();
        }

        function showFavoritePopup(message) {
            let popup = document.getElementById('favoritePopup');
            if (!popup) {
                popup = document.createElement('div');
                popup.id = 'favoritePopup';
                popup.setAttribute('role', 'status');
                popup.setAttribute('aria-live', 'polite');
                popup.style.cssText = [
                    'position:fixed',
                    'top:50%',
                    'left:50%',
                    'transform:translate(-50%, -50%)',
                    'background:#fff',
                    'color:#111',
                    'border:1px solid #e5e5e5',
                    'border-radius:10px',
                    'padding:12px 14px',
                    'min-width:220px',
                    'max-width:90vw',
                    'text-align:center',
                    'z-index:9999',
                    'box-shadow:0 10px 30px rgba(0,0,0,0.12)',
                    'opacity:0',
                    'pointer-events:none',
                    'transition:opacity .15s ease'
                ].join(';');
                document.body.appendChild(popup);
            }

            popup.textContent = message;
            popup.style.opacity = '1';
            clearTimeout(window.__favoritePopupTimer);
            window.__favoritePopupTimer = setTimeout(() => {
                popup.style.opacity = '0';
            }, 3000);
        }

        // Pagination state
        let currentPage = 1;
        const itemsPerPage = 8;

        // Read category from the URL
        function getUrlCategory() {
            try {
                const params = new URLSearchParams(window.location.search || '');
                return (params.get('category') || '').trim();
            } catch (e) {
                return '';
            }
        }

        // Load products from the backend
        async function loadProducts(page = 1) {
            currentPage = page;
            try {
                let url = `get_products.php?gender=Erkek Bebek&limit=${itemsPerPage}&page=${page}&include_sizes=1`;
                const urlCategory = getUrlCategory();
                if (urlCategory) {
                    url += `&category=${encodeURIComponent(urlCategory)}`;
                }
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success && data.products && data.products.length > 0) {
                    const productGrid = document.getElementById('product-grid');
                    productGrid.innerHTML = '';
                    
                    data.products.forEach(product => {
                        const sizes = Array.isArray(product.sizes) ? product.sizes : [];
                        const sizesAttr = sizes.join('|');
                        const stock = product.stock ?? 100;
                        const isOutOfStock = stock <= 0;
                        const btnText = isOutOfStock ? 'Stok Yok' : 'Sepete Ekle';
                        const btnClass = isOutOfStock ? 'add-to-cart-btn out-of-stock' : 'add-to-cart-btn';
                        const btnDisabled = isOutOfStock ? 'disabled' : '';
                        const productCard = `
                            <div class="product-card" data-id="${product.id}" data-name="${product.name}" data-price="${product.price}" data-image="${product.image}" data-category="${product.category || ''}" data-gender="${product.gender || ''}" data-sizes="${sizesAttr}" data-stock="${stock}">
                                <a href="urun-detay.php?id=${encodeURIComponent(product.id)}&from=erkek">
                                    <span class="favorite-icon" onclick="toggleFavorite(event, ${product.id})">♡</span>
                                    <img src="${product.image}" alt="${product.name}" class="product-image" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22250%22 height=%22250%22%3E%3Crect fill=%22%23ddd%22 width=%22250%22 height=%22250%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22%3EResim Yok%3C/text%3E%3C/svg%3E'" />
                                    <div class="product-details">
                                        <h4>${product.name}</h4>
                                        <div class="product-rating">★★★★☆</div>
                                        <div class="product-price">${product.price} TL</div>
                                    </div>
                                </a>
                                <button class="${btnClass}" onclick="addToCart(event, ${product.id})" ${btnDisabled}>${btnText}</button>
                            </div>
                        `;
                        productGrid.innerHTML += productCard;
                    });
                    
                    // Refresh pagination UI
                    updatePagination(data.page || 1, data.totalPages || 1);
                    
                    buildFiltersFromProducts(data.products);
                    
                    // Auto-select gender filter for this page
                    const genderBox = document.querySelector('input[type="checkbox"][data-filter-group="gender"][value="Erkek"]');
                    if (genderBox) {
                        genderBox.checked = true;
                    }
                    
                    // Apply initial filters from URL (e.g. index.php?category=Kombin)
                    try {
                        const params = new URLSearchParams(window.location.search || '');
                        const categoryParam = (params.get('category') || '').trim();
                        if (categoryParam) {
                            const esc = (window.CSS && typeof CSS.escape === 'function')
                                ? CSS.escape(categoryParam)
                                : categoryParam.replace(/\\/g, '\\\\').replace(/"/g, '\\"');
                            const catBox = document.querySelector(`input[type="checkbox"][data-filter-group="category"][value="${esc}"]`);
                            if (catBox) {
                                catBox.checked = true;
                                filterProducts();
                            }
                        }
                    } catch (e) {
                        // ignore
                    }
                    loadFavorites();
                } else {
                    document.getElementById('product-grid').innerHTML = '<p style="grid-column: 1/-1; text-align: center; padding: 40px;">Henüz ürün bulunmamaktadır.</p>';
                    updatePagination(1, 1);
                }
            } catch (error) {
                console.error('Ürünler yüklenirken hata:', error);
                document.getElementById('product-grid').innerHTML = '<p style="grid-column: 1/-1; text-align: center; padding: 40px; color: red;">Ürünler yüklenirken bir hata oluştu.</p>';
            }
        }

        // Render pagination buttons
        function updatePagination(currentPage, totalPages) {
            const paginationContainer = document.querySelector('.pagination');
            if (!paginationContainer) return;
            
            paginationContainer.innerHTML = '';
            
            // Previous button
            if (currentPage > 1) {
                const prevBtn = document.createElement('a');
                prevBtn.href = '#';
                prevBtn.textContent = '« Önceki';
                prevBtn.onclick = (e) => { e.preventDefault(); loadProducts(currentPage - 1); window.scrollTo(0, 0); };
                paginationContainer.appendChild(prevBtn);
            }
            
            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                const pageBtn = document.createElement('a');
                pageBtn.href = '#';
                pageBtn.textContent = i;
                if (i === currentPage) {
                    pageBtn.classList.add('active');
                }
                pageBtn.onclick = (e) => { e.preventDefault(); loadProducts(i); window.scrollTo(0, 0); };
                paginationContainer.appendChild(pageBtn);
            }
            
            // Next button
            if (currentPage < totalPages) {
                const nextBtn = document.createElement('a');
                nextBtn.href = '#';
                nextBtn.textContent = 'Sonraki »';
                nextBtn.onclick = (e) => { e.preventDefault(); loadProducts(currentPage + 1); window.scrollTo(0, 0); };
                paginationContainer.appendChild(nextBtn);
            }
        }

        // Add-to-cart handler
        function addToCart(event, productId) {
            event.preventDefault();
            event.stopPropagation();

            if (!__isLoggedIn) {
                alert('Sepete eklemek için lütfen giriş yapın.');
                window.location.href = 'Giris.php';
                return;
            }

            const productCard = document.querySelector(`[data-id="${productId}"]`);
            
            // Stock guard
            const stock = parseInt(productCard.dataset.stock || '100', 10);
            if (stock <= 0) {
                alert('Bu ürün stokta bulunmamaktadır.');
                return;
            }
            
            const product = {
                id: productId,
                name: productCard.dataset.name,
                price: parseFloat(productCard.dataset.price),
                image: productCard.dataset.image,
                quantity: 1
            };

            (async () => {
                try {
                    const data = await cartApi('add', { product_id: productId, quantity: 1, size: '' });
                    if (data && data.success) {
                        alert('Ürün sepete eklendi!');
                        return;
                    }
                } catch (e) {
                    // ignore
                }

                let cart = getCart();
                const existingProduct = cart.find(item => item.id === productId);

                if (existingProduct) {
                    existingProduct.quantity += 1;
                    alert('Ürün miktarı artırıldı!');
                } else {
                    cart.push(product);
                    alert('Ürün sepete eklendi!');
                }

                saveCart(cart);
            })();
        }

        // Add/remove favorites handler
        function toggleFavorite(event, productId) {
            event.preventDefault();
            event.stopPropagation();

            const favoriteIcon = event.currentTarget;
            const productCard = document.querySelector(`[data-id="${productId}"]`);
            const product = {
                id: productId,
                name: productCard.dataset.name,
                price: parseFloat(productCard.dataset.price),
                image: productCard.dataset.image
            };

            (async () => {
                try {
                    const isActive = favoriteIcon.classList.contains('active');
                    const action = isActive ? 'remove' : 'add';
                    const data = await favoritesApi(action, productId);
                    if (data && data.success) {
                        const nowFav = action === 'add';
                        favoriteIcon.classList.toggle('active', nowFav);
                        favoriteIcon.textContent = nowFav ? '♥' : '♡';
                        if (nowFav) showFavoritePopup('Ürününüz favorilere eklendi');
                        return;
                    }
                } catch (e) {
                    // fall back to local
                }

                // Fallback: localStorage
                let favorites = getFavorites();
                const favoriteIndex = favorites.findIndex(item => item.id === productId);

                if (favoriteIndex > -1) {
                    favorites.splice(favoriteIndex, 1);
                    favoriteIcon.classList.remove('active');
                    favoriteIcon.textContent = '♡';
                    alert('Ürün favorilerden çıkarıldı!');
                } else {
                    favorites.push(product);
                    favoriteIcon.classList.add('active');
                    favoriteIcon.textContent = '♥';
                    showFavoritePopup('Ürününüz favorilere eklendi');
                }

                saveFavorites(favorites);
            })();
        }

        // Refresh cart count in header
        async function updateCartCount() {
            let totalItems = 0;
            
            try {
                const res = await fetch('cart_process.php?action=get', { credentials: 'same-origin' });
                const data = await res.json();
                if (data && data.success && Array.isArray(data.items)) {
                    totalItems = data.items.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
                } else {
                    const cart = getCart();
                    totalItems = cart.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
                }
            } catch (e) {
                const cart = getCart();
                totalItems = cart.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
            }
            
            const cartLink = document.querySelector('a[href="Sepetim.php"]');
            if (cartLink) {
                const span = cartLink.querySelector('span');
                if (span) {
                    span.textContent = totalItems > 0 ? `Sepetim (${totalItems})` : 'Sepetim';
                }
            }
        }

        // Load favorites and mark icons
        function loadFavorites() {
            (async () => {
                try {
                    const res = await fetch('favorites_process.php?action=get', { credentials: 'same-origin' });
                    const data = await res.json();
                    if (data && data.success && Array.isArray(data.favorites)) {
                        data.favorites.forEach(fav => {
                            const pid = fav.product_id || fav.id;
                            const favoriteIcon = document.querySelector(`[data-id="${pid}"] .favorite-icon`);
                            if (favoriteIcon) {
                                favoriteIcon.classList.add('active');
                                favoriteIcon.textContent = '♥';
                            }
                        });
                        return;
                    }
                } catch (e) {
                    // ignore
                }

                const favorites = getFavorites();
                favorites.forEach(fav => {
                    const favoriteIcon = document.querySelector(`[data-id="${fav.id}"] .favorite-icon`);
                    if (favoriteIcon) {
                        favoriteIcon.classList.add('active');
                        favoriteIcon.textContent = '♥';
                    }
                });
            })();
        }

        // Product filtering
        function getSelectedValues(group) {
            return Array.from(document.querySelectorAll(`input[type="checkbox"][data-filter-group="${group}"]:checked`)).map(i => i.value);
        }

        function filterProducts() {
            const selectedCategories = getSelectedValues('category');
            const selectedGenders = getSelectedValues('gender');
            const selectedSizes = getSelectedValues('size');
            const productCards = document.querySelectorAll('.product-card');

            const pf = window.__priceFilter;
            const hasPriceFilter = pf && typeof pf.selMin === 'number' && typeof pf.selMax === 'number';

            productCards.forEach(card => {
                const cardCategory = (card.dataset.category || '').trim();
                const cardGender = (card.dataset.gender || '').trim();
                const cardSizes = (card.dataset.sizes || '').split('|').map(s => s.trim()).filter(Boolean);
                const cardPrice = parseFloat(card.dataset.price);

                const okCategory = selectedCategories.length === 0 || selectedCategories.includes(cardCategory);
                // Always include unisex items
                const okGender = selectedGenders.length === 0 || selectedGenders.includes(cardGender) || cardGender === 'Unisex';
                const okSize = selectedSizes.length === 0 || cardSizes.some(s => selectedSizes.includes(s));

                const okPrice = !hasPriceFilter || Number.isNaN(cardPrice) || (cardPrice >= pf.selMin && cardPrice <= pf.selMax);

                card.style.display = (okCategory && okGender && okSize && okPrice) ? 'block' : 'none';
            });
        }

        function formatTL(n) {
            const num = Number(n);
            if (Number.isNaN(num)) return '-';
            return Math.round(num).toLocaleString('tr-TR') + ' TL';
        }

        function computePriceStep(min, max) {
            const span = Math.max(0, Number(max) - Number(min));
            if (span <= 500) return 1;
            if (span <= 5000) return 10;
            if (span <= 50000) return 100;
            if (span <= 500000) return 1000;
            return 5000;
        }

        function updatePriceFill() {
            const pf = window.__priceFilter;
            if (!pf) return;
            const fill = document.getElementById('price-range-fill');
            if (!fill) return;
            const span = pf.absMax - pf.absMin;
            const leftPct = span > 0 ? ((pf.selMin - pf.absMin) / span) * 100 : 0;
            const rightPct = span > 0 ? 100 - ((pf.selMax - pf.absMin) / span) * 100 : 0;
            fill.style.left = leftPct + '%';
            fill.style.right = rightPct + '%';
        }

        function syncPriceUI() {
            const pf = window.__priceFilter;
            if (!pf) return;
            const minInput = document.getElementById('price-min-input');
            const maxInput = document.getElementById('price-max-input');
            const minRange = document.getElementById('price-min-range');
            const maxRange = document.getElementById('price-max-range');
            if (minInput) minInput.value = pf.selMin;
            if (maxInput) maxInput.value = pf.selMax;
            if (minRange) minRange.value = pf.selMin;
            if (maxRange) maxRange.value = pf.selMax;
            updatePriceFill();
        }

        function setupPriceFilter(minPrice, maxPrice) {
            const minInput = document.getElementById('price-min-input');
            const maxInput = document.getElementById('price-max-input');
            const minRange = document.getElementById('price-min-range');
            const maxRange = document.getElementById('price-max-range');
            const absMinEl = document.getElementById('price-abs-min');
            const absMaxEl = document.getElementById('price-abs-max');

            if (!minInput || !maxInput || !minRange || !maxRange || !absMinEl || !absMaxEl) return;

            if (minPrice === null || maxPrice === null || Number.isNaN(Number(minPrice)) || Number.isNaN(Number(maxPrice))) {
                window.__priceFilter = null;
                absMinEl.textContent = '-';
                absMaxEl.textContent = '-';
                minInput.value = '';
                maxInput.value = '';
                minInput.disabled = true;
                maxInput.disabled = true;
                minRange.disabled = true;
                maxRange.disabled = true;
                return;
            }

            const absMin = Math.floor(Number(minPrice));
            const absMax = Math.ceil(Number(maxPrice));
            const step = computePriceStep(absMin, absMax);

            absMinEl.textContent = formatTL(absMin);
            absMaxEl.textContent = formatTL(absMax);

            minInput.disabled = false;
            maxInput.disabled = false;
            minRange.disabled = false;
            maxRange.disabled = false;

            minInput.min = absMin;
            maxInput.min = absMin;
            minInput.max = absMax;
            maxInput.max = absMax;
            minInput.step = step;
            maxInput.step = step;

            minRange.min = absMin;
            maxRange.min = absMin;
            minRange.max = absMax;
            maxRange.max = absMax;
            minRange.step = step;
            maxRange.step = step;

            const prev = window.__priceFilter;
            const initialMin = prev && typeof prev.selMin === 'number' ? prev.selMin : absMin;
            const initialMax = prev && typeof prev.selMax === 'number' ? prev.selMax : absMax;

            const selMin = Math.min(Math.max(initialMin, absMin), absMax);
            const selMax = Math.max(Math.min(initialMax, absMax), absMin);

            window.__priceFilter = {
                absMin,
                absMax,
                selMin: Math.min(selMin, selMax),
                selMax: Math.max(selMin, selMax),
                step
            };

            syncPriceUI();
        }

        function onPriceRangeInput() {
            const pf = window.__priceFilter;
            if (!pf) return;
            const minRange = document.getElementById('price-min-range');
            const maxRange = document.getElementById('price-max-range');
            if (!minRange || !maxRange) return;
            let a = Number(minRange.value);
            let b = Number(maxRange.value);
            if (Number.isNaN(a) || Number.isNaN(b)) return;
            if (a > b) [a, b] = [b, a];
            pf.selMin = a;
            pf.selMax = b;
            syncPriceUI();
            filterProducts();
        }

        function onPriceInputChange() {
            const pf = window.__priceFilter;
            if (!pf) return;
            const minInput = document.getElementById('price-min-input');
            const maxInput = document.getElementById('price-max-input');
            if (!minInput || !maxInput) return;
            let a = Number(minInput.value);
            let b = Number(maxInput.value);
            if (Number.isNaN(a)) a = pf.absMin;
            if (Number.isNaN(b)) b = pf.absMax;
            a = Math.min(Math.max(a, pf.absMin), pf.absMax);
            b = Math.min(Math.max(b, pf.absMin), pf.absMax);
            if (a > b) [a, b] = [b, a];
            pf.selMin = a;
            pf.selMax = b;
            syncPriceUI();
            filterProducts();
        }

        function buildFiltersFromProducts(products) {
            const categoriesEl = document.getElementById('filter-categories');
            const gendersEl = document.getElementById('filter-genders');
            const sizesEl = document.getElementById('filter-sizes');

            if (!categoriesEl || !gendersEl || !sizesEl) return;

            const categoryCounts = new Map();
            const genderCounts = new Map();
            const sizeCounts = new Map();

            let minPrice = null;
            let maxPrice = null;

            (products || []).forEach(p => {
                const cat = (p.category || '').trim();
                const gen = (p.gender || '').trim();
                const price = Number(p.price);
                const sizes = Array.isArray(p.sizes) ? p.sizes : [];

                if (cat) categoryCounts.set(cat, (categoryCounts.get(cat) || 0) + 1);
                if (gen) genderCounts.set(gen, (genderCounts.get(gen) || 0) + 1);

                sizes.forEach(sz => {
                    const s = (sz || '').trim();
                    if (!s) return;
                    sizeCounts.set(s, (sizeCounts.get(s) || 0) + 1);
                });

                if (!Number.isNaN(price)) {
                    if (minPrice === null || price < minPrice) minPrice = price;
                    if (maxPrice === null || price > maxPrice) maxPrice = price;
                }
            });

            const sortByCountThenName = (a, b) => {
                if (b[1] !== a[1]) return b[1] - a[1];
                return String(a[0]).localeCompare(String(b[0]), 'tr');
            };

            const sizeOrderValue = (s) => {
                const m = String(s).match(/^(\d+)/);
                return m ? parseInt(m[1], 10) : 999;
            };

            categoriesEl.innerHTML = '';
            Array.from(categoryCounts.entries()).sort(sortByCountThenName).forEach(([cat, cnt]) => {
                categoriesEl.insertAdjacentHTML('beforeend',
                    `<label><input type="checkbox" data-filter-group="category" value="${cat}"> ${cat} (${cnt})</label>`
                );
            });

            const genderLabel = (g) => {
                if (g === 'Erkek') return 'Erkek Bebek';
                if (g === 'Kız') return 'Kız Bebek';
                return g;
            };

            gendersEl.innerHTML = '';
            Array.from(genderCounts.entries()).sort(sortByCountThenName).forEach(([g, cnt]) => {
                gendersEl.insertAdjacentHTML('beforeend',
                    `<label><input type="checkbox" data-filter-group="gender" value="${g}"> ${genderLabel(g)} (${cnt})</label>`
                );
            });

            sizesEl.innerHTML = '';
            Array.from(sizeCounts.entries())
                .sort((a, b) => {
                    const av = sizeOrderValue(a[0]);
                    const bv = sizeOrderValue(b[0]);
                    if (av !== bv) return av - bv;
                    return String(a[0]).localeCompare(String(b[0]), 'tr');
                })
                .forEach(([s, cnt]) => {
                    sizesEl.insertAdjacentHTML('beforeend',
                        `<label><input type="checkbox" data-filter-group="size" value="${s}"> ${s} (${cnt})</label>`
                    );
                });

            setupPriceFilter(minPrice, maxPrice);
        }

        // Sorting
        function sortProducts() {
            const sortSelect = document.getElementById('sort');
            const productGrid = document.querySelector('.product-grid');
            const productCards = Array.from(document.querySelectorAll('.product-card'));

            const sortValue = sortSelect.value;

            productCards.sort((a, b) => {
                const priceA = parseFloat(a.dataset.price);
                const priceB = parseFloat(b.dataset.price);

                switch(sortValue) {
                    case 'Fiyata Göre (Artan)':
                        return priceA - priceB;
                    case 'Fiyata Göre (Azalan)':
                        return priceB - priceA;
                    default:
                        return 0;
                }
            });

            // Rebuild grid order
            productCards.forEach(card => productGrid.appendChild(card));
        }

        // Page boot
        document.addEventListener('DOMContentLoaded', async function() {
            await checkAuth(); // Check session first
            loadProducts(); // Load products
            updateCartCount();

            const minRange = document.getElementById('price-min-range');
            const maxRange = document.getElementById('price-max-range');
            if (minRange) minRange.addEventListener('input', onPriceRangeInput);
            if (maxRange) maxRange.addEventListener('input', onPriceRangeInput);
            const minInput = document.getElementById('price-min-input');
            const maxInput = document.getElementById('price-max-input');
            if (minInput) minInput.addEventListener('change', onPriceInputChange);
            if (maxInput) maxInput.addEventListener('change', onPriceInputChange);

            // Filter button
            const filterButton = document.querySelector('.sidebar-filters .btn');
            if (filterButton) {
                filterButton.addEventListener('click', filterProducts);
            }

            // Sort dropdown
            const sortSelect = document.getElementById('sort');
            if (sortSelect) {
                sortSelect.addEventListener('change', sortProducts);
            }

            // Event delegation for dynamically generated filters
            const sidebar = document.querySelector('.sidebar-filters');
            if (sidebar) {
                sidebar.addEventListener('change', (e) => {
                    const t = e.target;
                    if (t && t.matches && (t.matches('input[type="checkbox"]') || t.matches('#price-min-input') || t.matches('#price-max-input'))) {
                        filterProducts();
                    }
                });
            }
        });
    </script>

    <script src="scripts/header-state.js"></script>
    <script src="bebek-mega.js"></script>
</body>
</html>


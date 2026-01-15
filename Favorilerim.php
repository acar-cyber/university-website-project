<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Favorilerim - LCW</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        /* Favorites page layout tweaks */
        .favorites-page {
            padding: 40px 60px;
            min-height: calc(100vh - var(--header-offset) - 50px);
            background-color: #f8f8f8;
        }

        .favorites-title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }

        .favorites-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .favorite-item {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            position: relative;
            transition: transform 0.2s;
            display: flex;
            flex-direction: column;
        }

        .favorite-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .item-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .item-info {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .item-info h3 {
            font-size: 15px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .item-price {
            font-size: 18px;
            font-weight: bold;
            color: #007bff; 
            margin-bottom: 15px;
        }

        .remove-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            background: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #555;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: color 0.2s;
        }

        .remove-icon:hover {
            color: #ff4d4d;
        }

      
        .add-to-cart-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            text-align: center;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.2s;
            border-radius: 4px;
            margin-top: 10px;
            text-decoration: none;
        }

        .add-to-cart-btn:hover {
            background: #0056b3;
        }

       
        .empty-favorites {
            text-align: center;
            padding: 80px 20px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-top: 30px;
        }

        .empty-favorites p {
            font-size: 18px;
            color: #555;
            margin-bottom: 20px;
        }

        .empty-favorites .btn {
            padding: 10px 30px;
            background: #007bff;
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: normal;
            border-radius: 4px;
            display: inline-block;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <section class="favorites-page">
        <h1 class="favorites-title">FAVORİLERİM</h1>

        <div class="favorites-grid"></div>

        </section>

    <script>
        window.__isLoggedIn = false;
        let __currentUser = null;

        // Session state
        async function checkAuth() {
            try {
                const res = await fetch('check_auth.php', { credentials: 'same-origin' });
                const data = await res.json();
                window.__isLoggedIn = data.loggedIn === true;
                __currentUser = data.user || null;
                return window.__isLoggedIn;
            } catch (e) {
                window.__isLoggedIn = false;
                __currentUser = null;
                return false;
            }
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

        async function loadFavorites() {
            if (!window.__isLoggedIn) {
                return { mode: 'guest', favorites: [] };
            }

            try {
                const res = await fetch('favorites_process.php?action=get', { credentials: 'same-origin' });
                const data = await res.json();
                if (data && data.success && Array.isArray(data.favorites)) {
                    const favorites = data.favorites.map((f) => ({
                        id: Number(f.product_id) || 0,
                        name: f.name,
                        price: Number(f.price) || 0,
                        image: f.image
                    })).filter((x) => x.id);
                    return { mode: 'db', favorites };
                }
            } catch (e) {
                // ignore
            }

            return { mode: 'db', favorites: [] };
        }

        async function loadCartCount() {
            if (!window.__isLoggedIn) return 0;

            try {
                const res = await fetch('cart_process.php?action=get', { credentials: 'same-origin' });
                const data = await res.json();
                if (data && data.success && Array.isArray(data.items)) {
                    return data.items.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
                }
            } catch (e) {
                // ignore
            }

            return 0;
        }

        // Logged-out view
        function showLoginRequired() {
            const favoritesGrid = document.querySelector('.favorites-grid');
            const favoritesTitle = document.querySelector('.favorites-title');

            favoritesTitle.textContent = 'FAVORİLERİM';
            favoritesGrid.innerHTML = `
                <div class="empty-favorites" style="grid-column: 1 / -1; text-align: center; padding: 80px 20px; background: white; border-radius: 8px;">
                    <p style="font-size: 18px; color: #555; margin-bottom: 20px;">Favorilerinizi görmek için lütfen giriş yapın.</p>
                    <a href="Giris.php" class="add-to-cart-btn" style="display: inline-block; text-decoration: none;">Giriş Yap</a>
                    <p style="font-size: 14px; color: #888; margin-top: 15px;">Hesabınız yok mu? <a href="Kayit.php" style="color: #007bff;">Kayıt Ol</a></p>
                </div>
            `;
        }

        // Render favorites UI
        async function renderFavorites() {
            if (!window.__isLoggedIn) {
                showLoginRequired();
                return;
            }

            const { mode, favorites } = await loadFavorites();
            const favoritesGrid = document.querySelector('.favorites-grid');
            const favoritesTitle = document.querySelector('.favorites-title');
            const favoritesLink = document.querySelector('a[href="Favorilerim.php"]');
            
            if (favorites.length === 0) {
                favoritesGrid.innerHTML = `
                    <div class="empty-favorites" style="grid-column: 1 / -1; text-align: center; padding: 80px 20px; background: white; border-radius: 8px;">
                        <p style="font-size: 18px; color: #555; margin-bottom: 20px;">Favori ürününüz bulunmamaktadır.</p>
                        <a href="kiz-bebek.php" class="add-to-cart-btn" style="display: inline-block; text-decoration: none;">Ürünlere Göz At</a>
                    </div>
                `;
                favoritesTitle.textContent = 'FAVORİLERİM';
                if (favoritesLink) {
                    favoritesLink.textContent = 'Favorilerim';
                }
                return;
            }

            favoritesTitle.textContent = favorites.length > 0 ? `FAVORİLERİM (${favorites.length} ÜRÜN)` : 'FAVORİLERİM';
            if (favoritesLink) {
                favoritesLink.textContent = favorites.length > 0 ? `Favorilerim (${favorites.length})` : 'Favorilerim';
            }

            // Build item cards
            favoritesGrid.innerHTML = favorites.map(item => `
                <div class="favorite-item" data-id="${item.id}">
                    <span class="remove-icon" onclick="removeFavorite(${item.id})">×</span>
                    <img src="${item.image}" alt="${item.name}" class="item-image" />
                    <div class="item-info">
                        <div>
                            <h3>${item.name}</h3>
                            <div class="item-price">${item.price.toFixed(2)} TL</div>
                        </div>
                        <a href="#" class="add-to-cart-btn" onclick="addToCartFromFavorites(event, ${item.id})">SEPETE EKLE</a>
                    </div>
                </div>
            `).join('');
        }

        // Remove a favorite
        function removeFavorite(productId) {
            if (!window.__isLoggedIn) {
                alert('Bu işlem için giriş yapmanız gerekiyor.');
                return;
            }

            if (confirm('Bu ürünü favorilerden çıkarmak istediğinize emin misiniz?')) {
                (async () => {
                    try {
                        await favoritesApi('remove', productId);
                    } catch (e) {
                        // ignore
                    }
                    renderFavorites();
                })();
            }
        }

        // Add an item to cart from favorites
        function addToCartFromFavorites(event, productId) {
            event.preventDefault();

            if (!window.__isLoggedIn) {
                alert('Sepete eklemek için giriş yapmanız gerekiyor.');
                window.location.href = 'Giris.php';
                return;
            }

            (async () => {
                try {
                    const data = await cartApi('add', { product_id: productId, quantity: 1, size: '' });
                    if (data && data.success) {
                        alert('Ürün sepete eklendi!');
                        updateCartCount();
                        return;
                    } else {
                        alert(data.message || 'Ürün sepete eklenemedi.');
                    }
                } catch (e) {
                    alert('Ürün sepete eklenemedi.');
                }
            })();
        }

        // Update cart badge
        function updateCartCount() {
            (async () => {
                const totalItems = await loadCartCount();
                const cartLink = document.querySelector('a[href="Sepetim.php"]');
                if (cartLink) {
                    cartLink.textContent = totalItems > 0 ? `Sepetim (${totalItems})` : 'Sepetim';
                }
            })();
        }

        // Boot
        document.addEventListener('DOMContentLoaded', async function() {
            await checkAuth();
            renderFavorites();
            updateCartCount();
        });
    </script>

    <script src="scripts/header-state.js"></script>
    <script src="bebek-mega.js"></script>
</body>
</html>


<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sepetim - LCW</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        /* Cart page layout tweaks */
        .cart-page {
            padding: 40px 60px;
            min-height: calc(100vh - var(--header-offset) - 50px); /* Accounts for header + bottom spacing */
            background-color: #f8f8f8;
        }
        
        .cart-title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }

        .cart-content {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        .cart-items {
            flex-grow: 1;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .cart-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 80px;
            height: 80px;
            margin-right: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            object-fit: cover;
        }

        .item-details {
            flex-grow: 1;
        }

        .item-details h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .item-details p {
            font-size: 14px;
            color: #777;
            margin: 3px 0;
        }

        .item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-right: 20px;
            font-size: 14px;
        }

        .item-quantity input {
            width: 40px;
            text-align: center;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .qty-btn {
            background: #f0f0f0;
            border: 1px solid #ddd;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 4px;
            font-weight: bold;
        }

        .qty-btn:hover {
            background: #e0e0e0;
        }

        .item-price {
            font-size: 16px;
            font-weight: bold;
            color: #007bff; 
            width: 100px;
            text-align: right;
        }

        .remove-item {
            cursor: pointer;
            color: #555;
            margin-left: 16px;
            font-size: 16px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: transparent;
            transition: color 0.2s, border-color 0.2s;
        }

        .remove-item:hover {
            color: #ff4d4d;
            border-color: #ff4d4d;
        }

        .remove-item .remove-x {
            font-size: 22px;
            line-height: 1;
        }

        .confirm-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            padding: 18px;
        }

        .confirm-dialog {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e5e5;
            box-shadow: 0 12px 34px rgba(0, 0, 0, 0.18);
            padding: 18px 16px;
            text-align: center;
        }

        .confirm-dialog p {
            margin: 0;
            color: #111;
            font-size: 16px;
            line-height: 1.4;
        }

        .confirm-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 14px;
        }

        .confirm-btn {
            border: 1px solid #ddd;
            background: #fff;
            color: #111;
            border-radius: 10px;
            padding: 10px 16px;
            min-width: 110px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .confirm-btn.no:hover {
            background: #ff4d4d;
            border-color: #ff4d4d;
            color: #fff;
        }

        .confirm-btn.yes:hover {
            background: #28a745;
            border-color: #28a745;
            color: #fff;
        }

    
        .cart-summary {
            width: 300px;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .cart-summary h3 {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .summary-row.total {
            border-top: 1px dashed #ddd;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 18px;
            font-weight: bold;
            color: #000;
        }

        .summary-row.total .price {
            color: #007bff; 
        }

       
        .promo-code {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .promo-code label {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }

        .promo-input-group {
            display: flex;
        }

        .promo-input-group input {
            flex-grow: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-right: none;
            border-radius: 4px 0 0 4px;
        }

        .promo-input-group button {
            padding: 10px 15px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
            transition: background 0.2s;
        }

        .promo-input-group button:hover {
            background: #5a6268;
        }

        .checkout-btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            text-align: center;
            text-transform: uppercase;
            font-weight: bold;
            transition: background 0.2s;
            border-radius: 4px;
        }

        .checkout-btn:hover {
            background: #0056b3;
        }

        .empty-cart {
            text-align: center;
            padding: 80px 20px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .empty-cart p {
            font-size: 18px;
            color: #555;
            margin-bottom: 20px;
        }

        .empty-cart .btn {
            padding: 10px 30px;
            background: #007bff;
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: normal;
        }

    </style>
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <section class="cart-page">
        <h1 class="cart-title">SEPETİM</h1>

        <div class="cart-content">
            <div class="cart-items"></div>

            <div class="cart-summary">
                <h3>Sipariş Özeti</h3>

                <div class="summary-row">
                    <span>Sepet Tutarı:</span>
                    <span class="price">849.98 TL</span>
                </div>
                <div class="summary-row">
                    <span>Kargo Ücreti:</span>
                    <span class="price">29.99 TL</span>
                </div>
                <div class="summary-row">
                    <span>İndirimler:</span>
                    <span class="price">-50.00 TL</span>
                </div>

                <div class="promo-code">
                    <label for="promo">Promosyon Kodu</label>
                    <div class="promo-input-group">
                        <input type="text" id="promo" placeholder="Kodu Giriniz" />
                        <button>UYGULA</button>
                    </div>
                </div>

                <div class="summary-row total">
                    <span>TOPLAM:</span>
                    <span class="price">829.97 TL</span>
                </div>

                <button class="checkout-btn">SEPETİ ONAYLA</button>
            </div>
        </div>

        </section>

    <script>
        window.__isLoggedIn = false;
        let __currentUser = null;
        let __dbCartCache = [];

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

        function normalizeDbCartItems(items) {
            return (Array.isArray(items) ? items : []).map((x) => ({
                cart_id: Number(x.cart_id) || 0,
                id: Number(x.product_id) || 0,
                name: x.name,
                price: Number(x.price) || 0,
                image: x.image,
                quantity: Number(x.quantity) || 1,
                size: (x.size_value || '')
            })).filter((x) => x.id && x.cart_id);
        }

        async function initCartData() {
            if (!window.__isLoggedIn) {
                __dbCartCache = [];
                return;
            }

            try {
                const res = await fetch('cart_process.php?action=get', { credentials: 'same-origin' });
                const data = await res.json();
                if (data && data.success && Array.isArray(data.items)) {
                    __dbCartCache = normalizeDbCartItems(data.items);
                    return;
                }
            } catch (e) {
                // ignore
            }

            __dbCartCache = [];
        }

        function getCart() {
            return __dbCartCache || [];
        }

        function saveCart(cart) {
            __dbCartCache = Array.isArray(cart) ? cart : [];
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
                    'z-index:10001',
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

        function buildCartKey(item) {
            const id = item && typeof item.id !== 'undefined' ? String(item.id) : '';
            const size = item && item.size ? String(item.size) : '';
            return `${id}::${size}`;
        }

        function parseCartKey(key) {
            const raw = decodeURIComponent(String(key || ''));
            const parts = raw.split('::');
            return {
                id: parseInt(parts[0] || '0', 10) || 0,
                size: parts.slice(1).join('::') || ''
            };
        }

        // Logged-out view
        function showLoginRequired() {
            const cartItemsContainer = document.querySelector('.cart-items');
            const cartTitle = document.querySelector('.cart-title');
            const summaryEl = document.querySelector('.cart-summary');

            cartTitle.textContent = 'SEPETİM';
            if (summaryEl) summaryEl.style.display = 'none';

            cartItemsContainer.innerHTML = `
                <div class="empty-cart">
                    <p>Sepetinizi görmek için lütfen giriş yapın.</p>
                    <a href="Giris.php" class="btn">Giriş Yap</a>
                    <p style="font-size: 14px; color: #888; margin-top: 15px;">Hesabınız yok mu? <a href="Kayit.php" style="color: #007bff;">Kayıt Ol</a></p>
                </div>
            `;
        }

        // Render cart UI from cached DB cart
        function renderCart() {
            if (!window.__isLoggedIn) {
                showLoginRequired();
                return;
            }

            const cart = getCart();
            const cartItemsContainer = document.querySelector('.cart-items');
            const cartTitle = document.querySelector('.cart-title');
            const cartLink = document.querySelector('a[href="Sepetim.php"]');
            
            if (cart.length === 0) {
                cartItemsContainer.innerHTML = `
                    <div class="empty-cart">
                        <p>Sepetiniz boş.</p>
                        <a href="index.php" class="btn">Alışverişe Başla</a>
                    </div>
                `;
                cartTitle.textContent = 'SEPETİM (0 ÜRÜN)';
                document.querySelector('.cart-summary').style.display = 'none';
                return;
            }

            const summaryEl = document.querySelector('.cart-summary');
            if (summaryEl) summaryEl.style.display = '';

            // Total item count
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartTitle.textContent = `SEPETİM (${totalItems} ÜRÜN)`;
            if (cartLink) {
                cartLink.textContent = totalItems > 0 ? `Sepetim (${totalItems})` : 'Sepetim';
            }

            // Build cart rows
            cartItemsContainer.innerHTML = cart.map(item => {
                const key = encodeURIComponent(buildCartKey(item));
                const sizeText = item.size ? item.size : '-';
                const unitPrice = Number(item.price) || 0;
                const qty = Number(item.quantity) || 1;
                return `
                <div class="cart-item" data-key="${key}">
                    <img src="${item.image}" alt="${item.name}" class="item-image" />
                    <div class="item-details">
                        <h3>${item.name}</h3>
                        <p>Beden: ${sizeText}</p>
                        <p>Birim Fiyat: ${unitPrice.toFixed(2)} TL</p>
                    </div>
                    <div class="item-quantity">
                        Adet: 
                        <button class="qty-btn" onclick="changeQuantity('${key}', -1)">-</button>
                        <input type="number" value="${qty}" min="1" max="10" readonly />
                        <button class="qty-btn" onclick="changeQuantity('${key}', 1)">+</button>
                    </div>
                    <div class="item-price">${(unitPrice * qty).toFixed(2)} TL</div>
                    <button type="button" class="remove-item" onclick="removeItem('${key}')" aria-label="Ürünü sil">
                        <span class="remove-x">×</span>
                        <span class="remove-text">Sil</span>
                    </button>
                </div>
            `;
            }).join('');

            updateSummary();
        }

        // Change quantity (+/-)
        async function changeQuantity(itemKey, change) {
            if (!window.__isLoggedIn) {
                alert('Bu işlem için giriş yapmanız gerekiyor.');
                return;
            }

            let cart = getCart();
            const target = parseCartKey(itemKey);
            const product = cart.find(item => String(item.id) === String(target.id) && String(item.size || '') === String(target.size || ''));

            if (!product) return;

            let newQuantity = (Number(product.quantity) || 1) + change;
            if (newQuantity < 1) newQuantity = 1;
            if (newQuantity > 10) newQuantity = 10;

            try {
                const result = await cartApi('update', { cart_id: product.cart_id, quantity: newQuantity });
                if (!result || !result.success) {
                    alert((result && result.message) ? result.message : 'Sepet güncellenemedi');
                    return;
                }
                product.quantity = newQuantity;
                saveCart(cart);
                renderCart();
            } catch (e) {
                alert('Sepet güncellenemedi');
            }
        }

        // Remove an item
        async function removeItem(itemKey) {
            if (!window.__isLoggedIn) {
                alert('Bu işlem için giriş yapmanız gerekiyor.');
                return;
            }

            let cart = getCart();
            const target = parseCartKey(itemKey);
            const removedItem = cart.find(item => String(item.id) === String(target.id) && String(item.size || '') === String(target.size || ''));
            if (!removedItem) return;

            try {
                const result = await cartApi('remove', { cart_id: removedItem.cart_id });
                if (!result || !result.success) {
                    alert((result && result.message) ? result.message : 'Ürün sepetten çıkarılamadı');
                    return;
                }
                cart = cart.filter(item => item !== removedItem);
                saveCart(cart);
                renderCart();
                showAddToFavoritesPrompt(removedItem);
            } catch (e) {
                alert('Ürün sepetten çıkarılamadı');
            }
        }

        async function addToFavorites(product) {
            if (!product || !product.id) return false;
            if (!window.__isLoggedIn) return false;

            try {
                const result = await favoritesApi('add', product.id);
                if (result && result.success) return true;
                return false;
            } catch (e) {
                return false;
            }
        }

        function closeConfirmOverlay(overlay) {
            if (!overlay) return;
            const onKeyDown = overlay.__onKeyDown;
            if (typeof onKeyDown === 'function') {
                document.removeEventListener('keydown', onKeyDown);
            }
            overlay.remove();
        }

        function showAddToFavoritesPrompt(product) {
            if (!window.__isLoggedIn) return;

            const existing = document.getElementById('confirmOverlay');
            if (existing) closeConfirmOverlay(existing);

            const overlay = document.createElement('div');
            overlay.id = 'confirmOverlay';
            overlay.className = 'confirm-overlay';
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-modal', 'true');

            const dialog = document.createElement('div');
            dialog.className = 'confirm-dialog';

            const msg = document.createElement('p');
            msg.textContent = 'Bu ürünü favorilere eklemek ister misiniz?';

            const actions = document.createElement('div');
            actions.className = 'confirm-actions';

            const btnNo = document.createElement('button');
            btnNo.type = 'button';
            btnNo.className = 'confirm-btn no';
            btnNo.textContent = 'Hayır';

            const btnYes = document.createElement('button');
            btnYes.type = 'button';
            btnYes.className = 'confirm-btn yes';
            btnYes.textContent = 'Evet';

            btnNo.addEventListener('click', () => closeConfirmOverlay(overlay));
            btnYes.addEventListener('click', async () => {
                btnYes.disabled = true;
                const added = await addToFavorites(product);
                closeConfirmOverlay(overlay);
                if (added) {
                    showFavoritePopup('Ürününüz favorilere eklendi');
                }
            });

            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) closeConfirmOverlay(overlay);
            });

            overlay.__onKeyDown = function onKeyDown(e) {
                if (e.key === 'Escape') closeConfirmOverlay(overlay);
            };
            document.addEventListener('keydown', overlay.__onKeyDown);

            actions.appendChild(btnNo);
            actions.appendChild(btnYes);
            dialog.appendChild(msg);
            dialog.appendChild(actions);
            overlay.appendChild(dialog);
            document.body.appendChild(overlay);

            btnNo.focus();
        }

        // Recalculate summary totals
        function updateSummary() {
            const cart = getCart();
            const summary = document.querySelector('.cart-summary');
            if (!summary) return;
            const subtotal = cart.reduce((sum, item) => sum + ((Number(item.price) || 0) * (Number(item.quantity) || 1)), 0);
            const shipping = subtotal > 0 ? (subtotal > 500 ? 0 : 29.99) : 0;
            const discount = subtotal > 800 ? 50 : 0;
            const total = subtotal + shipping - discount;

            const rows = Array.from(summary.querySelectorAll('.summary-row'));
            const subtotalEl = rows[0] ? rows[0].querySelector('.price') : null;
            const shippingEl = rows[1] ? rows[1].querySelector('.price') : null;
            const discountEl = rows[2] ? rows[2].querySelector('.price') : null;
            const totalEl = summary.querySelector('.summary-row.total .price');

            if (subtotalEl) subtotalEl.textContent = `${subtotal.toFixed(2)} TL`;
            if (shippingEl) shippingEl.textContent = shipping === 0 && subtotal > 0 ? 'ÜCRETSİZ' : `${shipping.toFixed(2)} TL`;
            if (discountEl) discountEl.textContent = `-${discount.toFixed(2)} TL`;
            if (totalEl) totalEl.textContent = `${total.toFixed(2)} TL`;
        }

        // Promo code demo (client-only)
        function applyPromoCode() {
            const promoInput = document.getElementById('promo');
            const promoCode = promoInput.value.trim().toUpperCase();
            
            const validCodes = {
                'BEBEK20': 20,
                'YIL2025': 15,
                'HOSGELDIN': 10
            };

            if (validCodes[promoCode]) {
                const discount = validCodes[promoCode];
                alert(`Promosyon kodu uygulandı! %${discount} indirim kazandınız.`);
                promoInput.value = '';
            } else if (promoCode) {
                alert('Geçersiz promosyon kodu!');
            }
        }

        // Checkout flow (currently clears the cart)
        async function checkoutCart() {
            if (!window.__isLoggedIn) {
                alert('Sipariş vermek için lütfen giriş yapın.');
                window.location.href = 'Giris.php';
                return;
            }

            const cart = getCart();
            
            if (cart.length === 0) {
                alert('Sepetiniz boş!');
                return;
            }

            if (confirm('Siparişinizi onaylıyor musunuz?')) {
                try {
                    const result = await cartApi('clear', {});
                    if (!result || !result.success) {
                        alert((result && result.message) ? result.message : 'Sipariş tamamlanamadı');
                        return;
                    }
                    __dbCartCache = [];
                    alert('Siparişiniz başarıyla oluşturuldu!');
                    window.location.href = 'index.php';
                } catch (e) {
                    alert('Sipariş tamamlanamadı');
                }
            }
        }

        // Boot
        document.addEventListener('DOMContentLoaded', async function() {
            await checkAuth();
            await initCartData();
            renderCart();

            // Promo button
            const promoButton = document.querySelector('.promo-input-group button');
            if (promoButton) {
                promoButton.addEventListener('click', applyPromoCode);
            }

            // Checkout button
            const checkoutButton = document.querySelector('.checkout-btn');
            if (checkoutButton) {
                checkoutButton.addEventListener('click', checkoutCart);
            }
        });
    </script>

    <script src="scripts/header-state.js"></script>
    <script src="bebek-mega.js"></script>
</body>
</html>


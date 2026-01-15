<!doctype html>
<html lang="tr">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>LCW Bebek</title>
        <link rel="stylesheet" href="style.css" />
    </head>

    <body>
        <?php include __DIR__ . '/includes/header.php'; ?>

        <section class="hero" data-hero-slider>
            <div class="hero-slide is-active" style="background-image: url('ISE-311 FOTO/291225-BEBEKLP-YENI.webp');">
                <div class="text-box">
                    <h1>TRENDLER<br />ISIL ISIL</h1>
                    <span class="btn" style="cursor: default;">DAHA FAZLASINI KEŞFET</span>
                </div>
            </div>
            <div class="hero-slide" style="background-image: url('ISE-311 FOTO/291225-BEBEKLP-KIS-FAV.webp');">
                <div class="text-box">
                    <h1>TRENDLER<br />ISIL ISIL</h1>
                    <a href="kiz-bebek.php" class="btn">KIZ BEBEK</a>
                </div>
            </div>
            <div class="hero-slide" style="background-image: url('ISE-311 FOTO/291225-BEBEKLP-SEZON.webp');">
                <div class="text-box">
                    <h1>TRENDLER<br />ISIL ISIL</h1>
                    <a href="erkek-bebek.php" class="btn">ERKEK BEBEK</a>
                </div>
            </div>

            <button class="hero-nav prev" type="button" aria-label="Önceki">‹</button>
            <button class="hero-nav next" type="button" aria-label="Sonraki">›</button>
            <div class="hero-dots" aria-label="Slider noktaları">
                <button class="hero-dot is-active" type="button" aria-label="1"></button>
                <button class="hero-dot" type="button" aria-label="2"></button>
                <button class="hero-dot" type="button" aria-label="3"></button>
            </div>
        </section>

        <section class="home-products" aria-label="Ürünler">
            <h2>Öne Çıkan 10 Ürün</h2>
            <div class="product-grid" id="home-product-grid"></div>
        </section>


</section>
        <script src="scripts/header-state.js"></script>
        <script src="bebek-mega.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const slider = document.querySelector('[data-hero-slider]');
                if (!slider) return;

                const slides = Array.from(slider.querySelectorAll('.hero-slide'));
                const dots = Array.from(slider.querySelectorAll('.hero-dot'));
                const prevBtn = slider.querySelector('.hero-nav.prev');
                const nextBtn = slider.querySelector('.hero-nav.next');

                let activeIndex = 0;
                let timerId;

                const setActive = (index) => {
                    activeIndex = (index + slides.length) % slides.length;
                    slides.forEach((s, i) => s.classList.toggle('is-active', i === activeIndex));
                    dots.forEach((d, i) => d.classList.toggle('is-active', i === activeIndex));
                };

                const start = () => {
                    stop();
                    timerId = setInterval(() => setActive(activeIndex + 1), 4500);
                };

                const stop = () => {
                    if (timerId) clearInterval(timerId);
                    timerId = undefined;
                };

                prevBtn?.addEventListener('click', () => { setActive(activeIndex - 1); start(); });
                nextBtn?.addEventListener('click', () => { setActive(activeIndex + 1); start(); });
                dots.forEach((dot, i) => dot.addEventListener('click', () => { setActive(i); start(); }));

                start();
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', async function() {
                const grid = document.getElementById('home-product-grid');
                if (!grid) return;

                try {
                    const [maleRes, femaleRes] = await Promise.all([
                        fetch('get_products.php?gender=Erkek%20Bebek&limit=10'),
                        fetch('get_products.php?gender=K%C4%B1z%20Bebek&limit=10')
                    ]);

                    const [maleData, femaleData] = await Promise.all([
                        maleRes.json(),
                        femaleRes.json()
                    ]);

                    const maleProducts = (maleData && maleData.success && Array.isArray(maleData.products)) ? maleData.products : [];
                    const femaleProducts = (femaleData && femaleData.success && Array.isArray(femaleData.products)) ? femaleData.products : [];

                    const merged = [];
                    const seen = new Set();
                    [...maleProducts, ...femaleProducts].forEach((p) => {
                        const id = p && typeof p.id !== 'undefined' ? String(p.id) : '';
                        if (!id || seen.has(id)) return;
                        seen.add(id);
                        merged.push(p);
                    });

                    if (merged.length === 0) {
                        grid.innerHTML = '<p style="grid-column: 1/-1; text-align: center; padding: 24px;">Henüz ürün bulunmamaktadır.</p>';
                        return;
                    }

                    grid.innerHTML = '';
                    merged.slice(0, 10).forEach((product) => {
                        const card = document.createElement('a');
                        card.className = 'product-card';
                        card.href = `urun-detay.php?id=${encodeURIComponent(product.id)}`;
                        card.innerHTML = `
                            <img src="${product.image}" alt="${product.name}" class="product-image" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22250%22 height=%22220%22%3E%3Crect fill=%22%23ddd%22 width=%22250%22 height=%22220%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22%3EResim Yok%3C/text%3E%3C/svg%3E'" />
                            <div class="product-details">
                                <h4>${product.name}</h4>
                                <div class="product-price">${product.price} TL</div>
                            </div>
                        `;
                        grid.appendChild(card);
                    });
                } catch (e) {
                    console.error('Ana sayfa ürünleri yüklenemedi:', e);
                    grid.innerHTML = '<p style="grid-column: 1/-1; text-align: center; padding: 24px; color: red;">Ürünler yüklenirken hata oluştu.</p>';
                }
            });
        </script>

        <script>
            // Small client-side header helpers (kept for legacy pages)
            document.addEventListener('DOMContentLoaded', function() {
                // Update cart badge from localStorage
                function updateCartCount() {
                    const cart = JSON.parse(localStorage.getItem('cart')) || [];
                    const totalItems = cart.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
                    const cartLink = document.getElementById('cart-link');
                    if (cartLink) {
                        cartLink.textContent = totalItems > 0 ? `Sepetim (${totalItems})` : 'Sepetim';
                    }
                }

                // Show a quick greeting if localStorage has a user
                function updateUserInfo() {
                    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
                    const userLink = document.getElementById('user-link');
                    
                    if (currentUser && userLink) {
                        const firstName = currentUser.name.split(' ')[0];
                        userLink.textContent = `Merhaba, ${firstName}`;
                        userLink.href = '#';
                        userLink.addEventListener('click', function(e) {
                            e.preventDefault();
                            if (confirm('Çıkış yapmak istediğinize emin misiniz?')) {
                                localStorage.removeItem('currentUser');
                                window.location.reload();
                            }
                        });
                    }
                }

                updateCartCount();
                updateUserInfo();
            });
        </script>
       
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
</html>



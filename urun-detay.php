<?php
/**
 * Product detail page.
 * Loads the product (DB first, then local JSON fallback) and renders UI actions.
 */
require_once 'config.php';

$productId = (int)($_GET['id'] ?? 0);
$from = $_GET['from'] ?? '';

$product = null;
$variants = [];

if ($productId > 0) {
    $product = db_query_one(
        "SELECT id, name, description, price, image, category, gender, age_group, stock FROM products WHERE id = :id",
        ['id' => $productId]
    );

    if ($product) {
        $variants = db_query_all(
            "SELECT size_label, color_label, stock_qty
             FROM product_variants
             WHERE product_id = :pid AND is_active = 'Y'
             ORDER BY size_label NULLS LAST, color_label NULLS LAST",
            ['pid' => $productId]
        );
    }

    // If not found in DB, fallback to local JSON dataset
    if (!$product) {
        $localFile = __DIR__ . '/products_local.json';
        if (file_exists($localFile)) {
            $all = json_decode(file_get_contents($localFile), true);
            $products = $all['products'] ?? [];
            foreach ($products as $p) {
                if ((int)($p['id'] ?? 0) === $productId) {
                    // Normalize to the same key casing returned by db_query_one/db_query_all
                    $product = [
                        'id' => (int)($p['id'] ?? 0),
                        'name' => (string)($p['name'] ?? ''),
                        'description' => (string)($p['description'] ?? ''),
                        'price' => (float)($p['price'] ?? 0),
                        'image' => (string)($p['image'] ?? ''),
                        'category' => (string)($p['category'] ?? ''),
                        'gender' => (string)($p['gender'] ?? ''),
                        'age_group' => (string)($p['age_group'] ?? ''),
                    ];
                    $variants = [];
                    break;
                }
            }
        }
    }
}

function e($value) {
    if ($value === null) {
        return '';
    }

    // Oracle CLOB/BLOB (OCILob) support
    if (is_object($value)) {
        if (method_exists($value, 'load')) {
            $value = $value->load();
        } elseif (function_exists('oci_lob_load')) {
            $value = oci_lob_load($value);
        } elseif (method_exists($value, 'size') && method_exists($value, 'read')) {
            $size = $value->size();
            $value = $size ? $value->read($size) : '';
        } elseif (method_exists($value, 'read')) {
            // Fallback: try to read up to 1MB
            $value = $value->read(1024 * 1024);
        } else {
            $value = '';
        }
    }

    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$category = $product['category'] ?? '';
$gender = $product['gender'] ?? '';
$name = $product['name'] ?? 'Ürün';

// Decide back links based on the "from" query param
$genderLink = '';
$genderLabel = '';

if ($from === 'kiz') {
    // Coming from the girls list
    $genderLink = 'kiz-bebek.php';
    $genderLabel = 'Kız Bebek';
} elseif ($from === 'erkek') {
    // Coming from the boys list
    $genderLink = 'erkek-bebek.php';
    $genderLabel = 'Erkek Bebek';
} elseif ($from === 'bebek') {
    // Coming from home page; don't show a gender link
    $genderLink = '';
    $genderLabel = '';
} else {
    // Fallback: derive link from product gender
    if ($gender === 'Erkek' || $gender === 'Erkek Bebek') {
        $genderLink = 'erkek-bebek.php';
        $genderLabel = 'Erkek Bebek';
    } elseif ($gender === 'Kız' || $gender === 'Kız Bebek') {
        $genderLink = 'kiz-bebek.php';
        $genderLabel = 'Kız Bebek';
    }
    // For Unisex/other cases we keep links empty
}

// Home page link
$babyListLink = 'index.php';

// Which page should category links point to
$categoryPageLink = !empty($genderLink) ? $genderLink : $babyListLink;

$sizes = [];
foreach ($variants as $v) {
    $label = trim((string)($v['size_label'] ?? ''));
    if ($label !== '') {
        $sizes[$label] = true;
    }
}
$sizeLabels = array_keys($sizes);

// If product comes from local JSON (no variants), provide a simple default size set
if ($product && count($sizeLabels) === 0 && count($variants) === 0) {
    $sizeLabels = ['1 Yaş', '2 Yaş', '3 Yaş', '4 Yaş'];
}

$colors = [];
foreach ($variants as $v) {
    $label = trim((string)($v['color_label'] ?? ''));
    if ($label !== '') {
        $colors[$label] = true;
    }
}
$colorLabels = array_keys($colors);
$primaryColor = $colorLabels[0] ?? '';

// Stock flag for UI
$stock = (int)($product['stock'] ?? $product['STOCK'] ?? 100);
$isOutOfStock = $stock <= 0;

?><!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo e($name); ?> - Ürün Detay</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        .detail-page {
            padding: 30px 60px 50px;
            background: #f8f8f8;
            min-height: calc(100vh - var(--header-offset));
        }

        .detail-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .detail-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            overflow: hidden;
            display: grid;
            grid-template-columns: minmax(520px, 1fr) 420px;
        }

        .detail-gallery {
            padding: 26px;
            background: #fff;
        }

        .detail-image-wrap {
            width: 100%;
            background: #f2f2f2;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 520px;
        }

        .detail-image {
            width: 100%;
            height: 520px;
            object-fit: contain;
            display: block;
            background: transparent;
        }

        .detail-thumbs {
            display: flex;
            gap: 10px;
            margin-top: 14px;
        }

        .detail-thumb {
            width: 64px;
            height: 64px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: #fff;
            padding: 0;
            cursor: pointer;
            overflow: hidden;
        }

        .detail-thumb.is-active {
            border-color: #111;
        }

        .detail-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .detail-body {
            padding: 26px 26px 30px;
            border-left: 1px solid #eee;
        }

        .detail-title {
            font-size: 20px;
            font-weight: 700;
            color: #222;
            margin-bottom: 10px;
        }

        .detail-rating {
            font-size: 13px;
            color: #666;
            margin-bottom: 14px;
        }

        .detail-price {
            font-size: 20px;
            font-weight: 800;
            color: #000;
            margin-bottom: 18px;
        }

        .detail-attr {
            display: grid;
            gap: 10px;
            margin-bottom: 18px;
            color: #333;
            font-size: 13px;
        }

        .detail-attr .row {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .detail-attr .label {
            color: #666;
            min-width: 54px;
        }

        .size-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 10px;
        }

        .size-option {
            border: 1px solid #222;
            background: #fff;
            padding: 10px 0;
            border-radius: 2px;
            font-size: 13px;
            width: 84px;
            cursor: pointer;
        }

        .size-option.is-selected {
            background: #111;
            color: #fff;
        }

        .detail-actions {
            display: grid;
            grid-template-columns: 1fr 52px;
            gap: 10px;
            margin-top: 18px;
        }

        .detail-add-btn {
            border: 1px solid #111;
            background: #111;
            color: #fff;
            padding: 14px 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .detail-add-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .detail-add-btn.out-of-stock {
            background: #dc3545;
            border-color: #dc3545;
            opacity: 0.9;
            cursor: not-allowed;
        }

        .detail-fav-btn {
            border: 1px solid #111;
            background: #fff;
            cursor: pointer;
            font-size: 22px;
            line-height: 1;
        }

        .detail-fav-btn.is-active {
            color: #111;
        }

        .detail-desc {
            margin-top: 18px;
            color: #444;
            font-size: 14px;
            line-height: 1.5;
            white-space: pre-wrap;
        }

        .not-found {
            padding: 40px 60px;
            background: #f8f8f8;
            color: #333;
        }

        @media (max-width: 900px) {
            .detail-page { padding: 20px 16px 40px; }
            .breadcrumb { padding: 16px; }
            .detail-card { grid-template-columns: 1fr; }
            .detail-body { border-left: 0; border-top: 1px solid #eee; }
            .detail-image-wrap { min-height: 360px; }
            .detail-image { height: 360px; }
        }
    </style>
</head>
<body>
<header>
    <div class="header-top">
        <a href="index.php" class="logo">LCW</a>
        <div class="search-bar">
            <input type="text" placeholder="Ara" />
        </div>
        <div class="menu-right" data-hydrated="0">
            <a href="Giris.php" id="user-link">Giriş Yap</a>
            <a href="Favorilerim.php">Favorilerim</a>
            <a href="Sepetim.php" id="cart-link">Sepetim</a>
        </div>
    </div>

    <nav>
        <a href="#">FIRSAT ALANI</a>
        <a href="#">KADIN</a>
        <a href="#">ERKEK</a>
        <a href="#">KIZ ÇOCUK</a>
        <a href="#">ERKEK ÇOCUK</a>

        <div class="dropdown bebek-dropdown">
            <span class="active">BEBEK</span>

            <div class="dropdown-content bebek-mega">
                <div class="bebek-tabs">
                    <span class="bebek-tab is-active" data-panel="kiz">
                        <a href="kiz-bebek.php">KIZ BEBEK (1-4 YAŞ)</a>
                    </span>
                    <span class="bebek-tab" data-panel="erkek">
                        <a href="erkek-bebek.php">ERKEK BEBEK (1-4 YAŞ)</a>
                    </span>
                </div>

                <div class="bebek-panels">
                    <div class="bebek-panel is-active" data-panel="kiz">
                        <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 40px; align-items: flex-start;">
                            <div>
                                <h3>İNDİRİM</h3>
                                <a href="#">İndirim</a>
                                <br />

                                <h3>YENİ GELENLER</h3>
                                <a href="#">Yeni Gelenler</a>
                                <br />

                                <h3>ÇOK SATANLAR</h3>
                                <a href="#">Çok Satanlar</a>
                                <br />

                                <h3>YENİ YIL KOLEKSİYONU</h3>
                                <a href="#">Yeni Yıl Koleksiyonu</a>
                                <br />

                                <h3>BAMBAŞKA FİYATLAR</h3>
                                <a href="#">Bambaşka Fiyatlar</a>
                                <br />

                                <h3>SEVİMLİ ÇORAPLAR</h3>
                                <a href="#">Sevimli Çoraplar</a>
                            </div>

                            <div>
                                <h3>GİYİM</h3>
                                <a href="#">Takım</a>
                                <a href="#">Mont | Kaban</a>
                                <a href="#">Hırka</a>
                                <a href="#">Çıtçıtlı Body</a>
                                <a href="#">Tulum</a>
                                <a href="#">Çoklu Paketler</a>
                                <a href="#">Sweatshirt</a>
                                <a href="#">Eşofman Altı</a>
                                <a href="#">Tişört</a>
                                <a href="#">Yağmurluk</a>
                                <a href="#">Yelek</a>
                                <a href="#">Ceket</a>
                                <a href="#">Kazak</a>
                                <a href="#">Gömlek</a>
                                <a href="#">Jean</a>
                                <a href="#">Pantolon</a>
                                <a href="#">Şort</a>
                                <a href="#">Etek</a>
                                <a href="#">Salopet</a>
                                <br />

                                <h3>İÇ GİYİM | PİJAMA | ÇORAP</h3>
                                <a href="#">Pijama</a>
                                <a href="#">Uyku Tulumu</a>
                                <a href="#">İç Giyim</a>
                                <a href="#">Çorap</a>
                            </div>

                            <div>
                                <h3>AYAKKABI</h3>
                                <a href="#">Bot</a>
                                <a href="#">Ev Terliği | Panduf</a>
                                <a href="#">Spor Ayakkabı</a>
                                <a href="#">İlk Adım Ayakkabısı</a>
                                <a href="#">Babet</a>
                                <br />

                                <h3>AKSESUAR</h3>
                                <a href="#">Atkı | Bere | Eldiven</a>
                                <a href="#">Takı | Saç Aksesuarları</a>
                                <a href="#">Oyuncak</a>
                                <br />

                                <h3>YAŞA GÖRE AL</h3>
                                <a href="#">9-12 Ay</a>
                                <a href="#">12-18 Ay</a>
                                <a href="#">18-24 Ay</a>
                                <a href="#">2-3 Yaş</a>
                                <a href="#">3-4 Yaş</a>
                            </div>

                            <div>
                                <h3>ÖNE ÇIKANLAR</h3>
                                <a href="#"><img src="images/kiz-yeni-yil.jpg" alt="Yeni Yıl Koleksiyonu" style="width: 100%; max-width: 160px" />Yeni Yıl Koleksiyonu</a>
                                <a href="#"><img src="images/kiz-lisansli.jpg" alt="Lisanslı Ürünler" style="width: 100%; max-width: 160px" />Lisanslı Ürünler</a>
                                <a href="#"><img src="images/kiz-mevsimlik.jpg" alt="Mevsimlik İhtiyaçlar" style="width: 100%; max-width: 160px" />Mevsimlik İhtiyaçlar</a>
                                <a href="#"><img src="images/kiz-pamuk.jpg" alt="%100 Pamuklular" style="width: 100%; max-width: 160px" />%100 Pamuklular</a>

                                <br />
                                <a href="#" style="display: inline-block; margin-top: 8px;">Tüm Kız Bebek Ürünleri &gt;</a>
                            </div>
                        </div>
                    </div>

                    <div class="bebek-panel" data-panel="erkek">
                        <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 40px; align-items: flex-start;">
                            <div>
                                <h3>İNDİRİM</h3>
                                <a href="#">İndirim</a>
                                <br />

                                <h3>YENİ GELENLER</h3>
                                <a href="#">Yeni Gelenler</a>
                                <br />

                                <h3>ÇOK SATANLAR</h3>
                                <a href="#">Çok Satanlar</a>
                                <br />

                                <h3>YENİ YIL KOLEKSİYONU</h3>
                                <a href="#">Yeni Yıl Koleksiyonu</a>
                                <br />

                                <h3>BAMBAŞKA FİYATLAR</h3>
                                <a href="#">Bambaşka Fiyatlar</a>
                                <br />

                                <h3>SEVİMLİ ÇORAPLAR</h3>
                                <a href="#">Sevimli Çoraplar</a>
                                <br />

                                <h3>GİYİM</h3>
                                <a href="#">Takım</a>
                                <a href="#">Mont | Kaban</a>
                                <a href="#">Hırka</a>
                                <a href="#">Çıtçıtlı Body</a>
                                <a href="#">Tulum</a>
                                <a href="#">Çoklu Paketler</a>
                                <a href="#">Sweatshirt</a>
                                <a href="#">Eşofman Altı</a>
                                <a href="#">Tişört</a>
                            </div>

                            <div>
                                <h3>GİYİM (DEVAM)</h3>
                                <a href="#">Yağmurluk</a>
                                <a href="#">Yelek</a>
                                <a href="#">Ceket</a>
                                <a href="#">Kazak</a>
                                <a href="#">Gömlek</a>
                                <a href="#">Jean</a>
                                <a href="#">Pantolon</a>
                                <a href="#">Şort</a>
                                <a href="#">Salopet</a>
                                <br />

                                <h3>İÇ GİYİM | PİJAMA | ÇORAP</h3>
                                <a href="#">Pijama</a>
                                <a href="#">Uyku Tulumu</a>
                                <a href="#">İç Giyim</a>
                                <a href="#">Çorap</a>
                            </div>

                            <div>
                                <h3>AYAKKABI</h3>
                                <a href="#">Bot</a>
                                <a href="#">Ev Terliği | Panduf</a>
                                <a href="#">Spor Ayakkabı</a>
                                <br />

                                <h3>AKSESUAR</h3>
                                <a href="#">Atkı | Bere | Eldiven</a>
                                <a href="#">Kemer | Pantolon Askısı</a>
                                <a href="#">Oyuncak</a>
                                <br />

                                <h3>YAŞA GÖRE AL</h3>
                                <a href="#">9-12 Ay</a>
                                <a href="#">12-18 Ay</a>
                                <a href="#">18-24 Ay</a>
                                <a href="#">2-3 Yaş</a>
                                <a href="#">3-4 Yaş</a>
                            </div>

                            <div>
                                <h3>ÖNE ÇIKANLAR</h3>
                                <a href="#"><img src="images/erkek-yeni-yil.jpg" alt="Yeni Yıl Koleksiyonu" style="width: 100%; max-width: 160px" />Yeni Yıl Koleksiyonu</a>
                                <a href="#"><img src="images/erkek-mevsimlik.jpg" alt="Mevsimlik İhtiyaçlar" style="width: 100%; max-width: 160px" />Mevsimlik İhtiyaçlar</a>
                                <a href="#"><img src="images/erkek-pamuk.jpg" alt="%100 Pamuklular" style="width: 100%; max-width: 160px" />%100 Pamuklular</a>
                                <a href="#"><img src="images/erkek-lisansli.jpg" alt="Lisanslı Ürünler" style="width: 100%; max-width: 160px" />Lisanslı Ürünler</a>

                                <br />
                                <a href="#" style="display: inline-block; margin-top: 8px;">Tüm Erkek Bebek Ürünleri &gt;</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <a href="#">EV | YAŞAM</a>
        <a href="#">KOZMETİK</a>
        <a href="#">BÜYÜK BEDEN</a>
        <a href="#">YENİ YIL</a>
        <a href="#">MARKALAR</a>
        <a href="#">TÜM KATEGORİLER</a>
    </nav>
</header>

<div class="breadcrumb" aria-label="Breadcrumb">
    <a href="index.php">Ana Sayfa</a>
    <span class="breadcrumb-sep">&gt;</span>
    <a href="<?php echo e($babyListLink); ?>">Bebek</a>
    <?php if (!empty($genderLabel) && !empty($genderLink)) { ?>
        <span class="breadcrumb-sep">&gt;</span>
        <a href="<?php echo e($genderLink); ?>"><?php echo e($genderLabel); ?></a>
    <?php } elseif (!empty($genderLabel)) { ?>
        <span class="breadcrumb-sep">&gt;</span>
        <span><?php echo e($genderLabel); ?></span>
    <?php } ?>
    <?php if (!empty($category)) { ?>
        <span class="breadcrumb-sep">&gt;</span>
        <a href="<?php echo e($categoryPageLink); ?>?category=<?php echo rawurlencode((string)$category); ?>"><?php echo e($category); ?></a>
    <?php } ?>
    <span class="breadcrumb-sep">&gt;</span>
    <span><?php echo e($name); ?></span>
</div>

<?php if (!$product) { ?>
    <div class="not-found">
        <h2>Ürün bulunamadı</h2>
        <p>Geçerli bir ürün seçip tekrar deneyin.</p>
    </div>
<?php } else { ?>
    <main class="detail-page">
        <div class="detail-container">
            <div class="detail-card" id="detailCard"
                 data-product-id="<?php echo (int)$productId; ?>"
                 data-product-name="<?php echo e($name); ?>"
                  data-product-price="<?php echo e($product['price']); ?>"
                  data-product-image="<?php echo e($product['image']); ?>"
                  data-product-stock="<?php echo (int)$stock; ?>">

                <div class="detail-gallery">
                    <div class="detail-image-wrap">
                        <img
                            id="detailMainImage"
                            class="detail-image"
                            src="<?php echo e($product['image']); ?>"
                            alt="<?php echo e($name); ?>"
                            onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22720%22 height=%22520%22%3E%3Crect fill=%22%23ddd%22 width=%22720%22 height=%22520%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22%3EResim Yok%3C/text%3E%3C/svg%3E'" />
                    </div>

                    <div class="detail-thumbs" aria-label="Ürün görselleri">
                        <button type="button" class="detail-thumb is-active" data-src="<?php echo e($product['image']); ?>" aria-label="Görsel 1">
                            <img src="<?php echo e($product['image']); ?>" alt="<?php echo e($name); ?> küçük görsel" />
                        </button>
                    </div>
                </div>

                <div class="detail-body">
                    <div class="detail-title"><?php echo e($name); ?></div>
                    <div class="detail-rating">Ürünü İlk Sen Değerlendir</div>
                    <div class="detail-price"><?php echo e($product['price']); ?> TL</div>

                    <div class="detail-attr">
                        <div class="row"><span class="label">Renk:</span> <span><?php echo e($primaryColor ?: '-'); ?></span></div>
                        <div class="row"><span class="label">Kategori:</span> <span><?php echo e($category ?: '-'); ?></span></div>
                        <div class="row"><span class="label">Cinsiyet:</span> <span><?php echo e($gender ?: '-'); ?></span></div>
                    </div>

                    <div class="detail-sizes" aria-label="Beden">
                        <div style="font-size:13px; font-weight:700; color:#222;">Beden:</div>
                        <?php if (count($sizeLabels) === 0) { ?>
                            <div style="margin-top:10px; color:#666; font-size:13px;">-</div>
                        <?php } else { ?>
                            <div class="size-list" id="sizeList">
                                <?php foreach ($sizeLabels as $size) { ?>
                                    <button type="button" class="size-option" data-size="<?php echo e($size); ?>"><?php echo e($size); ?></button>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="detail-actions">
                        <?php if ($isOutOfStock) { ?>
                            <button type="button" class="detail-add-btn out-of-stock" id="addToCartBtn" disabled>Stok Yok</button>
                        <?php } else { ?>
                            <button type="button" class="detail-add-btn" id="addToCartBtn" <?php echo count($sizeLabels) > 0 ? 'disabled' : ''; ?>>Sepete Ekle</button>
                        <?php } ?>
                        <button type="button" class="detail-fav-btn" id="favBtn" aria-label="Favoriye ekle">♡</button>
                    </div>

                    <?php if (!empty($product['description'])) { ?>
                        <div class="detail-desc"><?php echo e($product['description']); ?></div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>
<?php } ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const detailCard = document.getElementById('detailCard');
        const mainImage = document.getElementById('detailMainImage');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const favBtn = document.getElementById('favBtn');
        const sizeList = document.getElementById('sizeList');
        let selectedSize = '';

        // Session state
        window.__isLoggedIn = false;
        let __currentUser = null;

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

        function updateCartCount() {
            (async () => {
                const cartLink = document.getElementById('cart-link');
                if (!cartLink) return;
                
                // Find or create the label span (header-state.js may inject it)
                let span = cartLink.querySelector('span');
                const updateText = (text) => {
                    if (span) {
                        span.textContent = text;
                    } else {
                        cartLink.textContent = text;
                    }
                };
                
                if (!window.__isLoggedIn) {
                    updateText('Sepetim');
                    return;
                }
                try {
                    const res = await fetch('cart_process.php?action=get', { credentials: 'same-origin' });
                    const data = await res.json();
                    if (data && data.success && Array.isArray(data.items)) {
                        const totalItems = data.items.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
                        updateText(totalItems > 0 ? `Sepetim (${totalItems})` : 'Sepetim');
                        return;
                    }
                } catch (e) {
                    // ignore
                }
                updateText('Sepetim');
            })();
        }

        function updateUserInfo() {
            const userLink = document.getElementById('user-link');
            if (window.__isLoggedIn && __currentUser && userLink) {
                const firstName = (__currentUser.name || '').split(' ')[0];
                userLink.textContent = firstName ? `Merhaba, ${firstName}` : 'Hesabım';
                userLink.href = '#';
                userLink.addEventListener('click', async function(e) {
                    e.preventDefault();
                    if (confirm('Çıkış yapmak istediğinize emin misiniz?')) {
                        try {
                            await fetch('logout.php', { credentials: 'same-origin' });
                        } catch {}
                        localStorage.removeItem('currentUser');
                        window.location.reload();
                    }
                });
            }
        }

        function initThumbs() {
            const thumbs = Array.from(document.querySelectorAll('.detail-thumb'));
            if (!thumbs.length || !mainImage) return;
            thumbs.forEach((btn) => {
                btn.addEventListener('click', () => {
                    thumbs.forEach((b) => b.classList.remove('is-active'));
                    btn.classList.add('is-active');
                    const src = btn.getAttribute('data-src') || '';
                    if (src) mainImage.src = src;
                });
            });
        }

        function initSizes() {
            // If there are no size options, allow add-to-cart immediately
            if (!sizeList) {
                if (addToCartBtn) addToCartBtn.disabled = false;
                return;
            }
            if (!addToCartBtn) return;
            
            const buttons = Array.from(sizeList.querySelectorAll('.size-option'));
            
            // If the list is empty, keep the button enabled
            if (!buttons.length) {
                addToCartBtn.disabled = false;
                return;
            }

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    buttons.forEach((b) => b.classList.remove('is-selected'));
                    btn.classList.add('is-selected');
                    selectedSize = btn.getAttribute('data-size') || '';
                    addToCartBtn.disabled = !selectedSize;
                });
            });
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

        function initFavorite() {
            if (!detailCard || !favBtn) return;
            const productId = parseInt(detailCard.getAttribute('data-product-id') || '0', 10);
            if (!productId) return;

            (async () => {
                if (!window.__isLoggedIn) {
                    favBtn.classList.remove('is-active');
                    favBtn.textContent = '♡';
                    return;
                }

                try {
                    const res = await fetch('favorites_process.php?action=get', { credentials: 'same-origin' });
                    const data = await res.json();
                    if (data && data.success && Array.isArray(data.favorites)) {
                        const isFav = data.favorites.some((f) => String(f.product_id) === String(productId));
                        favBtn.classList.toggle('is-active', isFav);
                        favBtn.textContent = isFav ? '♥' : '♡';
                        return;
                    }
                } catch (e) {
                    // ignore
                }

                favBtn.classList.remove('is-active');
                favBtn.textContent = '♡';
            })();

            favBtn.addEventListener('click', () => {
                if (!window.__isLoggedIn) {
                    alert('Favorilere eklemek için lütfen giriş yapın.');
                    window.location.href = 'Giris.php';
                    return;
                }

                const product = {
                    id: productId,
                    name: detailCard.getAttribute('data-product-name') || '',
                    price: parseFloat(detailCard.getAttribute('data-product-price') || '0') || 0,
                    image: detailCard.getAttribute('data-product-image') || ''
                };

                (async () => {
                    try {
                        const isActive = favBtn.classList.contains('is-active');
                        const action = isActive ? 'remove' : 'add';
                        const data = await favoritesApi(action, productId);
                        if (data && data.success) {
                            const nowFav = action === 'add';
                            favBtn.classList.toggle('is-active', nowFav);
                            favBtn.textContent = nowFav ? '♥' : '♡';
                            if (nowFav) showFavoritePopup('Ürününüz favorilere eklendi');
                            return;
                        } else {
                            alert(data.message || 'İşlem gerçekleştirilemedi.');
                        }
                    } catch (e) {
                        alert('İşlem gerçekleştirilemedi.');
                    }
                })();
            });
        }

        function initAddToCart() {
            if (!detailCard || !addToCartBtn) return;
            const productId = parseInt(detailCard.getAttribute('data-product-id') || '0', 10);
            if (!productId) return;
            
            // Quick stock guard (button might already be disabled)
            const productStock = parseInt(detailCard.getAttribute('data-product-stock') || '100', 10);
            if (productStock <= 0) {
                // If out of stock, keep the button disabled
                addToCartBtn.disabled = true;
                return;
            }

            addToCartBtn.addEventListener('click', () => {
                if (!window.__isLoggedIn) {
                    alert('Sepete eklemek için lütfen giriş yapın.');
                    window.location.href = 'Giris.php';
                    return;
                }

                const product = {
                    id: productId,
                    name: detailCard.getAttribute('data-product-name') || '',
                    price: parseFloat(detailCard.getAttribute('data-product-price') || '0') || 0,
                    image: detailCard.getAttribute('data-product-image') || '',
                    quantity: 1,
                    size: selectedSize || undefined
                };

                (async () => {
                    try {
                        const data = await cartApi('add', {
                            product_id: productId,
                            quantity: 1,
                            size: product.size || ''
                        });
                        if (data && data.success) {
                            updateCartCount();
                            alert('Ürün sepete eklendi!');
                            return;
                        } else {
                            alert(data.message || 'Ürün sepete eklenemedi.');
                        }
                    } catch (e) {
                        alert('Ürün sepete eklenemedi.');
                    }
                })();
            });
        }

        // Kick off: fetch auth state and wire up UI
        (async () => {
            await checkAuth();
            updateCartCount();
            updateUserInfo();
            initThumbs();
            initSizes();
            initFavorite();
            initAddToCart();
        })();
    });
</script>

    <script src="scripts/header-state.js"></script>
    <script src="bebek-mega.js"></script>
</body>
</html>



<?php
/**
 * API endpoint: returns product lists from DB, with a local JSON fallback.
 */
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

// Try DB connection, fallback to local JSON data if connection fails
try {
    $conn = getDbConnection();
    $use_local = false;
} catch (Exception $e) {
    $conn = null;
    $use_local = true;
}

// Allow forcing local data with ?local=1 (useful for testing without DB)
if (isset($_GET['local']) && $_GET['local'] == '1') {
    $use_local = true;
}

// Read query params (filters + paging)
$gender = $_GET['gender'] ?? '';
$category = $_GET['category'] ?? '';
$limit = (int)($_GET['limit'] ?? 50);
$page = (int)($_GET['page'] ?? 1);
$include_sizes = (int)($_GET['include_sizes'] ?? 0) === 1;
if ($limit <= 0) {
    $limit = 50;
}
if ($limit > 100) {
    $limit = 100;
}
if ($page <= 0) {
    $page = 1;
}
$offset = ($page - 1) * $limit;
// Gender mapping
$genderMap = ['Kız Bebek' => 'Kız', 'Erkek Bebek' => 'Erkek'];
if (!empty($gender) && isset($genderMap[$gender])) {
    $gender = $genderMap[$gender];
}

// If using local data (no DB), load products from JSON
if ($use_local) {
    $localFile = __DIR__ . '/products_local.json';
    if (!file_exists($localFile)) {
        echo json_encode(['success' => false, 'message' => 'Yerel ürün verisi bulunamadı.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $all = json_decode(file_get_contents($localFile), true);
    $products = $all['products'] ?? [];

    // Apply gender filter (and always include Unisex)
    if (!empty($gender)) {
        $products = array_filter($products, function($p) use ($gender) {
            return ($p['gender'] === $gender) || ($p['gender'] === 'Unisex');
        });
    }
    // apply category filter
    if (!empty($category)) {
        $products = array_filter($products, function($p) use ($category) {
            return ($p['category'] ?? '') === $category;
        });
    }
    $products = array_values($products);
    $totalCount = count($products);
    $totalPages = ceil($totalCount / $limit);
    
    // Apply pagination
    $products = array_slice($products, $offset, $limit);

    if ($include_sizes) {
        foreach ($products as &$p) {
            $cat = (string)($p['category'] ?? '');
            if ($cat === 'Aksesuar') {
                $p['sizes'] = [];
            } else {
                $p['sizes'] = ['1 Yaş', '2 Yaş', '3 Yaş', '4 Yaş'];
            }
        }
        unset($p);
    }

    echo json_encode([
        'success' => true, 
        'products' => $products, 
        'count' => count($products), 
        'total' => $totalCount,
        'page' => $page,
        'totalPages' => $totalPages,
        'source' => 'local'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// DB mode: read total count first
$countSql = "SELECT COUNT(*) as total FROM products WHERE 1=1";
if (!empty($gender)) {
    $countSql .= " AND (gender = :gender OR gender = 'Unisex')";
}
if (!empty($category)) {
    $countSql .= " AND category = :category";
}
$countStid = oci_parse($conn, $countSql);
if (!empty($gender)) {
    oci_bind_by_name($countStid, ':gender', $gender);
}
if (!empty($category)) {
    oci_bind_by_name($countStid, ':category', $category);
}
oci_execute($countStid);
$countRow = oci_fetch_assoc($countStid);
$totalCount = (int)($countRow['TOTAL'] ?? 0);
$totalPages = ceil($totalCount / $limit);
oci_free_statement($countStid);

if ($include_sizes) {
    $sql = "
        SELECT
            p.id,
            p.name,
            p.price,
            p.image,
            p.category,
            p.gender,
            p.stock,
            NVL(LISTAGG(v.size_label, '|') WITHIN GROUP (ORDER BY v.size_label), '') AS sizes
        FROM products p
        LEFT JOIN product_variants v
          ON v.product_id = p.id
         AND NVL(v.is_active, 'Y') = 'Y'
         AND v.size_label IS NOT NULL
        WHERE 1=1";
    if (!empty($gender)) {
        $sql .= " AND (p.gender = :gender OR p.gender = 'Unisex')";
    }
    if (!empty($category)) {
        $sql .= " AND p.category = :category";
    }
    $sql .= "
        GROUP BY p.id, p.name, p.price, p.image, p.category, p.gender, p.stock
        ORDER BY p.name ASC
        OFFSET " . $offset . " ROWS FETCH NEXT " . $limit . " ROWS ONLY";
    $stid = oci_parse($conn, $sql);
    if (!empty($gender)) {
        oci_bind_by_name($stid, ':gender', $gender);
    }
    if (!empty($category)) {
        oci_bind_by_name($stid, ':category', $category);
    }
} else {
    $sql = "SELECT id, name, price, image, category, gender, stock FROM products WHERE 1=1";
    if (!empty($gender)) {
        $sql .= " AND (gender = :gender OR gender = 'Unisex')";
    }
    if (!empty($category)) {
        $sql .= " AND category = :category";
    }
    $sql .= " ORDER BY name ASC OFFSET " . $offset . " ROWS FETCH NEXT " . $limit . " ROWS ONLY";

    $stid = oci_parse($conn, $sql);
    if (!empty($gender)) {
        oci_bind_by_name($stid, ':gender', $gender);
    }
    if (!empty($category)) {
        oci_bind_by_name($stid, ':category', $category);
    }
}

$ok = @oci_execute($stid);
if (!$ok) {
    $e = oci_error($stid);
    echo json_encode(['success' => false, 'message' => 'Sorgu hatası', 'oracle' => ($e['message'] ?? null)], JSON_UNESCAPED_UNICODE);
    exit;
}

$products = [];
while ($row = oci_fetch_assoc($stid)) {
    $sizes = [];
    if ($include_sizes) {
        $sizesStr = (string)($row['SIZES'] ?? '');
        if ($sizesStr !== '') {
            $parts = array_filter(array_map('trim', explode('|', $sizesStr)), function($v) { return $v !== ''; });
            $sizes = array_values(array_unique($parts));
        }
    }
    $products[] = [
        'id' => $row['ID'],
        'name' => $row['NAME'],
        'price' => $row['PRICE'],
        'image' => $row['IMAGE'],
        'category' => $row['CATEGORY'],
        'gender' => $row['GENDER'],
        'stock' => (int)($row['STOCK'] ?? 0),
        'sizes' => $sizes
    ];
}

oci_free_statement($stid);
oci_close($conn);

echo json_encode([
    'success' => true, 
    'products' => $products, 
    'count' => count($products),
    'total' => $totalCount,
    'page' => $page,
    'totalPages' => $totalPages,
    'source' => 'db'
], JSON_UNESCAPED_UNICODE);
?>



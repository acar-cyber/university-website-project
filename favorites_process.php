<?php
/**
 * API endpoint: favorites operations (add/remove/get) for the logged-in user.
 */
require_once 'config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Lütfen giriş yapınız']);
    exit;
}

$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'add':
            $productId = (int)($_POST['product_id'] ?? 0);
            if ($productId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Geçersiz ürün']);
                exit;
            }

            // Prevent duplicates
            $exists = db_query_one(
                "SELECT id FROM favorites WHERE user_id = :user_id AND product_id = :product_id",
                ['user_id' => $userId, 'product_id' => $productId]
            );
            if ($exists) {
                echo json_encode(['success' => false, 'message' => 'Ürün zaten favorilerde']);
                exit;
            }

            db_execute(
                "INSERT INTO favorites (user_id, product_id) VALUES (:user_id, :product_id)",
                ['user_id' => $userId, 'product_id' => $productId]
            );
            echo json_encode(['success' => true, 'message' => 'Ürün favorilere eklendi']);
            break;

        case 'remove':
            $productId = (int)($_POST['product_id'] ?? 0);
            db_execute(
                "DELETE FROM favorites WHERE user_id = :user_id AND product_id = :product_id",
                ['user_id' => $userId, 'product_id' => $productId]
            );
            echo json_encode(['success' => true, 'message' => 'Ürün favorilerden çıkarıldı']);
            break;

        case 'get':
            $favorites = db_query_all(
                "SELECT f.id as favorite_id, p.id as product_id, p.name, p.price, p.image 
                 FROM favorites f 
                 JOIN products p ON f.product_id = p.id 
                 WHERE f.user_id = :user_id",
                ['user_id' => $userId]
            );
            
            // Normalize Oracle column names to lowercase for the frontend
            $normalizedFavorites = [];
            foreach ($favorites as $item) {
                $normalizedItem = [];
                foreach ($item as $key => $value) {
                    $normalizedItem[strtolower($key)] = $value;
                }
                $normalizedFavorites[] = $normalizedItem;
            }
            
            echo json_encode([
                'success' => true,
                'favorites' => $normalizedFavorites,
                'count' => count($normalizedFavorites)
            ]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Geçersiz işlem']);
    }
} catch (Exception $e) {
    error_log("Favorites error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'İşlem sırasında hata oluştu: ' . $e->getMessage()]);
}
?>



<?php
/**
 * API endpoint: cart operations (add/update/remove/get/clear) for the logged-in user.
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
            // Add a product to the cart
            $productId = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);
            $size = sanitize($_POST['size'] ?? '');
            
            if ($productId <= 0 || $quantity <= 0) {
                echo json_encode(['success' => false, 'message' => 'Geçersiz ürün veya miktar']);
                exit;
            }
            
            // Ensure product exists
            $product = db_query_one("SELECT id, stock FROM products WHERE id = :id", ['id' => $productId]);
            if (!$product) {
                echo json_encode(['success' => false, 'message' => 'Ürün bulunamadı']);
                exit;
            }
            
            // Stock check
            $stock = (int)($product['STOCK'] ?? $product['stock'] ?? 0);
            if ($stock <= 0) {
                echo json_encode(['success' => false, 'message' => 'Bu ürün stokta bulunmamaktadır.']);
                exit;
            }
            
            // Check if the item already exists in cart (without size_value due to UK_CART_USER_PRODUCT constraint)
            $cartItem = db_query_one(
                "SELECT id, quantity, size_value FROM cart WHERE user_id = :user_id AND product_id = :product_id",
                ['user_id' => $userId, 'product_id' => $productId]
            );
            
            if ($cartItem) {
                // Update quantity (and keep size in sync)
                $newQuantity = $cartItem['QUANTITY'] + $quantity;
                db_execute("UPDATE cart SET quantity = :qty, size_value = :size_val WHERE id = :cart_id", 
                    ['qty' => $newQuantity, 'size_val' => $size ?: null, 'cart_id' => $cartItem['ID']]);
            } else {
                db_execute(
                    "INSERT INTO cart (user_id, product_id, size_value, quantity) VALUES (:user_id, :product_id, :size_val, :qty)",
                    ['user_id' => $userId, 'product_id' => $productId, 'size_val' => $size ?: null, 'qty' => $quantity]
                );
            }
            
            echo json_encode(['success' => true, 'message' => 'Ürün sepete eklendi']);
            break;
            
        case 'update':
            // Update cart line quantity (or delete if quantity <= 0)
            $cartId = (int)($_POST['cart_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);
            
            if ($quantity <= 0) {
                db_execute("DELETE FROM cart WHERE id = :cart_id AND user_id = :user_id", ['cart_id' => $cartId, 'user_id' => $userId]);
            } else {
                db_execute(
                    "UPDATE cart SET quantity = :qty WHERE id = :cart_id AND user_id = :user_id",
                    ['qty' => $quantity, 'cart_id' => $cartId, 'user_id' => $userId]
                );
            }
            
            echo json_encode(['success' => true, 'message' => 'Sepet güncellendi']);
            break;
            
        case 'remove':
            // Remove a cart line
            $cartId = (int)($_POST['cart_id'] ?? 0);
            
            db_execute("DELETE FROM cart WHERE id = :cart_id AND user_id = :user_id", ['cart_id' => $cartId, 'user_id' => $userId]);
            
            echo json_encode(['success' => true, 'message' => 'Ürün sepetten çıkarıldı']);
            break;
            
        case 'get':
            // Fetch cart contents
            $cartItems = db_query_all(
                "SELECT c.id as cart_id, c.quantity, c.size_value, p.id as product_id, p.name, p.price, p.image 
                 FROM cart c 
                 JOIN products p ON c.product_id = p.id 
                 WHERE c.user_id = :user_id",
                ['user_id' => $userId]
            );
            
            // Normalize Oracle column names to lowercase for the frontend
            $normalizedItems = [];
            $total = 0;
            foreach ($cartItems as $item) {
                $normalizedItem = [];
                foreach ($item as $key => $value) {
                    $normalizedItem[strtolower($key)] = $value;
                }
                $normalizedItems[] = $normalizedItem;
                $total += ($normalizedItem['price'] ?? 0) * ($normalizedItem['quantity'] ?? 0);
            }
            
            echo json_encode([
                'success' => true,
                'items' => $normalizedItems,
                'total' => $total
            ]);
            break;
            
        case 'clear':
            // Clear the cart
            db_execute("DELETE FROM cart WHERE user_id = :user_id", ['user_id' => $userId]);
            
            echo json_encode(['success' => true, 'message' => 'Sepet temizlendi']);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Geçersiz işlem']);
    }
    
} catch (Exception $e) {
    error_log("Cart process error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'İşlem sırasında hata oluştu: ' . $e->getMessage()]);
}
?>



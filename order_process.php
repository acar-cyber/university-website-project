<?php
/**
 * API endpoint: order operations (create/get/details) for the logged-in user.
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
        case 'create':
            // Create an order from current cart items
            
            // Load cart items
            $cartItems = db_query_all(
                "SELECT c.product_id, c.quantity, p.price 
                 FROM cart c 
                 JOIN products p ON c.product_id = p.id 
                 WHERE c.user_id = :uid",
                ['uid' => $userId]
            );
            
            if (empty($cartItems)) {
                echo json_encode(['success' => false, 'message' => 'Sepetiniz boş']);
                exit;
            }
            
            // Calculate totals
            $totalAmount = 0;
            foreach ($cartItems as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }
            
            // Shipping rule
            $shipping = $totalAmount > 500 ? 0 : 29.99;
            $totalAmount += $shipping;
            
            // Run as a transaction
            $txMode = OCI_NO_AUTO_COMMIT;

            db_execute(
                "INSERT INTO orders (user_id, total_amount, status) VALUES (:uid, :total, 'Onaylandı')",
                ['uid' => $userId, 'total' => $totalAmount],
                $txMode
            );
            $orderId = db_last_id('orders_seq');

            foreach ($cartItems as $item) {
                db_execute(
                    "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (:oid, :pid, :q, :price)",
                    [
                        'oid' => $orderId,
                        'pid' => $item['product_id'],
                        'q' => $item['quantity'],
                        'price' => $item['price']
                    ],
                    $txMode
                );
                
                db_execute(
                        "UPDATE products SET stock = stock - :q WHERE id = :pid",
                        ['q' => $item['quantity'], 'pid' => $item['product_id']],
                    $txMode
                );
            }

            db_execute(
                "DELETE FROM cart WHERE user_id = :uid",
                ['uid' => $userId],
                $txMode
            );

            oci_commit($conn);
            
            echo json_encode([
                'success' => true,
                'message' => 'Siparişiniz başarıyla oluşturuldu',
                'order_id' => $orderId,
                'total' => $totalAmount
            ]);
            break;
            
        case 'get':
            // List current user's orders
            $orders = db_query_all(
                "SELECT o.id, o.total_amount, o.status, o.created_at,
                        COUNT(oi.id) as item_count
                 FROM orders o
                 LEFT JOIN order_items oi ON o.id = oi.order_id
                 WHERE o.user_id = :uid
                 GROUP BY o.id, o.total_amount, o.status, o.created_at
                 ORDER BY o.created_at DESC",
                ['uid' => $userId]
            );
            
            echo json_encode([
                'success' => true,
                'orders' => $orders
            ]);
            break;
            
        case 'details':
            // Get a single order with its items
            $orderId = (int)($_GET['order_id'] ?? 0);
            
            $order = db_query_one(
                "SELECT o.*, u.name as user_name, u.email
                 FROM orders o
                 JOIN users u ON o.user_id = u.id
                 WHERE o.id = :oid AND o.user_id = :uid",
                ['oid' => $orderId, 'uid' => $userId]
            );
            
            if (!$order) {
                echo json_encode(['success' => false, 'message' => 'Sipariş bulunamadı']);
                exit;
            }
            
            // Load order items
            $items = db_query_all(
                "SELECT oi.*, p.name, p.image
                 FROM order_items oi
                 JOIN products p ON oi.product_id = p.id
                 WHERE oi.order_id = :oid",
                ['oid' => $orderId]
            );
            
            echo json_encode([
                'success' => true,
                'order' => $order,
                'items' => $items
            ]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Geçersiz işlem']);
    }
    
} catch (Exception $e) {
    @oci_rollback($conn);
    echo json_encode(['success' => false, 'message' => 'İşlem sırasında hata oluştu: ' . $e->getMessage()]);
}
?>



<?php
/**
 * API endpoint: handles user login and returns JSON.
 */
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek metodu']);
    exit;
}

// Read and sanitize form fields
$email = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Basic validation
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Geçerli bir e-posta adresi giriniz']);
    exit;
}

if (empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Şifrenizi giriniz']);
    exit;
}

// Look up the user and verify the password
try {
    $user = db_query_one(
        "SELECT id, name, email, password FROM users WHERE email = :email",
        ['email' => $email]
    );

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'E-posta veya şifre hatalı']);
        exit;
    }

    if (!password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'E-posta veya şifre hatalı']);
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];

    echo json_encode([
        'success' => true,
        'message' => 'Giriş başarılı!',
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>



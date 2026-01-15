<?php
/**
 * API endpoint: creates a user account and starts a session (returns JSON).
 */
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek metodu']);
    exit;
}

// Read and sanitize form fields
$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$phone = sanitize($_POST['phone'] ?? '');

// Validation
$errors = [];

// Name
if (empty($name) || strlen($name) < 3) {
    $errors[] = 'Ad ve soyadınızı giriniz (en az 3 karakter)';
}

// Email
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Geçerli bir e-posta adresi giriniz';
}

// Password rules
if (empty($password) || strlen($password) < 6) {
    $errors[] = 'Şifre en az 6 karakter olmalıdır';
} elseif (!preg_match('/[A-Z]/', $password)) {
    $errors[] = 'Şifre en az bir büyük harf içermelidir';
} elseif (!preg_match('/[a-z]/', $password)) {
    $errors[] = 'Şifre en az bir küçük harf içermelidir';
} elseif (!preg_match('/[0-9]/', $password)) {
    $errors[] = 'Şifre en az bir rakam içermelidir';
}

// Phone (optional)
if (!empty($phone) && !preg_match('/^5[0-9]{9}$/', preg_replace('/\s/', '', $phone))) {
    $errors[] = 'Geçerli bir telefon numarası giriniz (5xx xxx xx xx)';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

// Check if user already exists
try {
    $existing = db_query_one("SELECT id FROM users WHERE email = :email", ['email' => $email]);
    if ($existing) {
        echo json_encode(['success' => false, 'message' => 'Bu e-posta adresi zaten kayıtlı']);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $seqRow = db_query_one("SELECT users_seq.NEXTVAL AS id FROM DUAL");
    $userId = $seqRow['id'] ?? null;
    if (!$userId) {
        throw new Exception('Kullanıcı ID üretilemedi (users_seq)');
    }

    db_execute(
        "INSERT INTO users (id, name, email, password, phone) VALUES (:id, :name, :email, :password, :phone)",
        [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'phone' => $phone
        ]
    );

    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;

    echo json_encode([
        'success' => true,
        'message' => 'Kayıt başarılı!',
        'user' => [
            'id' => $userId,
            'name' => $name,
            'email' => $email
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>



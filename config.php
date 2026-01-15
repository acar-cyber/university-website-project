<?php
/**
 * App bootstrap: configuration + Oracle DB helpers + session helpers.
 *
 * Priority order for DB settings:
 * 1) config.local.php
 * 2) environment variables (DB_*)
 * 3) defaults
 */

$__localConfig = [];
$__localConfigPath = __DIR__ . '/config.local.php';
if (is_file($__localConfigPath)) {
    $__loaded = require $__localConfigPath;
    if (is_array($__loaded)) {
        $__localConfig = $__loaded;
    }
}

function config_value($key, $default = null) {
    global $__localConfig;

    if (is_array($__localConfig) && array_key_exists($key, $__localConfig)) {
        $value = $__localConfig[$key];
        if ($value !== null && $value !== '') {
            return $value;
        }
    }

    $envValue = getenv($key);
    if ($envValue !== false && $envValue !== '') {
        return $envValue;
    }

    return $default;
}

define('DB_HOST', config_value('DB_HOST', 'localhost'));
define('DB_PORT', config_value('DB_PORT', '1522'));
define('DB_SERVICE', config_value('DB_SERVICE', 'XEPDB1'));
define('DB_USER', config_value('DB_USER', ''));
define('DB_PASS', config_value('DB_PASS', ''));

// Start session once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Oracle connection (singleton)
function getDbConnection() {
    static $conn = null;

    if ($conn) {
        return $conn;
    }

    if (DB_USER === '' || DB_PASS === '') {
        throw new Exception(
            'DB_USER/DB_PASS yapılandırılmadı. ' .
            'config.local.php oluşturun veya ortam değişkenlerini (DB_USER, DB_PASS) ayarlayın.'
        );
    }

    $conn = oci_connect(DB_USER, DB_PASS, DB_HOST . ':' . DB_PORT . '/' . DB_SERVICE, 'AL32UTF8');
    if (!$conn) {
        $e = oci_error();
        throw new Exception("Oracle bağlantı hatası: " . ($e['message'] ?? 'Bilinmeyen hata'));
    }

    register_shutdown_function(function() use (&$conn) {
        if ($conn) {
            @oci_close($conn);
            $conn = null;
        }
    });

    return $conn;
}

// Fetch a single row
function db_query_one($sql, $params = []) {
    $conn = getDbConnection();
    $stid = oci_parse($conn, $sql);

    $bindVars = [];
    foreach ($params as $key => $value) {
        $bindVars[$key] = $value;
        oci_bind_by_name($stid, ':' . $key, $bindVars[$key]);
    }

    $ok = @oci_execute($stid);
    if (!$ok) {
        $e = oci_error($stid);
        oci_free_statement($stid);
        throw new Exception('Oracle sorgu hatası: ' . ($e['message'] ?? 'Bilinmeyen hata'));
    }
    $row = oci_fetch_assoc($stid);
    if ($row) {
        $row = array_change_key_case($row, CASE_LOWER);
    }
    
    oci_free_statement($stid);
    
    return $row;
}

// Fetch many rows
function db_query_all($sql, $params = []) {
    $conn = getDbConnection();
    $stid = oci_parse($conn, $sql);

    $bindVars = [];
    foreach ($params as $key => $value) {
        $bindVars[$key] = $value;
        oci_bind_by_name($stid, ':' . $key, $bindVars[$key]);
    }

    $ok = @oci_execute($stid);
    if (!$ok) {
        $e = oci_error($stid);
        oci_free_statement($stid);
        throw new Exception('Oracle sorgu hatası: ' . ($e['message'] ?? 'Bilinmeyen hata'));
    }

    $rows = [];
    while ($row = oci_fetch_assoc($stid)) {
        $rows[] = array_change_key_case($row, CASE_LOWER);
    }

    oci_free_statement($stid);

    return $rows;
}

// Execute (INSERT/UPDATE/DELETE)
function db_execute($sql, $params = []) {
    $conn = getDbConnection();
    $stid = oci_parse($conn, $sql);

    $bindVars = [];
    foreach ($params as $key => $value) {
        $bindVars[$key] = $value;
        oci_bind_by_name($stid, ':' . $key, $bindVars[$key]);
    }

    $result = @oci_execute($stid, OCI_COMMIT_ON_SUCCESS);
    if (!$result) {
        $e = oci_error($stid);
        oci_free_statement($stid);
        throw new Exception('Oracle execute hatası: ' . ($e['message'] ?? 'Bilinmeyen hata'));
    }
    
    oci_free_statement($stid);
    
    return $result;
}

// Read last inserted sequence id
function db_last_id($sequence) {
    $conn = getDbConnection();
    $stid = oci_parse($conn, "SELECT $sequence.CURRVAL FROM DUAL");
    $ok = @oci_execute($stid);
    if (!$ok) {
        $e = oci_error($stid);
        oci_free_statement($stid);
        throw new Exception('Oracle sequence hatası: ' . ($e['message'] ?? 'Bilinmeyen hata'));
    }
    $row = oci_fetch_assoc($stid);
    if ($row) {
        $row = array_change_key_case($row, CASE_LOWER);
    }
    
    oci_free_statement($stid);
    
    return $row ? ($row['currval'] ?? null) : null;
}

// Small helpers
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email']
    ];
}


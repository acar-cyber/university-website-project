<?php
/**
 * API endpoint: returns current session auth status as JSON.
 */
require_once 'config.php';

header('Content-Type: application/json');

// Return the current session status
$response = [
    'loggedIn' => false,
    'user' => null
];

if (isLoggedIn()) {
    $response['loggedIn'] = true;
    $response['user'] = getCurrentUser();
}

echo json_encode($response);
?>



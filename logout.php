<?php
require 'config.php';

// Note: Since JWT is stateless, "logout" is handled on the client side
// by simply deleting the token. This endpoint confirms the logout action.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? '';

if (empty($authHeader)) {
    http_response_code(401);
    echo json_encode(['error' => 'No token found']);
    exit;
}

// In a real app, you'd add the token to a blacklist in the database here.
// For this activity, we confirm logout and the client discards the token.
echo json_encode(['message' => 'Logged out successfully. Please discard your token.']);
?>
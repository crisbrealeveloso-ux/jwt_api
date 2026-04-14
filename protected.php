<?php
require 'config.php';
require 'vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get the token from the Authorization header
$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? '';

// Token format: "Bearer <token>"
if (empty($authHeader) || !str_starts_with($authHeader, 'Bearer ')) {
    http_response_code(401);
    echo json_encode(['error' => 'No token provided. Access denied.']);
    exit;
}

$token = str_replace('Bearer ', '', $authHeader);

// Verify the token
try {
    $decoded = JWT::decode($token, new Key(JWT_SECRET, 'HS256'));
    echo json_encode([
        'message'  => 'Welcome to the protected route!',
        'user_id'  => $decoded->user_id,
        'username' => $decoded->username
    ]);
} catch (Exception $e) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid or expired token: ' . $e->getMessage()]);
}
?>
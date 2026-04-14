<?php
require 'config.php';
require 'vendor/autoload.php';

use Firebase\JWT\JWT;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(['error' => 'Username and password are required']);
    exit;
}

// Check if user exists in database
$db = getDB();
$stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Verify password
if ($user && password_verify($password, $user['password'])) {
    // Create the JWT token
    $payload = [
        'user_id'  => $user['id'],
        'username' => $user['username'],
        'exp'      => time() + 3600  // Token expires in 1 hour
    ];

    $token = JWT::encode($payload, JWT_SECRET, 'HS256');

    echo json_encode([
        'message' => 'Login successful!',
        'token'   => $token
    ]);
} else {
    echo json_encode(['error' => 'Invalid username or password']);
}

$stmt->close();
$db->close();
?>
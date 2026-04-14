<?php
require 'config.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get the JSON input from Postman
$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

// Basic validation
if (empty($username) || empty($password)) {
    echo json_encode(['error' => 'Username and password are required']);
    exit;
}

// Hash the password for security
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Save user to database
$db = getDB();
$stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode(['message' => 'User registered successfully!']);
} else {
    echo json_encode(['error' => 'Username already exists']);
}

$stmt->close();
$db->close();
?>
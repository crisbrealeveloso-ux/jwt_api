<?php
// Database connection
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'jwt_db');

// JWT Secret Key (keep this private!)
define('JWT_SECRET', 'your_super_secret_key_123');

// Connect to database
function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die(json_encode(['error' => 'Database connection failed']));
    }
    return $conn;
}

// Set response header to JSON
header('Content-Type: application/json');
?>
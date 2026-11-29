<?php

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'edufacility');
define('BASE_URL', '/edufacility/public');

// Create Database Connection
$conn = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME
);

// Check Connection
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Set Character Set
$conn->set_charset('utf8mb4');
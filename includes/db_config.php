<?php
/**
 * Database Configuration
 * Automatically detects environment (Local/Production)
 */

// Detect if running on localhost or production
$is_local = isset($_SERVER['HTTP_HOST']) 
    ? in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', 'localhost:80', '127.0.0.1:80'])
    : true; // Default to local when running from CLI

if ($is_local) {
    // LOCAL XAMPP Database Configuration
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'wedding_db');
    define('DB_PORT', 3306);
} else {
    // INFINITYFREE Production Database Configuration
    define('DB_HOST', 'sql207.infinityfree.com');
    define('DB_USER', 'if0_40020960');
    define('DB_PASS', 'Oh9xfNd7XX');
    define('DB_NAME', 'if0_40020960_wedding');
    define('DB_PORT', 3306);
}

// Database Connection Function
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        
        // Check connection
        if ($conn->connect_error) {
            error_log("Database connection failed: " . $conn->connect_error);
            die("Connection failed. Please try again later.");
        }
        
        // Set charset to utf8mb4 for emoji support
        $conn->set_charset("utf8mb4");
        
        // Set MySQL session timezone to Philippines (UTC+8)
        $conn->query("SET time_zone = '+08:00'");
        
        return $conn;
        
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        die("Database connection error. Please try again later.");
    }
}

// Create connection
$conn = getDBConnection();

// Optional: Set timezone
date_default_timezone_set('Asia/Manila');

?>

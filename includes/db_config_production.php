<?php
/**
 * InfinityFree Production Database Configuration
 * Use this file when deploying to InfinityFree hosting
 */

// INFINITYFREE Database Credentials
define('DB_HOST', 'sql207.infinityfree.com');
define('DB_USER', 'if0_40020960');
define('DB_PASS', 'Oh9xfNd7XX');
define('DB_NAME', 'if0_40020960_wedding');
define('DB_PORT', 3306);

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
        
        return $conn;
        
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        die("Database connection error. Please try again later.");
    }
}

// Create connection
$conn = getDBConnection();

// Set timezone
date_default_timezone_set('Asia/Manila');

?>

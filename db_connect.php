<?php
/**
 * Database Connection File
 * Establishes PDO connection to MySQL database
 * Uses prepared statements to prevent SQL injection
 */

require_once 'config.php';

try {
    // Data Source Name (DSN)
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    // PDO options for security and error handling
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Fetch associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                   // Use real prepared statements
        PDO::ATTR_PERSISTENT         => false                     // Don't use persistent connections
    ];
    
    // Create PDO instance
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    // Log error (in production, log to file instead of displaying)
    error_log("Database Connection Error: " . $e->getMessage());
    
    // User-friendly error message
    die("Database connection failed. Please contact the system administrator.");
}
?>
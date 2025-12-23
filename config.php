<?php
/**
 * Database Configuration File
 * Contains database connection parameters
 * 
 * SECURITY NOTE: In production, store these in environment variables
 * or outside the web root directory
 */

// Database configuration constants
define('DB_HOST', 'localhost');           // Database host
define('DB_NAME', 'university_applications'); // Database name
define('DB_USER', 'root');                // Database username
define('DB_PASS', '');                    // Database password
define('DB_CHARSET', 'utf8mb4');          // Character set

// Application settings
define('APP_NAME', 'University Application System');
define('APP_VERSION', '1.0.0');

// Error reporting (set to 0 in production)
define('DISPLAY_ERRORS', 1);

// Set error reporting
if (DISPLAY_ERRORS) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
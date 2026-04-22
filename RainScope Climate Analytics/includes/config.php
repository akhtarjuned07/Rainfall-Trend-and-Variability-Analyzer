<?php
// Application Configuration
define('APP_NAME', 'RainScope Climate Analytics');
define('APP_TAGLINE', 'Analyze rainfall trends and climate variability with precision.');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/RainScope%20Climate%20Analytics');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'rainscope_analytics');

// File Upload Configuration
define('UPLOAD_DIR', dirname(__FILE__) . '/../uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_FILE_TYPES', ['text/csv', 'text/plain']);

// Timezone
date_default_timezone_set('UTC');

// Environment
define('ENVIRONMENT', 'production'); // development or production

// Error Handling
if (ENVIRONMENT === 'development') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}

// Session Configuration
session_start();
ini_set('session.gc_maxlifetime', 3600); // 1 hour

// CORS Configuration (for future API integration)
header('Access-Control-Allow-Origin: ' . APP_URL);
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Security Headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');

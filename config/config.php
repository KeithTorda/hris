<?php

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'govhr_pro');

// Application Constants
define('APP_NAME', 'HR Pro');
define('APP_ROOT', dirname(dirname(__FILE__)));
define('URL_ROOT', 'http://localhost/core');
define('SOCKET_PORT', 8080);
define('SOCKET_SECRET', 'hr-pro-secret-notif-2026'); // Secret for PHP-to-Socket communication

// Optional email notifications
define('EMAIL_NOTIFICATIONS_ENABLED', false);
define('EMAIL_FROM_ADDRESS', 'no-reply@hrpro.local');
define('EMAIL_FROM_NAME', 'HR Pro');

// Timezone
date_default_timezone_set('Asia/Manila');

// Session Settings
ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);

session_set_cookie_params([
    'lifetime' => 86400,
    'path' => '/',
    'domain' => 'localhost',
    'secure' => false, // Set to true in production with HTTPS
    'httponly' => true
]);

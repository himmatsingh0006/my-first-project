<?php
// Database Configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_NAME', getenv('DB_NAME') ?: 'bagh_villash');

// Site Configuration
define('SITE_NAME', 'The Bagh Villash');
define('SITE_URL', 'http://localhost/the-bagh-villash');
define('ADMIN_EMAIL', 'admin@baghvillash.com');

// Session Configuration
define('SESSION_NAME', 'bagh_session');
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');


?>
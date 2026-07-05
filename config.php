<?php
// ── Admin Panel Configuration ─────────────────────────────────
// This is the admin panel's own configuration

// Environment: 'local' or 'production'
define('ADMIN_ENV', 'local');

// Database Configuration (shared with website)
if (ADMIN_ENV === 'local') {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'karma_ngo');
    define('DB_USER', 'root');
    define('DB_PASS', '');
} else {
    // Production credentials - update these on Hostinger
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'u123456789_ngo');
    define('DB_USER', 'u123456789_admin');
    define('DB_PASS', 'CHANGE_ME');
}

// Absolute filesystem path to the uploads folder (must be writable, chmod 755)
define('UPLOAD_DIR', __DIR__ . '/uploads/');
// Public URL path used in <img src="..."> tags on the site
define('UPLOAD_URL', '/uploads/');

// Max upload size in bytes (5 MB)
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);

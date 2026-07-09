<?php
// ── Admin Panel Configuration ─────────────────────────────────
// This is the admin panel's own configuration

// Environment: 'local' or 'production'
define('ADMIN_ENV', getenv('ADMIN_ENV') ?: 'local');

// Database Configuration (shared with website)
if (ADMIN_ENV === 'local') {
    define('DB_HOST', 'sql110.infinityfree.com');
    define('DB_NAME', 'if0_42364848_karma');
    define('DB_USER', 'ifo_42364848');
    define('DB_PASS', 'ChangeMeNow2025');
} else {
    // Production credentials - Render.com environment variables
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
    define('DB_NAME', getenv('DB_NAME') ?: 'karma_ngo');
    define('DB_USER', getenv('DB_USER') ?: 'root');
    define('DB_PASS', getenv('DB_PASS') ?: '');
}

// Absolute filesystem path to the uploads folder (must be writable, chmod 755)
define('UPLOAD_DIR', __DIR__ . '/uploads/');
// Public URL path used in <img src="..."> tags on the site
define('UPLOAD_URL', '/uploads/');

// Max upload size in bytes (5 MB)
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);

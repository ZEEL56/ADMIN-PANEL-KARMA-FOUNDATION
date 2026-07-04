<?php
// ── Database configuration ─────────────────────────────────
// Fill these in with your Hostinger MySQL credentials
// (Hostinger control panel → Databases → MySQL Databases)

define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_ngo');       // your database name
define('DB_USER', 'u123456789_admin');     // your database user
define('DB_PASS', 'CHANGE_ME');            // your database password

// Absolute filesystem path to the uploads folder (must be writable, chmod 755)
define('UPLOAD_DIR', __DIR__ . '/uploads/');
// Public URL path used in <img src="..."> tags on the site
define('UPLOAD_URL', '/uploads/');

// Max upload size in bytes (5 MB)
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);

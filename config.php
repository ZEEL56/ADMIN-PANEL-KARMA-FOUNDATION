<?php
function env(string $key, ?string $default = null): ?string {
    $value = getenv($key);
    if ($value === false) {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? null;
    }
    return ($value === null || $value === '') ? $default : $value;
}

define('ADMIN_ENV', env('ADMIN_ENV', env('RAILWAY_ENVIRONMENT') ? 'production' : 'local'));

// mysql (Railway MySQL) or pgsql (Railway/Render PostgreSQL)
$driver = env('DB_DRIVER');
if (!$driver) {
    if (env('MYSQLHOST')) {
        $driver = 'mysql';
    } elseif (env('PGHOST') || env('DATABASE_URL')) {
        $driver = 'pgsql';
    } else {
        $driver = 'mysql';
    }
}
define('DB_DRIVER', $driver);

if (ADMIN_ENV === 'local' && !env('MYSQLHOST') && !env('PGHOST') && !env('DB_HOST')) {
    define('DB_HOST', 'sql110.infinityfree.com');
    define('DB_PORT', DB_DRIVER === 'pgsql' ? '5432' : '3306');
    define('DB_NAME', 'if0_42364848_karma');
    define('DB_USER', 'ifo_42364848');
    define('DB_PASS', 'ChangeMeNow2025');
} elseif (DB_DRIVER === 'pgsql') {
    define('DB_HOST', env('PGHOST', env('DB_HOST', 'localhost')));
    define('DB_PORT', env('PGPORT', env('DB_PORT', '5432')));
    define('DB_NAME', env('PGDATABASE', env('DB_NAME', 'railway')));
    define('DB_USER', env('PGUSER', env('DB_USER', 'postgres')));
    define('DB_PASS', env('PGPASSWORD', env('DB_PASS', '')));
} else {
    define('DB_HOST', env('MYSQLHOST', env('DB_HOST', 'localhost')));
    define('DB_PORT', env('MYSQLPORT', env('DB_PORT', '3306')));
    define('DB_NAME', env('MYSQLDATABASE', env('DB_NAME', 'railway')));
    define('DB_USER', env('MYSQLUSER', env('DB_USER', 'root')));
    define('DB_PASS', env('MYSQLPASSWORD', env('DB_PASSWORD', env('DB_PASS', ''))));
}

define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', '/uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);

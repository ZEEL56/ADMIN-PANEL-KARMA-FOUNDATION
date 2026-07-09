<?php
require_once __DIR__ . '/../config.php';

function get_db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $ext = DB_DRIVER === 'pgsql' ? 'pdo_pgsql' : 'pdo_mysql';
        if (!extension_loaded($ext)) {
            die(
                'Database connection failed: PDO driver (' . htmlspecialchars($ext) . ') is not installed. '
                . 'Commit composer.json with ext-' . $ext . ' or set NIXPACKS_PHP_EXTENSIONS and redeploy.'
            );
        }

        if (DB_DRIVER === 'pgsql') {
            $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', DB_HOST, DB_PORT, DB_NAME);
        } else {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                DB_HOST,
                DB_PORT,
                DB_NAME
            );
        }

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('Database connection failed. (' . htmlspecialchars($e->getMessage()) . ')');
        }
    }
    return $pdo;
}

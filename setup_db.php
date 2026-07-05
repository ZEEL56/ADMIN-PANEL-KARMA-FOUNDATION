<?php
// ── DATABASE SETUP SCRIPT ─────────────────────────────────
// Run this once to create all database tables

require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE " . DB_NAME);
    
    // Read and execute schema
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    $pdo->exec($schema);
    
    echo "✅ Database setup complete! Tables created successfully.<br>";
    echo "<a href='setup_admin.php'>Create admin account →</a>";
    
} catch (PDOException $e) {
    die("❌ Database setup failed: " . htmlspecialchars($e->getMessage()));
}

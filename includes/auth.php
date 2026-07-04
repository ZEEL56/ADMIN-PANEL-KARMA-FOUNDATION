<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_admin() {
    return $_SESSION['admin'] ?? null;
}

function require_login() {
    if (!current_admin()) {
        header('Location: login.php');
        exit;
    }
}

function attempt_login(string $email, string $password): bool {
    $pdo  = get_db();
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        // Regenerate session ID on login to prevent session fixation
        session_regenerate_id(true);
        $_SESSION['admin'] = ['id' => $admin['id'], 'email' => $admin['email']];
        return true;
    }
    return false;
}

function logout() {
    $_SESSION = [];
    session_destroy();
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    $token = $_POST['csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        die('Invalid or expired form submission (CSRF check failed). Go back and try again.');
    }
}

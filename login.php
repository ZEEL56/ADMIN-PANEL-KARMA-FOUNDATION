<?php
require_once __DIR__ . '/includes/auth.php';

if (current_admin()) {
    header('Location: index.php');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (attempt_login($email, $password)) {
        header('Location: index.php');
        exit;
    }
    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Karma Admin — Sign In</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen">
<div class="bg-white p-8 rounded-xl shadow max-w-sm w-full">
  <h1 class="text-lg font-bold mb-1">Karma <span class="text-red-600">Admin</span></h1>
  <p class="text-sm text-slate-500 mb-4">Sign in to manage the website.</p>
  <?php if ($error): ?><p class="text-red-600 text-sm mb-3"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="POST" class="space-y-3">
    <input type="email" name="email" placeholder="Email" required
           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    <input type="password" name="password" placeholder="Password" required
           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    <button class="w-full bg-blue-600 text-white rounded-lg py-2 text-sm font-semibold">Sign In</button>
  </form>
</div>
</body></html>

<?php
// ── ONE-TIME SETUP SCRIPT ──────────────────────────────────
// Visit this file once in your browser to create your admin login,
// then DELETE this file from the server immediately after.

require_once __DIR__ . '/includes/db.php';

$done = false;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        $pdo = get_db();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO admins (email, password_hash) VALUES (?, ?)
                                ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)');
        $stmt->execute([$email, $hash]);
        $done = true;
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Admin Setup</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen">
<div class="bg-white p-8 rounded-xl shadow max-w-sm w-full">

<?php if ($done): ?>
  <h1 class="text-lg font-bold text-green-700 mb-2">✅ Admin account created</h1>
  <p class="text-sm text-slate-600 mb-4">You can now log in at <a href="login.php" class="text-blue-600 underline">login.php</a>.</p>
  <p class="text-sm font-semibold text-red-600">⚠️ Delete setup_admin.php from the server now — leaving it live lets anyone create an admin account.</p>
<?php else: ?>
  <h1 class="text-lg font-bold mb-4">Create your admin account</h1>
  <?php if ($error): ?><p class="text-red-600 text-sm mb-3"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="POST" class="space-y-3">
    <input type="email" name="email" placeholder="you@example.com" required
           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    <input type="password" name="password" placeholder="Password (min 8 chars)" required
           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    <button class="w-full bg-blue-600 text-white rounded-lg py-2 text-sm font-semibold">Create Admin</button>
  </form>
<?php endif; ?>

</div>
</body></html>

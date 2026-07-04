<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $phone     = trim($_POST['phone'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $address   = trim($_POST['address'] ?? '');
    $facebook  = trim($_POST['facebook'] ?? '');
    $instagram = trim($_POST['instagram'] ?? '');
    $twitter   = trim($_POST['twitter'] ?? '');

    $pdo->prepare('UPDATE contact_info SET phone=?, email=?, address=?, facebook=?, instagram=?, twitter=? WHERE id=1')
        ->execute([$phone, $email, $address, $facebook, $instagram, $twitter]);
    flash('Contact info updated.');
    header('Location: contact.php');
    exit;
}

$info = $pdo->query('SELECT * FROM contact_info WHERE id=1')->fetch();
require_once __DIR__ . '/includes/layout_top.php';
?>

<h1 class="text-2xl font-bold mb-1">Contact Info</h1>
<p class="text-slate-500 mb-6">Shown in the site footer and contact page.</p>

<div class="bg-white rounded-xl border border-slate-200 p-6 max-w-lg">
<form method="POST" class="space-y-3">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <label class="block text-sm font-semibold text-slate-600">Phone</label>
  <input name="phone" value="<?= e($info['phone'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">

  <label class="block text-sm font-semibold text-slate-600">Email</label>
  <input name="email" value="<?= e($info['email'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">

  <label class="block text-sm font-semibold text-slate-600">Address</label>
  <textarea name="address" rows="2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"><?= e($info['address'] ?? '') ?></textarea>

  <label class="block text-sm font-semibold text-slate-600">Facebook URL</label>
  <input name="facebook" value="<?= e($info['facebook'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">

  <label class="block text-sm font-semibold text-slate-600">Instagram URL</label>
  <input name="instagram" value="<?= e($info['instagram'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">

  <label class="block text-sm font-semibold text-slate-600">Twitter / X URL</label>
  <input name="twitter" value="<?= e($info['twitter'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">

  <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold mt-2">Save Changes</button>
</form>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

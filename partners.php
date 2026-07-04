<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id      = $_POST['id'] ?? '';
        $name    = trim($_POST['name'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $type    = in_array($_POST['type'] ?? '', ['Corporate','NGO','Government']) ? $_POST['type'] : 'Corporate';

        if ($name === '') {
            flash('Name is required.', 'error');
        } else {
            $logo = handle_upload('logo');
            if ($logo === false) {
                // error already flashed
            } elseif ($id) {
                if ($logo) {
                    $old = $pdo->prepare('SELECT logo FROM partners WHERE id=?'); $old->execute([$id]);
                    delete_upload($old->fetchColumn());
                    $pdo->prepare('UPDATE partners SET name=?,website=?,type=?,logo=? WHERE id=?')
                        ->execute([$name,$website,$type,$logo,$id]);
                } else {
                    $pdo->prepare('UPDATE partners SET name=?,website=?,type=? WHERE id=?')
                        ->execute([$name,$website,$type,$id]);
                }
                flash('Partner updated.');
            } else {
                $pdo->prepare('INSERT INTO partners (name,website,type,logo) VALUES (?,?,?,?)')
                    ->execute([$name,$website,$type,$logo]);
                flash('Partner added.');
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        $stmt = $pdo->prepare('SELECT logo FROM partners WHERE id=?'); $stmt->execute([$id]);
        delete_upload($stmt->fetchColumn());
        $pdo->prepare('DELETE FROM partners WHERE id=?')->execute([$id]);
        flash('Partner deleted.');
    }
    header('Location: partners.php');
    exit;
}

$rows = $pdo->query('SELECT * FROM partners ORDER BY id DESC')->fetchAll();
$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM partners WHERE id=?'); $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
require_once __DIR__ . '/includes/layout_top.php';
?>

<div class="flex justify-between items-center mb-1">
  <h1 class="text-2xl font-bold">Partners &amp; Sponsors</h1>
  <button onclick="document.getElementById('form-modal').classList.remove('hidden')"
          class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Add Partner</button>
</div>
<p class="text-slate-500 mb-6">Organizations and sponsors listed on the site.</p>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
<table class="w-full text-sm">
  <thead class="bg-slate-50 text-left text-slate-500 uppercase text-xs">
    <tr><th class="p-3">Logo</th><th class="p-3">Name</th><th class="p-3">Website</th><th class="p-3">Type</th><th class="p-3">Actions</th></tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr class="border-t border-slate-100">
      <td class="p-3"><?php if ($r['logo']): ?><img src="<?= UPLOAD_URL . e($r['logo']) ?>" class="w-16 h-10 object-contain"><?php else: ?>—<?php endif; ?></td>
      <td class="p-3 font-semibold"><?= e($r['name']) ?></td>
      <td class="p-3"><?php if ($r['website']): ?><a href="<?= e($r['website']) ?>" target="_blank" class="text-blue-600">Visit</a><?php else: ?>—<?php endif; ?></td>
      <td class="p-3"><span class="px-2 py-1 rounded-full text-xs bg-amber-50 text-amber-700"><?= e($r['type']) ?></span></td>
      <td class="p-3 space-x-2 whitespace-nowrap">
        <a href="?edit=<?= $r['id'] ?>" class="text-blue-600">Edit</a>
        <form method="POST" class="inline" onsubmit="return confirm('Delete this partner?');">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="p-6 text-center text-slate-400">No partners yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<div id="form-modal" class="<?= $edit ? '' : 'hidden' ?> fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
  <div class="bg-white rounded-xl p-6 max-w-lg w-full">
    <h2 class="font-bold text-lg mb-4"><?= $edit ? 'Edit' : 'Add' ?> Partner</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-3">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="save">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
      <input name="name" placeholder="Organization name" required value="<?= e($edit['name'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <input name="website" placeholder="Website URL" value="<?= e($edit['website'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <input type="file" name="logo" accept="image/*" class="w-full text-sm">
      <select name="type" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <?php foreach (['Corporate','NGO','Government'] as $t): ?>
          <option value="<?= $t ?>" <?= ($edit['type'] ?? '')===$t?'selected':'' ?>><?= $t ?></option>
        <?php endforeach; ?>
      </select>
      <div class="flex gap-2 pt-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Save</button>
        <a href="partners.php" class="px-4 py-2 rounded-lg text-sm font-semibold bg-slate-100">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

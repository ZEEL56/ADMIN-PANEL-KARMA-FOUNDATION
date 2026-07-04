<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();
$pdo = get_db();

// ── Handle actions ──────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id          = $_POST['id'] ?? '';
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $link        = trim($_POST['link'] ?? '');
        $status      = $_POST['status'] === 'inactive' ? 'inactive' : 'active';

        if ($name === '') {
            flash('Name is required.', 'error');
        } else {
            $photo = handle_upload('photo');
            if ($photo === false) {
                // handle_upload already set the flash error
            } elseif ($id) {
                if ($photo) {
                    $old = $pdo->prepare('SELECT photo FROM initiatives WHERE id=?');
                    $old->execute([$id]);
                    delete_upload($old->fetchColumn());
                    $pdo->prepare('UPDATE initiatives SET name=?, description=?, link=?, status=?, photo=? WHERE id=?')
                        ->execute([$name, $description, $link, $status, $photo, $id]);
                } else {
                    $pdo->prepare('UPDATE initiatives SET name=?, description=?, link=?, status=? WHERE id=?')
                        ->execute([$name, $description, $link, $status, $id]);
                }
                flash('Initiative updated.');
            } else {
                $pdo->prepare('INSERT INTO initiatives (name, description, link, status, photo) VALUES (?,?,?,?,?)')
                    ->execute([$name, $description, $link, $status, $photo]);
                flash('Initiative added.');
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        $stmt = $pdo->prepare('SELECT photo FROM initiatives WHERE id=?');
        $stmt->execute([$id]);
        delete_upload($stmt->fetchColumn());
        $pdo->prepare('DELETE FROM initiatives WHERE id=?')->execute([$id]);
        flash('Initiative deleted.');
    }
    header('Location: initiatives.php');
    exit;
}

// ── Fetch for display ───────────────────────────────────────
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare('SELECT * FROM initiatives WHERE name LIKE ? ORDER BY id DESC');
    $stmt->execute(['%' . $search . '%']);
} else {
    $stmt = $pdo->query('SELECT * FROM initiatives ORDER BY id DESC');
}
$rows = $stmt->fetchAll();

$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM initiatives WHERE id=?');
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}

require_once __DIR__ . '/includes/layout_top.php';
?>

<div class="flex justify-between items-center mb-1">
  <h1 class="text-2xl font-bold">Initiatives</h1>
  <button onclick="document.getElementById('form-modal').classList.remove('hidden')"
          class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Add Initiative</button>
</div>
<p class="text-slate-500 mb-6">Manage all active and inactive programs.</p>

<form method="GET" class="mb-4 max-w-xs">
  <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search..."
         class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
</form>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
<table class="w-full text-sm">
  <thead class="bg-slate-50 text-left text-slate-500 uppercase text-xs">
    <tr>
      <th class="p-3">Photo</th><th class="p-3">Name</th><th class="p-3">Description</th>
      <th class="p-3">Link</th><th class="p-3">Status</th><th class="p-3">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
    <tr class="border-t border-slate-100">
      <td class="p-3"><?php if ($r['photo']): ?><img src="<?= UPLOAD_URL . e($r['photo']) ?>" class="w-14 h-14 object-cover rounded-lg"><?php endif; ?></td>
      <td class="p-3 font-semibold"><?= e($r['name']) ?><br><span class="text-slate-400 text-xs">#<?= $r['id'] ?></span></td>
      <td class="p-3 text-slate-600 max-w-xs"><?= e($r['description']) ?></td>
      <td class="p-3"><?php if ($r['link']): ?><a href="<?= e($r['link']) ?>" target="_blank" class="text-blue-600">View →</a><?php endif; ?></td>
      <td class="p-3"><span class="px-2 py-1 rounded-full text-xs <?= $r['status']==='active' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' ?>"><?= e($r['status']) ?></span></td>
      <td class="p-3 space-x-2 whitespace-nowrap">
        <a href="?edit=<?= $r['id'] ?>" class="text-blue-600">Edit</a>
        <form method="POST" class="inline" onsubmit="return confirm('Delete this initiative?');">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="p-6 text-center text-slate-400">No initiatives yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<!-- Add/Edit Modal -->
<div id="form-modal" class="<?= $edit ? '' : 'hidden' ?> fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
  <div class="bg-white rounded-xl p-6 max-w-lg w-full">
    <h2 class="font-bold text-lg mb-4"><?= $edit ? 'Edit' : 'Add' ?> Initiative</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-3">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="save">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
      <input name="name" placeholder="Name" required value="<?= e($edit['name'] ?? '') ?>"
             class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <textarea name="description" placeholder="Description" rows="3"
                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"><?= e($edit['description'] ?? '') ?></textarea>
      <input name="link" placeholder="External link (optional)" value="<?= e($edit['link'] ?? '') ?>"
             class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <input type="file" name="photo" accept="image/*" class="w-full text-sm">
      <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <option value="active" <?= ($edit['status'] ?? '')==='active'?'selected':'' ?>>Active</option>
        <option value="inactive" <?= ($edit['status'] ?? '')==='inactive'?'selected':'' ?>>Inactive</option>
      </select>
      <div class="flex gap-2 pt-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Save</button>
        <a href="initiatives.php" class="px-4 py-2 rounded-lg text-sm font-semibold bg-slate-100">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

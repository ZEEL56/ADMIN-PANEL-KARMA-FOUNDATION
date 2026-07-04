<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'upload') {
        $caption  = trim($_POST['caption'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $count = 0;
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
                if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;
                $single = ['name'=>$_FILES['images']['name'][$i],'type'=>$_FILES['images']['type'][$i],
                           'tmp_name'=>$tmp,'error'=>$_FILES['images']['error'][$i],'size'=>$_FILES['images']['size'][$i]];
                $_FILES['__single'] = $single;
                $filename = handle_upload('__single');
                if ($filename) {
                    $pdo->prepare('INSERT INTO gallery (image, caption, category, status) VALUES (?,?,?,\'visible\')')
                        ->execute([$filename, $caption, $category]);
                    $count++;
                }
            }
        }
        flash($count > 0 ? "$count photo(s) uploaded." : 'No photos were uploaded.', $count>0?'success':'error');
    } elseif ($action === 'toggle') {
        $id = $_POST['id'] ?? '';
        $pdo->prepare("UPDATE gallery SET status = IF(status='visible','hidden','visible') WHERE id=?")->execute([$id]);
        flash('Status updated.');
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        $stmt = $pdo->prepare('SELECT image FROM gallery WHERE id=?');
        $stmt->execute([$id]);
        delete_upload($stmt->fetchColumn());
        $pdo->prepare('DELETE FROM gallery WHERE id=?')->execute([$id]);
        flash('Photo deleted.');
    }
    header('Location: gallery.php');
    exit;
}

$rows = $pdo->query('SELECT * FROM gallery ORDER BY display_order ASC, id DESC')->fetchAll();
require_once __DIR__ . '/includes/layout_top.php';
?>

<div class="flex justify-between items-center mb-1">
  <h1 class="text-2xl font-bold">Gallery</h1>
  <button onclick="document.getElementById('form-modal').classList.remove('hidden')"
          class="bg-orange-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Upload Photos</button>
</div>
<p class="text-slate-500 mb-6">Manage all photos shown in the gallery page.</p>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
<table class="w-full text-sm">
  <thead class="bg-slate-50 text-left text-slate-500 uppercase text-xs">
    <tr><th class="p-3">Image</th><th class="p-3">Caption</th><th class="p-3">Category</th><th class="p-3">Status</th><th class="p-3">Actions</th></tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr class="border-t border-slate-100">
      <td class="p-3"><img src="<?= UPLOAD_URL . e($r['image']) ?>" class="w-16 h-16 object-cover rounded-lg"></td>
      <td class="p-3"><?= e($r['caption']) ?></td>
      <td class="p-3"><?= e($r['category']) ?></td>
      <td class="p-3">
        <form method="POST" class="inline">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="toggle">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="px-2 py-1 rounded-full text-xs <?= $r['status']==='visible' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' ?>"><?= e($r['status']) ?></button>
        </form>
      </td>
      <td class="p-3">
        <form method="POST" onsubmit="return confirm('Delete this photo?');">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="p-6 text-center text-slate-400">No photos yet. Upload some gallery images to get started.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<div id="form-modal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
  <div class="bg-white rounded-xl p-6 max-w-lg w-full">
    <h2 class="font-bold text-lg mb-4">Upload Gallery Photos</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-3">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="upload">
      <input type="file" name="images[]" accept="image/*" multiple required class="w-full text-sm">
      <input name="caption" placeholder="Caption (applied to all uploaded)" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <input name="category" placeholder="Category" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <div class="flex gap-2 pt-2">
        <button class="bg-orange-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">Upload</button>
        <a href="gallery.php" class="px-4 py-2 rounded-lg text-sm font-semibold bg-slate-100">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

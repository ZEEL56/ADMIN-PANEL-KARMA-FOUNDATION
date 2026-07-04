<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id           = $_POST['id'] ?? '';
        $title        = trim($_POST['title'] ?? '');
        $body         = $_POST['body'] ?? '';
        $publish_date = $_POST['publish_date'] ?? null;
        $status       = $_POST['status'] === 'published' ? 'published' : 'draft';

        if ($title === '') {
            flash('Title is required.', 'error');
        } else {
            $cover = handle_upload('cover_image');
            if ($cover === false) {
                // error already flashed
            } elseif ($id) {
                if ($cover) {
                    $old = $pdo->prepare('SELECT cover_image FROM news WHERE id=?'); $old->execute([$id]);
                    delete_upload($old->fetchColumn());
                    $pdo->prepare('UPDATE news SET title=?,body=?,publish_date=?,status=?,cover_image=? WHERE id=?')
                        ->execute([$title,$body,$publish_date,$status,$cover,$id]);
                } else {
                    $pdo->prepare('UPDATE news SET title=?,body=?,publish_date=?,status=? WHERE id=?')
                        ->execute([$title,$body,$publish_date,$status,$id]);
                }
                flash('Article updated.');
            } else {
                $pdo->prepare('INSERT INTO news (title,body,publish_date,status,cover_image) VALUES (?,?,?,?,?)')
                    ->execute([$title,$body,$publish_date,$status,$cover]);
                flash('Article published.');
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        $stmt = $pdo->prepare('SELECT cover_image FROM news WHERE id=?'); $stmt->execute([$id]);
        delete_upload($stmt->fetchColumn());
        $pdo->prepare('DELETE FROM news WHERE id=?')->execute([$id]);
        flash('Article deleted.');
    }
    header('Location: news.php');
    exit;
}

$rows = $pdo->query('SELECT * FROM news ORDER BY id DESC')->fetchAll();
$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM news WHERE id=?'); $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
require_once __DIR__ . '/includes/layout_top.php';
?>

<div class="flex justify-between items-center mb-1">
  <h1 class="text-2xl font-bold">News / Blog</h1>
  <button onclick="document.getElementById('form-modal').classList.remove('hidden')"
          class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Add Article</button>
</div>
<p class="text-slate-500 mb-6">Publish updates and stories to the website.</p>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
<table class="w-full text-sm">
  <thead class="bg-slate-50 text-left text-slate-500 uppercase text-xs">
    <tr><th class="p-3">Cover</th><th class="p-3">Title</th><th class="p-3">Publish Date</th><th class="p-3">Status</th><th class="p-3">Actions</th></tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr class="border-t border-slate-100">
      <td class="p-3"><?php if ($r['cover_image']): ?><img src="<?= UPLOAD_URL . e($r['cover_image']) ?>" class="w-16 h-12 object-cover rounded-lg"><?php endif; ?></td>
      <td class="p-3 font-semibold"><?= e($r['title']) ?></td>
      <td class="p-3"><?= e($r['publish_date']) ?></td>
      <td class="p-3"><span class="px-2 py-1 rounded-full text-xs <?= $r['status']==='published'?'bg-green-100 text-green-700':'bg-slate-100 text-slate-500' ?>"><?= e($r['status']) ?></span></td>
      <td class="p-3 space-x-2 whitespace-nowrap">
        <a href="?edit=<?= $r['id'] ?>" class="text-blue-600">Edit</a>
        <form method="POST" class="inline" onsubmit="return confirm('Delete this article?');">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="p-6 text-center text-slate-400">No articles yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<div id="form-modal" class="<?= $edit ? '' : 'hidden' ?> fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
  <div class="bg-white rounded-xl p-6 max-w-xl w-full">
    <h2 class="font-bold text-lg mb-4"><?= $edit ? 'Edit' : 'Add' ?> Article</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-3">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="save">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
      <input name="title" placeholder="Title" required value="<?= e($edit['title'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <textarea name="body" placeholder="Article body (markdown or plain text)" rows="6" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"><?= e($edit['body'] ?? '') ?></textarea>
      <input type="date" name="publish_date" value="<?= e($edit['publish_date'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <input type="file" name="cover_image" accept="image/*" class="w-full text-sm">
      <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <option value="draft" <?= ($edit['status'] ?? '')==='draft'?'selected':'' ?>>Draft</option>
        <option value="published" <?= ($edit['status'] ?? '')==='published'?'selected':'' ?>>Published</option>
      </select>
      <div class="flex gap-2 pt-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Save</button>
        <a href="news.php" class="px-4 py-2 rounded-lg text-sm font-semibold bg-slate-100">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

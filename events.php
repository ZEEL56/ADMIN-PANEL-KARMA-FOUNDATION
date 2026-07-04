<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id          = $_POST['id'] ?? '';
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $event_date  = $_POST['event_date'] ?? null;
        $location    = trim($_POST['location'] ?? '');
        $status      = in_array($_POST['status'] ?? '', ['upcoming','past','cancelled']) ? $_POST['status'] : 'upcoming';

        if ($title === '') {
            flash('Title is required.', 'error');
        } else {
            $banner = handle_upload('banner');
            if ($banner === false) {
                // error already flashed
            } elseif ($id) {
                if ($banner) {
                    $old = $pdo->prepare('SELECT banner FROM events WHERE id=?'); $old->execute([$id]);
                    delete_upload($old->fetchColumn());
                    $pdo->prepare('UPDATE events SET title=?,description=?,event_date=?,location=?,status=?,banner=? WHERE id=?')
                        ->execute([$title,$description,$event_date,$location,$status,$banner,$id]);
                } else {
                    $pdo->prepare('UPDATE events SET title=?,description=?,event_date=?,location=?,status=? WHERE id=?')
                        ->execute([$title,$description,$event_date,$location,$status,$id]);
                }
                flash('Event updated.');
            } else {
                $pdo->prepare('INSERT INTO events (title,description,event_date,location,status,banner) VALUES (?,?,?,?,?,?)')
                    ->execute([$title,$description,$event_date,$location,$status,$banner]);
                flash('Event added.');
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        $stmt = $pdo->prepare('SELECT banner FROM events WHERE id=?'); $stmt->execute([$id]);
        delete_upload($stmt->fetchColumn());
        $pdo->prepare('DELETE FROM events WHERE id=?')->execute([$id]);
        flash('Event deleted.');
    }
    header('Location: events.php');
    exit;
}

$rows = $pdo->query('SELECT * FROM events ORDER BY event_date DESC')->fetchAll();
$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM events WHERE id=?'); $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
require_once __DIR__ . '/includes/layout_top.php';
?>

<div class="flex justify-between items-center mb-1">
  <h1 class="text-2xl font-bold">Events</h1>
  <button onclick="document.getElementById('form-modal').classList.remove('hidden')"
          class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Add Event</button>
</div>
<p class="text-slate-500 mb-6">Upcoming and past events.</p>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
<table class="w-full text-sm">
  <thead class="bg-slate-50 text-left text-slate-500 uppercase text-xs">
    <tr><th class="p-3">Banner</th><th class="p-3">Title</th><th class="p-3">Date</th><th class="p-3">Location</th><th class="p-3">Status</th><th class="p-3">Actions</th></tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr class="border-t border-slate-100">
      <td class="p-3"><?php if ($r['banner']): ?><img src="<?= UPLOAD_URL . e($r['banner']) ?>" class="w-16 h-12 object-cover rounded-lg"><?php endif; ?></td>
      <td class="p-3 font-semibold"><?= e($r['title']) ?></td>
      <td class="p-3"><?= e($r['event_date']) ?></td>
      <td class="p-3"><?= e($r['location']) ?></td>
      <td class="p-3"><span class="px-2 py-1 rounded-full text-xs bg-blue-50 text-blue-700"><?= e($r['status']) ?></span></td>
      <td class="p-3 space-x-2 whitespace-nowrap">
        <a href="?edit=<?= $r['id'] ?>" class="text-blue-600">Edit</a>
        <form method="POST" class="inline" onsubmit="return confirm('Delete this event?');">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="6" class="p-6 text-center text-slate-400">No events yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<div id="form-modal" class="<?= $edit ? '' : 'hidden' ?> fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
  <div class="bg-white rounded-xl p-6 max-w-lg w-full">
    <h2 class="font-bold text-lg mb-4"><?= $edit ? 'Edit' : 'Add' ?> Event</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-3">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="save">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
      <input name="title" placeholder="Event title" required value="<?= e($edit['title'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <textarea name="description" placeholder="Description" rows="3" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"><?= e($edit['description'] ?? '') ?></textarea>
      <input type="date" name="event_date" value="<?= e($edit['event_date'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <input name="location" placeholder="Location" value="<?= e($edit['location'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <input type="file" name="banner" accept="image/*" class="w-full text-sm">
      <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <?php foreach (['upcoming','past','cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= ($edit['status'] ?? '')===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="flex gap-2 pt-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Save</button>
        <a href="events.php" class="px-4 py-2 rounded-lg text-sm font-semibold bg-slate-100">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

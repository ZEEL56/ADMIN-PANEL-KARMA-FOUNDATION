<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id     = $_POST['id'] ?? '';
        $name   = trim($_POST['name'] ?? '');
        $role   = trim($_POST['role'] ?? '');
        $type   = $_POST['type'] ?? 'trustee';
        $quote  = trim($_POST['quote'] ?? '');
        $status = $_POST['status'] === 'inactive' ? 'inactive' : 'active';

        if ($name === '') {
            flash('Name is required.', 'error');
        } else {
            $photo = handle_upload('photo');
            if ($photo === false) {
                // error flashed already
            } elseif ($id) {
                if ($photo) {
                    $old = $pdo->prepare('SELECT photo FROM team_members WHERE id=?'); $old->execute([$id]);
                    delete_upload($old->fetchColumn());
                    $pdo->prepare('UPDATE team_members SET name=?,role=?,type=?,quote=?,status=?,photo=? WHERE id=?')
                        ->execute([$name,$role,$type,$quote,$status,$photo,$id]);
                } else {
                    $pdo->prepare('UPDATE team_members SET name=?,role=?,type=?,quote=?,status=? WHERE id=?')
                        ->execute([$name,$role,$type,$quote,$status,$id]);
                }
                flash('Team member updated.');
            } else {
                $pdo->prepare('INSERT INTO team_members (name,role,type,quote,status,photo) VALUES (?,?,?,?,?,?)')
                    ->execute([$name,$role,$type,$quote,$status,$photo]);
                flash('Team member added.');
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        $stmt = $pdo->prepare('SELECT photo FROM team_members WHERE id=?'); $stmt->execute([$id]);
        delete_upload($stmt->fetchColumn());
        $pdo->prepare('DELETE FROM team_members WHERE id=?')->execute([$id]);
        flash('Team member deleted.');
    }
    header('Location: team.php');
    exit;
}

$rows = $pdo->query('SELECT * FROM team_members ORDER BY id DESC')->fetchAll();
$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM team_members WHERE id=?'); $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
require_once __DIR__ . '/includes/layout_top.php';
?>

<div class="flex justify-between items-center mb-1">
  <h1 class="text-2xl font-bold">Team Members</h1>
  <button onclick="document.getElementById('form-modal').classList.remove('hidden')"
          class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Add Member</button>
</div>
<p class="text-slate-500 mb-6">Trustees, core team, and volunteer coordinators.</p>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
<table class="w-full text-sm">
  <thead class="bg-slate-50 text-left text-slate-500 uppercase text-xs">
    <tr><th class="p-3">Photo</th><th class="p-3">Name</th><th class="p-3">Role</th><th class="p-3">Type</th><th class="p-3">Quote</th><th class="p-3">Status</th><th class="p-3">Actions</th></tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr class="border-t border-slate-100">
      <td class="p-3"><?php if ($r['photo']): ?><img src="<?= UPLOAD_URL . e($r['photo']) ?>" class="w-12 h-12 object-cover rounded-full"><?php endif; ?></td>
      <td class="p-3 font-semibold"><?= e($r['name']) ?></td>
      <td class="p-3"><?= e($r['role']) ?></td>
      <td class="p-3"><span class="px-2 py-1 rounded-full text-xs bg-amber-50 text-amber-700"><?= e($r['type']) ?></span></td>
      <td class="p-3 max-w-xs text-slate-600 truncate"><?= e($r['quote']) ?></td>
      <td class="p-3"><span class="px-2 py-1 rounded-full text-xs <?= $r['status']==='active'?'bg-green-100 text-green-700':'bg-slate-100 text-slate-500' ?>"><?= e($r['status']) ?></span></td>
      <td class="p-3 space-x-2 whitespace-nowrap">
        <a href="?edit=<?= $r['id'] ?>" class="text-blue-600">Edit</a>
        <form method="POST" class="inline" onsubmit="return confirm('Delete this member?');">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="7" class="p-6 text-center text-slate-400">No team members yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<div id="form-modal" class="<?= $edit ? '' : 'hidden' ?> fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
  <div class="bg-white rounded-xl p-6 max-w-lg w-full">
    <h2 class="font-bold text-lg mb-4"><?= $edit ? 'Edit' : 'Add' ?> Team Member</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-3">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="save">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
      <input name="name" placeholder="Full name" required value="<?= e($edit['name'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <input name="role" placeholder="Role (e.g. Trustee, CSR)" value="<?= e($edit['role'] ?? '') ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
      <select name="type" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <?php foreach (['trustee','intern','staff','volunteer'] as $t): ?>
          <option value="<?= $t ?>" <?= ($edit['type'] ?? '')===$t?'selected':'' ?>><?= ucfirst($t) ?></option>
        <?php endforeach; ?>
      </select>
      <textarea name="quote" placeholder="Quote / bio" rows="2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"><?= e($edit['quote'] ?? '') ?></textarea>
      <input type="file" name="photo" accept="image/*" class="w-full text-sm">
      <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        <option value="active" <?= ($edit['status'] ?? '')==='active'?'selected':'' ?>>Active</option>
        <option value="inactive" <?= ($edit['status'] ?? '')==='inactive'?'selected':'' ?>>Inactive</option>
      </select>
      <div class="flex gap-2 pt-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Save</button>
        <a href="team.php" class="px-4 py-2 rounded-lg text-sm font-semibold bg-slate-100">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

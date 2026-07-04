<?php
require_once __DIR__ . '/includes/layout_top.php';
$pdo = get_db();

$counts = [
    'Initiatives'   => $pdo->query("SELECT COUNT(*) FROM initiatives")->fetchColumn(),
    'Gallery Photos'=> $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn(),
    'Team Members'  => $pdo->query("SELECT COUNT(*) FROM team_members")->fetchColumn(),
    'Events'        => $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn(),
];
?>
<h1 class="text-2xl font-bold mb-1">Dashboard</h1>
<p class="text-slate-500 mb-6">Welcome back — here's what's happening on the website.</p>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
  <?php foreach ($counts as $label => $val): ?>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
      <p class="text-xs font-semibold text-slate-400 uppercase"><?= e($label) ?></p>
      <p class="text-3xl font-bold mt-1"><?= (int)$val ?></p>
    </div>
  <?php endforeach; ?>
</div>

<h2 class="text-lg font-bold mb-3">Quick Actions</h2>
<div class="grid gap-3 max-w-md">
  <a href="initiatives.php" class="bg-blue-600 text-white text-center rounded-lg py-3 font-semibold">+ Add New Initiative</a>
  <a href="gallery.php" class="bg-orange-500 text-white text-center rounded-lg py-3 font-semibold">+ Upload Gallery Photos</a>
  <a href="events.php" class="bg-slate-100 text-center rounded-lg py-3 font-semibold">+ Add Event</a>
  <a href="news.php" class="bg-slate-100 text-center rounded-lg py-3 font-semibold">+ Publish News Article</a>
  <a href="team.php" class="bg-slate-100 text-center rounded-lg py-3 font-semibold">+ Add Team Member</a>
</div>

<div class="mt-8 bg-blue-50 border border-blue-100 rounded-xl p-4 max-w-2xl text-sm text-slate-700">
  <p class="font-semibold mb-1">How it works</p>
  <p>Changes are stored in MySQL. Uploaded images are saved in the <code>/uploads</code> folder and appear on the public site automatically. Only items marked <strong>active / published / visible</strong> show up live — no redeploy needed.</p>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>

<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
require_login();

$flash = get_flash();
$current_page = basename($_SERVER['PHP_SELF']);

$nav = [
    'index.php'       => ['Dashboard', '🏠'],
    'initiatives.php' => ['Initiatives', '📋'],
    'gallery.php'     => ['Gallery', '🖼️'],
    'team.php'        => ['Team Members', '👥'],
    'events.php'      => ['Events', '📅'],
    'news.php'        => ['News / Blog', '📰'],
    'partners.php'    => ['Partners', '🤝'],
];
$settings_nav = [
    'contact.php' => ['Contact Info', '📞'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Karma Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
<div class="flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-white border-r border-slate-200 flex-shrink-0">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center gap-2">
      <span class="text-xl">✅</span>
      <span class="font-bold">Karma <span class="text-red-600">Admin</span></span>
    </div>
    <nav class="p-4 space-y-1">
      <p class="text-xs font-semibold text-slate-400 uppercase px-2 mb-1">Content</p>
      <?php foreach ($nav as $file => [$label, $icon]): ?>
        <a href="<?= $file ?>"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm <?= $current_page === $file ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' ?>">
          <span><?= $icon ?></span> <?= $label ?>
        </a>
      <?php endforeach; ?>

      <p class="text-xs font-semibold text-slate-400 uppercase px-2 mt-4 mb-1">Settings</p>
      <?php foreach ($settings_nav as $file => [$label, $icon]): ?>
        <a href="<?= $file ?>"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm <?= $current_page === $file ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' ?>">
          <span><?= $icon ?></span> <?= $label ?>
        </a>
      <?php endforeach; ?>

      <a href="logout.php" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50 mt-4">
        <span>🚪</span> Logout
      </a>
    </nav>
  </aside>

  <!-- Main content -->
  <main class="flex-1 p-6 md:p-8 overflow-x-auto">
    <?php if ($flash): ?>
      <div class="mb-4 px-4 py-3 rounded-lg text-sm <?= $flash['type'] === 'error' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-green-50 text-green-700 border border-green-200' ?>">
        <?= e($flash['msg']) ?>
      </div>
    <?php endif; ?>

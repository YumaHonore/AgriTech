<?php // components/header.php
if(!isset($user)) $user = current_user($pdo);
$notifs = unread_notifications($pdo, $user['id']);
?>
<header class="bg-white border-b sticky top-0 z-40">
  <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">
    <div class="font-bold text-green-700">AgroProject</div>
    <div class="flex items-center gap-4">
      <a href="#" class="relative" title="Notifications">
        <span class="inline-block">🔔</span>
        <?php if(count($notifs)): ?>
          <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full px-1"><?php echo count($notifs); ?></span>
        <?php endif; ?>
      </a>
      <span class="text-sm text-gray-700 hidden sm:inline"><?php echo sanitize($user['nom']); ?> (<?php echo $user['role']; ?>)</span>
      <a href="<?php echo strpos($_SERVER['REQUEST_URI'],'/admin')===0?'../logout.php':'logout.php'; ?>" class="text-sm px-3 py-1 rounded bg-gray-900 text-white">Quitter</a>
    </div>
  </div>
</header>


<?php // components/nav.php (sidebar desktop + bottom nav mobile)
// $menu = [['label'=>'Tableau de bord','href'=>'dashboard.php','icon'=>'🏠'], ...];
?>
<aside class="hidden md:flex fixed top-14 left-0 h-[calc(100vh-56px)] w-64 bg-white border-r">
  <nav class="p-3 space-y-1 w-full">
    <?php foreach($menu as $item): ?>
      <a href="<?php echo $item['href']; ?>" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-100 <?php echo (basename($_SERVER['PHP_SELF'])==$item['href']?'bg-gray-100 font-medium':''); ?>">
        <span><?php echo $item['icon']; ?></span>
        <span><?php echo $item['label']; ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
</aside>

<nav class="md:hidden fixed bottom-0 inset-x-0 bg-white border-t z-40">
  <div class="grid grid-cols-4 text-center">
    <?php foreach(array_slice($menu,0,4) as $item): ?>
      <a href="<?php echo $item['href']; ?>" class="py-2 text-sm <?php echo (basename($_SERVER['PHP_SELF'])==$item['href']?'text-green-700 font-semibold':'text-gray-700'); ?>">
        <div><?php echo $item['icon']; ?></div>
        <div><?php echo $item['label']; ?></div>
      </a>
    <?php endforeach; ?>
  </div>
</nav>

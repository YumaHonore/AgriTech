<?php // admin_simple/zones.php
session_start();
$allowed_roles = ['admin'];
require_once '../includes/role_guard.php';
require_once '../includes/policies.php';
$menu = [
  ['label'=>'Dashboard','href'=>'dashboard.php','icon'=>'🏠'],
  ['label'=>'Zones','href'=>'zones.php','icon'=>'🗺️'],
  ['label'=>'Utilisateurs','href'=>'../admin/utilisateurs.php','icon'=>'👥'],
  ['label'=>'Exploitations','href'=>'../admin/exploitations.php','icon'=>'🌾'],
];

// CRUD simple zones
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='create_zone'){
  $nom=sanitize($_POST['nom']??''); $prov=sanitize($_POST['province']??''); $terr=sanitize($_POST['territoire']??''); $com=sanitize($_POST['commune']??'');
  if($nom){ $st=$pdo->prepare('INSERT INTO zones(nom,province,territoire,commune) VALUES (?,?,?,?)'); $st->execute([$nom,$prov,$terr,$com]); }
}

// Assignations utilisateur->zone
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='assign'){
  $uid=(int)$_POST['user_id']; $zid=(int)$_POST['zone_id'];
  try{ $st=$pdo->prepare('INSERT IGNORE INTO user_zones(user_id,zone_id) VALUES (?,?)'); $st->execute([$uid,$zid]); }catch(Exception $e){}
}

$zones = $pdo->query('SELECT * FROM zones ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);
$inspecteurs = $pdo->query("SELECT id,nom FROM utilisateurs WHERE role='inspecteur' ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$agriculteurs = $pdo->query("SELECT id,nom FROM utilisateurs WHERE role='agriculteur' ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
include __DIR__.'/../components/header.php';
include __DIR__.'/../components/nav.php';
?>
<main class="md:ml-64 pt-16 pb-20 px-4 max-w-6xl mx-auto">
  <h1 class="text-xl font-bold mb-4">Gestion des zones & assignations</h1>
  <div class="grid gap-4 md:grid-cols-2">
    <div class="bg-white rounded shadow p-4">
      <h2 class="font-semibold mb-2">Créer une zone</h2>
      <form method="POST" class="grid gap-2">
        <input type="hidden" name="action" value="create_zone">
        <input class="border p-2 rounded" name="nom" placeholder="Nom de la zone" required>
        <div class="grid grid-cols-3 gap-2">
          <input class="border p-2 rounded" name="province" placeholder="Province">
          <input class="border p-2 rounded" name="territoire" placeholder="Territoire">
          <input class="border p-2 rounded" name="commune" placeholder="Commune">
        </div>
        <button class="bg-purple-700 text-white rounded py-2">Créer</button>
      </form>
      <div class="mt-4">
        <h3 class="font-medium mb-2">Zones existantes</h3>
        <ul class="space-y-1 text-sm">
          <?php foreach($zones as $z): ?><li class="border rounded px-2 py-1"><?php echo sanitize($z['nom']); ?></li><?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="bg-white rounded shadow p-4">
      <h2 class="font-semibold mb-2">Assigner utilisateurs → zones</h2>
      <form method="POST" class="grid gap-2 md:grid-cols-4 items-end">
        <input type="hidden" name="action" value="assign">
        <select name="user_id" class="border p-2 rounded md:col-span-2" required>
          <option value="">Sélectionner un utilisateur</option>
          <optgroup label="Inspecteurs">
            <?php foreach($inspecteurs as $i): ?><option value="<?php echo $i['id']; ?>"><?php echo sanitize($i['nom']); ?> (Inspecteur)</option><?php endforeach; ?>
          </optgroup>
          <optgroup label="Agriculteurs">
            <?php foreach($agriculteurs as $a): ?><option value="<?php echo $a['id']; ?>"><?php echo sanitize($a['nom']); ?> (Agriculteur)</option><?php endforeach; ?>
          </optgroup>
        </select>
        <select name="zone_id" class="border p-2 rounded" required>
          <option value="">Zone</option>
          <?php foreach($zones as $z): ?><option value="<?php echo $z['id']; ?>"><?php echo sanitize($z['nom']); ?></option><?php endforeach; ?>
        </select>
        <button class="bg-purple-700 text-white rounded py-2">Assigner</button>
      </form>
    </div>
  </div>
</main>

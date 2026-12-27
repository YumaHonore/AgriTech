<?php // inspecteur/assignations.php
session_start();
$allowed_roles = ['inspecteur'];
require_once '../includes/role_guard.php';
require_once '../includes/policies.php';
$menu = [
  ['label'=>'Dashboard','href'=>'dashboard.php','icon'=>'🏠'],
  ['label'=>'Assignations','href'=>'assignations.php','icon'=>'📍'],
  ['label'=>'Statistiques','href'=>'stats.php','icon'=>'📈'],
  ['label'=>'Rapports','href'=>'ajouter_rapport.php','icon'=>'📝'],
];
$zones = user_zones_ids($pdo, $user['id']);
// Filtres
$zone_id = isset($_GET['zone_id']) ? (int)$_GET['zone_id'] : 0;
$culture = isset($_GET['culture']) ? trim($_GET['culture']) : '';

// Listing exploitations visibles (par zones de l'inspecteur)
$params = [];
$sql = "SELECT e.id,e.nom_champ,e.culture,e.superficie,e.localisation_lat,e.localisation_long,u.nom as agriculteur
        FROM exploitations e JOIN utilisateurs u ON u.id=e.id_agriculteur
        LEFT JOIN user_zones uz ON uz.user_id=u.id WHERE 1=1";
if(!empty($zones)){
  $in = str_repeat('?,', count($zones)-1).'?';
  $sql .= " AND uz.zone_id IN ($in)"; $params = array_merge($params,$zones);
}
if($zone_id){ $sql .= " AND uz.zone_id=?"; $params[]=$zone_id; }
if($culture){ $sql .= " AND e.culture LIKE ?"; $params[]='%'.$culture.'%'; }
$sql .= " ORDER BY e.id DESC";
$st = $pdo->prepare($sql); $st->execute($params); $exps = $st->fetchAll(PDO::FETCH_ASSOC);
include __DIR__.'/../components/header.php';
include __DIR__.'/../components/nav.php';
?>
<main class="md:ml-64 pt-16 pb-20 px-4 max-w-6xl mx-auto">
  <h1 class="text-xl font-bold mb-4">Assignations & Filtres</h1>
  <form class="bg-white rounded shadow p-4 grid gap-3 md:grid-cols-4 mb-4">
    <select name="zone_id" class="border p-2 rounded">
      <option value="0">Toutes mes zones</option>
      <?php $z=$pdo->query('SELECT id,nom FROM zones ORDER BY nom'); foreach($z as $row): ?>
        <option value="<?php echo $row['id']; ?>" <?php echo ($zone_id==$row['id']?'selected':''); ?>><?php echo sanitize($row['nom']); ?></option>
      <?php endforeach; ?>
    </select>
    <input name="culture" class="border p-2 rounded" placeholder="Culture (ex: Maïs)" value="<?php echo sanitize($culture); ?>">
    <button class="bg-blue-600 text-white rounded px-4">Filtrer</button>
  </form>

  <div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50"><tr><th class="p-2 text-left">Agriculteur</th><th class="p-2 text-left">Champ</th><th class="p-2 text-left">Culture</th><th class="p-2 text-left">Sup (ha)</th><th class="p-2 text-left">Actions</th></tr></thead>
      <tbody>
        <?php foreach($exps as $e): ?>
        <tr class="border-t">
          <td class="p-2"><?php echo sanitize($e['agriculteur']); ?></td>
          <td class="p-2"><?php echo sanitize($e['nom_champ']); ?></td>
          <td class="p-2"><?php echo sanitize($e['culture']); ?></td>
          <td class="p-2"><?php echo $e['superficie']; ?></td>
          <td class="p-2 flex gap-2">
            <a class="px-3 py-1 rounded bg-blue-600 text-white" href="ajouter_rapport.php?id_exploitation=<?php echo $e['id']; ?>">Rapport</a>
          </td>
        </tr>
        <?php endforeach; if(empty($exps)): ?>
        <tr><td colspan="5" class="p-4 text-center text-gray-500">Aucune exploitation dans vos zones/filtres.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

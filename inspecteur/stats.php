<?php // inspecteur/stats.php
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
$in = empty($zones) ? 'NULL' : implode(',', $zones);

// Stats: nb exploitations par culture (dans mes zones)
$sql1 = "SELECT e.culture, COUNT(*) n FROM exploitations e
         JOIN utilisateurs u ON u.id=e.id_agriculteur
         LEFT JOIN user_zones uz ON uz.user_id=u.id
         WHERE uz.zone_id IN ($in) GROUP BY e.culture ORDER BY n DESC LIMIT 8";
$pie = $pdo->query($sql1)->fetchAll(PDO::FETCH_KEY_PAIR);

// Stats: inspections (rapports) par mois (12 mois)
$sql2 = "SELECT DATE_FORMAT(date_rapport,'%Y-%m') ym, COUNT(*) n FROM rapports
         WHERE id_inspecteur={$user['id']} AND date_rapport>=DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
         GROUP BY ym ORDER BY ym";
$line = $pdo->query($sql2)->fetchAll(PDO::FETCH_KEY_PAIR);

include __DIR__.'/../components/header.php';
include __DIR__.'/../components/nav.php';
?>
<main class="md:ml-64 pt-16 pb-20 px-4 max-w-6xl mx-auto">
  <h1 class="text-xl font-bold mb-4">Statistiques</h1>
  <div class="grid gap-4 md:grid-cols-2">
    <div class="bg-white rounded shadow p-4">
      <h2 class="font-semibold mb-2">Répartition des cultures (mes zones)</h2>
      <canvas id="pieCult" height="160"></canvas>
    </div>
    <div class="bg-white rounded shadow p-4">
      <h2 class="font-semibold mb-2">Rapports réalisés (12 mois)</h2>
      <canvas id="lineRap" height="160"></canvas>
    </div>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  new Chart(document.getElementById('pieCult'), { type:'pie', data:{ labels: <?php echo json_encode(array_keys($pie)); ?>, datasets:[{ data: <?php echo json_encode(array_values($pie)); ?> }] }, options:{ responsive:true }});
  new Chart(document.getElementById('lineRap'), { type:'line', data:{ labels: <?php echo json_encode(array_keys($line)); ?>, datasets:[{ label:'Rapports', data: <?php echo json_encode(array_values($line)); ?> }] }, options:{ responsive:true }});
</script>

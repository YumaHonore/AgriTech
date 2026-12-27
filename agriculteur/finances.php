<?php // agriculteur/finances.php
session_start();
$allowed_roles = ['agriculteur'];
require_once '../includes/role_guard.php';
$menu = [
  ['label'=>'Dashboard','href'=>'dashboard.php','icon'=>'🏠'],
  ['label'=>'Semences','href'=>'semences.php','icon'=>'🌱'],
  ['label'=>'Finances','href'=>'finances.php','icon'=>'💰'],
  ['label'=>'Suivi','href'=>'suivi.php','icon'=>'📅'],
];
// Coûts semences
$cost = $pdo->prepare('SELECT SUM(quantite_kg*prix_unitaire_fc) FROM semences WHERE user_id=?');
$cost->execute([$user['id']]);
$total_cost = (float)$cost->fetchColumn();
// Revenus (rendements)
$rev = $pdo->prepare('SELECT SUM(r.quantite_kg*r.prix_vente_fc_kg) FROM rendements r JOIN exploitations e ON e.id=r.exploitation_id WHERE e.id_agriculteur=?');
$rev->execute([$user['id']]);
$total_rev = (float)$rev->fetchColumn();
$benef = $total_rev - $total_cost;

// Timeseries revenus mensuels (12 derniers mois)
$ts = $pdo->prepare("SELECT DATE_FORMAT(r.date_recolte,'%Y-%m') ym, SUM(r.quantite_kg*r.prix_vente_fc_kg) val
FROM rendements r JOIN exploitations e ON e.id=r.exploitation_id
WHERE e.id_agriculteur=? AND r.date_recolte>=DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
GROUP BY ym ORDER BY ym");
$ts->execute([$user['id']]);
$rows = $ts->fetchAll(PDO::FETCH_KEY_PAIR);
$labels = array_keys($rows); $data = array_values($rows);
include __DIR__.'/../components/header.php';
include __DIR__.'/../components/nav.php';
?>
<main class="md:ml-64 pt-16 pb-20 px-4 max-w-6xl mx-auto">
  <h1 class="text-xl font-bold mb-4">Finances</h1>
  <div class="grid gap-4 md:grid-cols-3">
    <div class="bg-white rounded shadow p-4"><div class="text-gray-500 text-xs">Coûts semences</div><div class="text-2xl font-bold"><?php echo number_format($total_cost); ?> FC</div></div>
    <div class="bg-white rounded shadow p-4"><div class="text-gray-500 text-xs">Revenus</div><div class="text-2xl font-bold"><?php echo number_format($total_rev); ?> FC</div></div>
    <div class="bg-white rounded shadow p-4"><div class="text-gray-500 text-xs">Bénéfice estimé</div><div class="text-2xl font-bold"><?php echo number_format($benef); ?> FC</div></div>
  </div>
  <div class="bg-white rounded shadow p-4 mt-4">
    <h2 class="font-semibold mb-2">Revenus (12 derniers mois)</h2>
    <canvas id="revChart" height="120"></canvas>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('revChart');
  new Chart(ctx, { type: 'line', data: { labels: <?php echo json_encode($labels); ?>, datasets: [{ label: 'Revenus (FC)', data: <?php echo json_encode($data); ?> }] }, options: { responsive: true, maintainAspectRatio: false } });
</script>

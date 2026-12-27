<?php // agriculteur/semences.php
session_start();
$allowed_roles = ['agriculteur'];
require_once '../includes/role_guard.php';
require_once '../includes/policies.php';
$menu = [
  ['label'=>'Dashboard','href'=>'dashboard.php','icon'=>'🏠'],
  ['label'=>'Semences','href'=>'semences.php','icon'=>'🌱'],
  ['label'=>'Finances','href'=>'finances.php','icon'=>'💰'],
  ['label'=>'Suivi','href'=>'suivi.php','icon'=>'📅'],
];

if($_SERVER['REQUEST_METHOD']==='POST'){
  $culture = sanitize($_POST['culture']??'');
  $qte = (float)($_POST['quantite_kg']??0);
  $prix = (float)($_POST['prix_unitaire_fc']??0);
  $date = $_POST['date_achat']??date('Y-m-d');
  if($culture && $qte>0 && $prix>0){
    $st = $pdo->prepare('INSERT INTO semences(user_id,culture,quantite_kg,prix_unitaire_fc,date_achat) VALUES (?,?,?,?,?)');
    $st->execute([$user['id'],$culture,$qte,$prix,$date]);
  }
}
$rows = $pdo->prepare('SELECT culture,quantite_kg,prix_unitaire_fc,date_achat FROM semences WHERE user_id=? ORDER BY date_achat DESC');
$rows->execute([$user['id']]);
$semences = $rows->fetchAll(PDO::FETCH_ASSOC);
include __DIR__.'/../components/header.php';
include __DIR__.'/../components/nav.php';
?>
<main class="md:ml-64 pt-16 pb-20 px-4 max-w-6xl mx-auto">
  <h1 class="text-xl font-bold mb-4">Mes semences</h1>
  <form method="POST" class="bg-white p-4 rounded shadow grid gap-3 md:grid-cols-4 mb-4">
    <input class="border p-2 rounded" name="culture" placeholder="Culture (ex: Maïs)" required>
    <input class="border p-2 rounded" type="number" step="0.01" name="quantite_kg" placeholder="Quantité (kg)" required>
    <input class="border p-2 rounded" type="number" step="0.01" name="prix_unitaire_fc" placeholder="Prix unitaire (FC)" required>
    <input class="border p-2 rounded" type="date" name="date_achat" value="<?php echo date('Y-m-d'); ?>">
    <button class="md:col-span-4 bg-green-600 text-white py-2 rounded">Enregistrer</button>
  </form>
  <div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr><th class="p-2 text-left">Culture</th><th class="p-2 text-left">Quantité (kg)</th><th class="p-2 text-left">Prix unitaire (FC)</th><th class="p-2 text-left">Date</th></tr>
      </thead>
      <tbody>
        <?php foreach($semences as $s): ?>
        <tr class="border-t">
          <td class="p-2"><?php echo sanitize($s['culture']); ?></td>
          <td class="p-2"><?php echo $s['quantite_kg']; ?></td>
          <td class="p-2"><?php echo number_format($s['prix_unitaire_fc']); ?></td>
          <td class="p-2"><?php echo $s['date_achat']; ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($semences)): ?><tr><td colspan="4" class="p-4 text-center text-gray-500">Aucune semence enregistrée.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

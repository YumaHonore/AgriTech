<?php // agriculteur/suivi.php
session_start();
$allowed_roles = ['agriculteur'];
require_once '../includes/role_guard.php';
$menu = [
  ['label'=>'Dashboard','href'=>'dashboard.php','icon'=>'🏠'],
  ['label'=>'Semences','href'=>'semences.php','icon'=>'🌱'],
  ['label'=>'Finances','href'=>'finances.php','icon'=>'💰'],
  ['label'=>'Suivi','href'=>'suivi.php','icon'=>'📅'],
];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $type = $_POST['type']??'semis';
  $libelle = sanitize($_POST['libelle']??'');
  $date_prev = $_POST['date_prev']??date('Y-m-d');
  $exp = !empty($_POST['exploitation_id']) ? (int)$_POST['exploitation_id'] : null;
  if($libelle){ $st=$pdo->prepare('INSERT INTO taches(user_id,exploitation_id,type,libelle,date_prev) VALUES (?,?,?,?,?)'); $st->execute([$user['id'],$exp,$type,$libelle,$date_prev]); }
}
$exps = $pdo->prepare('SELECT id,nom_champ FROM exploitations WHERE id_agriculteur=? ORDER BY date_saisie DESC');
$exps->execute([$user['id']]);
$rows = $exps->fetchAll(PDO::FETCH_ASSOC);
$todo = $pdo->prepare("SELECT t.id,t.type,t.libelle,t.date_prev,e.nom_champ FROM taches t LEFT JOIN exploitations e ON e.id=t.exploitation_id WHERE t.user_id=? AND t.statut='a_faire' ORDER BY t.date_prev ASC");
$todo->execute([$user['id']]);
$tasks = $todo->fetchAll(PDO::FETCH_ASSOC);
include __DIR__.'/../components/header.php';
include __DIR__.'/../components/nav.php';
?>
<main class="md:ml-64 pt-16 pb-20 px-4 max-w-6xl mx-auto">
  <h1 class="text-xl font-bold mb-4">Suivi & Rappels</h1>
  <form method="POST" class="bg-white rounded shadow p-4 grid gap-3 md:grid-cols-5 mb-4">
    <select name="type" class="border p-2 rounded">
      <option value="semis">Semis</option>
      <option value="arrosage">Arrosage</option>
      <option value="fertilisation">Fertilisation</option>
      <option value="traitement">Traitement</option>
      <option value="recolte">Récolte</option>
    </select>
    <input name="libelle" class="border p-2 rounded md:col-span-2" placeholder="Libellé (ex: Arrosage semaine 2)" required>
    <select name="exploitation_id" class="border p-2 rounded">
      <option value="">(Sans champ)</option>
      <?php foreach($rows as $r): ?><option value="<?php echo $r['id']; ?>"><?php echo sanitize($r['nom_champ']); ?></option><?php endforeach; ?>
    </select>
    <input type="date" name="date_prev" class="border p-2 rounded" value="<?php echo date('Y-m-d'); ?>">
    <button class="md:col-span-5 bg-green-600 text-white py-2 rounded">Ajouter</button>
  </form>
  <div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50"><tr><th class="p-2 text-left">Type</th><th class="p-2 text-left">Libellé</th><th class="p-2 text-left">Champ</th><th class="p-2 text-left">Échéance</th></tr></thead>
      <tbody>
        <?php foreach($tasks as $t): ?>
        <tr class="border-t">
          <td class="p-2"><?php echo $t['type']; ?></td>
          <td class="p-2"><?php echo sanitize($t['libelle']); ?></td>
          <td class="p-2"><?php echo sanitize($t['nom_champ']??'-'); ?></td>
          <td class="p-2"><?php echo $t['date_prev']; ?></td>
        </tr>
        <?php endforeach; if(empty($tasks)): ?>
          <tr><td colspan="4" class="p-4 text-center text-gray-500">Aucune tâche planifiée.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

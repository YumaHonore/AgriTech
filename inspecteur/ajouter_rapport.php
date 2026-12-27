<?php
$allowed_roles = ['inspecteur'];
require_once '../includes/role_guard.php';

$id_exploitation = intval($_GET['id_exploitation'] ?? 0);
if(!$id_exploitation){ redirect('dashboard.php'); }

// Récupérer info exploitation
$stmt = $pdo->prepare("SELECT e.id, e.nom_champ, e.culture, u.nom as agriculteur FROM exploitations e JOIN utilisateurs u ON u.id=e.id_agriculteur WHERE e.id=?");
$stmt->execute([$id_exploitation]);
$exp = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$exp){ redirect('dashboard.php'); }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $commentaire = sanitize($_POST['commentaire'] ?? '');
  if(!$commentaire){ $err='Commentaire requis'; }
  if(empty($err)){
    $ins = $pdo->prepare("INSERT INTO rapports (id_inspecteur, id_exploitation, commentaire) VALUES (?,?,?)");
    $ins->execute([$user['id'], $id_exploitation, $commentaire]);
    redirect('dashboard.php?rapport=ok');
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Nouveau rapport</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="max-w-xl mx-auto p-4">
    <a href="dashboard.php" class="text-blue-700">← Retour</a>
    <div class="bg-white rounded shadow p-4 mt-3">
      <h1 class="text-lg font-semibold mb-2">Rapport pour <?php echo sanitize($exp['nom_champ']); ?> (<?php echo sanitize($exp['culture']); ?>)</h1>
      <p class="text-sm text-gray-600 mb-3">Agriculteur : <?php echo sanitize($exp['agriculteur']); ?></p>
      <?php if(!empty($err)): ?><div class="bg-red-100 text-red-700 p-2 rounded mb-2 text-sm"><?php echo $err; ?></div><?php endif; ?>
      <form method="POST" class="space-y-3">
        <textarea name="commentaire" rows="5" placeholder="Observations, recommandations..." class="w-full border rounded p-2" required></textarea>
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Enregistrer</button>
      </form>
    </div>
  </div>
</body>
</html>

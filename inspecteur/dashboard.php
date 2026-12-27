<?php
$allowed_roles = ['inspecteur'];
require_once '../includes/role_guard.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Inspecteur</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<header class="bg-blue-700 text-white py-4 shadow">
  <div class="container mx-auto px-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">Espace Inspecteur</h1>
    <div class="flex items-center gap-2">
      <a href="../logout.php" class="bg-white text-blue-700 px-3 py-1 rounded hover:bg-gray-200">Déconnexion</a>
    </div>
  </div>
</header>
<main class="container mx-auto px-4 py-6 space-y-6">
  <section class="bg-white p-4 rounded shadow">
    <h2 class="font-semibold mb-3">🗺️ Carte des exploitations</h2>
    <div id="map" class="h-72 rounded"></div>
  </section>

  <section class="bg-white p-4 rounded shadow">
    <h2 class="font-semibold mb-3">📋 Exploitations à contrôler</h2>
    <?php
      $stmt = $pdo->query("SELECT e.id, e.nom_champ, e.culture, e.superficie, e.localisation_lat, e.localisation_long, e.date_saisie, u.nom AS agriculteur
                           FROM exploitations e JOIN utilisateurs u ON u.id = e.id_agriculteur ORDER BY e.date_saisie DESC");
      $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="text-left p-2">Agriculteur</th>
            <th class="text-left p-2">Champ</th>
            <th class="text-left p-2">Culture</th>
            <th class="text-left p-2">Sup (ha)</th>
            <th class="text-left p-2">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white">
          <?php foreach($rows as $r): ?>
          <tr class="border-t">
            <td class="p-2"><?php echo sanitize($r['agriculteur']); ?></td>
            <td class="p-2"><?php echo sanitize($r['nom_champ']); ?></td>
            <td class="p-2"><?php echo sanitize($r['culture']); ?></td>
            <td class="p-2"><?php echo sanitize($r['superficie']); ?></td>
            <td class="p-2 flex gap-2">
              <form action="ajouter_rapport.php" method="GET">
                <input type="hidden" name="id_exploitation" value="<?php echo $r['id']; ?>">
                <button class="px-3 py-1 rounded bg-blue-600 text-white hover:bg-blue-700">Rapport</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($rows)): ?>
          <tr><td colspan="5" class="p-3 text-center text-gray-500">Aucune exploitation enregistrée.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<script>
  const map = L.map('map').setView([-6.15, 23.6], 6);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
  const points = <?php echo json_encode(array_map(function($r){
    return [floatval($r['localisation_lat'] ?? 0), floatval($r['localisation_long'] ?? 0), $r['nom_champ'] . ' (' . $r['culture'] . ')'];
  }, $rows)); ?>;
  points.forEach(p => { if(p[0] && p[1]) L.marker([p[0], p[1]]).addTo(map).bindPopup(p[2]); });
</script>
</body>
</html>

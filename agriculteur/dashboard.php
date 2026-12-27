<?php
$allowed_roles = ['agriculteur'];
require_once '../includes/role_guard.php'; // charge config + session + helpers + $user
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Agriculteur</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="min-h-screen bg-gray-50">

  <header class="bg-green-700 text-white py-4 shadow">
    <div class="max-w-6xl mx-auto px-4 flex justify-between items-center">
      <h1 class="text-xl font-bold">Espace Agriculteur</h1>
      <div class="flex items-center gap-2 text-sm">
        <span class="hidden sm:inline">Connecté : <?php echo sanitize($user['nom']); ?></span>
        <a href="../logout.php" class="bg-white text-green-700 px-3 py-1 rounded hover:bg-gray-200">Déconnexion</a>
      </div>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-6 space-y-6">

    <!-- Notifications -->
    <?php if(isset($_GET['ok'])): ?>
      <div class="bg-green-100 text-green-800 border border-green-200 p-3 rounded">Exploitation enregistrée avec succès.</div>
    <?php endif; ?>
    <?php if(isset($_GET['err']) && $_GET['err']==='missing'): ?>
      <div class="bg-red-100 text-red-800 border border-red-200 p-3 rounded">Veuillez compléter tous les champs requis.</div>
    <?php endif; ?>

    <section class="grid gap-6 lg:grid-cols-2">
      <!-- Formulaire d'enregistrement -->
      <div class="bg-white p-4 rounded shadow">
        <h2 class="text-lg font-semibold mb-2">📍 Enregistrer une nouvelle exploitation</h2>
        <form action="ajouter_exploitation.php" method="POST" class="space-y-3">
          <input type="text" name="nom_champ" placeholder="Nom du champ" required class="w-full p-2 border rounded" />
          <input type="text" name="culture" placeholder="Type de culture (ex: Maïs)" required class="w-full p-2 border rounded" />
          <input type="number" step="0.01" name="superficie" placeholder="Superficie (ha)" required class="w-full p-2 border rounded" />

          <div class="flex items-center justify-between">
            <p class="text-sm text-gray-600">Cliquez sur la carte pour positionner le champ, ou utilisez la géolocalisation.</p>
            <button type="button" id="btnLocate" class="text-sm bg-gray-800 text-white px-3 py-1 rounded hover:bg-gray-900">Me localiser</button>
          </div>

          <input type="hidden" id="lat" name="localisation_lat">
          <input type="hidden" id="lng" name="localisation_long">
          <div id="map" class="h-64 rounded"></div>

          <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Enregistrer</button>
        </form>
      </div>

      <!-- Liste des exploitations de l'agriculteur -->
      <div class="bg-white p-4 rounded shadow">
        <h2 class="text-lg font-semibold mb-2">🌿 Mes exploitations</h2>
        <?php include __DIR__.'/partials/list_exploitations.php'; ?>
      </div>
    </section>

  </main>

  <script>
    // Initialisation carte
    const defaultCenter = [-6.15, 23.6];
    const map = L.map('map').setView(defaultCenter, 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);

    let marker;
    function setMarker(lat, lng){
      if (marker) map.removeLayer(marker);
      marker = L.marker([lat, lng]).addTo(map);
      document.getElementById('lat').value = lat;
      document.getElementById('lng').value = lng;
    }

    map.on('click', function (e) {
      setMarker(e.latlng.lat, e.latlng.lng);
    });

    document.getElementById('btnLocate').addEventListener('click', () => {
      if (!navigator.geolocation) {
        alert('La géolocalisation n\'est pas supportée par ce navigateur.');
        return;
      }
      navigator.geolocation.getCurrentPosition((pos) => {
        const { latitude, longitude } = pos.coords;
        map.setView([latitude, longitude], 14);
        setMarker(latitude, longitude);
      }, (err) => {
        alert('Impossible d\'obtenir votre position. Autorisez la localisation.');
        console.error(err);
      }, { enableHighAccuracy: true, timeout: 8000 });
    });
  </script>
</body>
</html>

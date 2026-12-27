<?php
session_start();
$allowed_roles = ['admin'];
require_once '../includes/role_guard.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <header class="bg-purple-700 text-white py-4 shadow">
    <div class="container mx-auto px-4 flex justify-between items-center">
      <h1 class="text-xl font-bold">Espace Admin</h1>
      <a href="../logout.php" class="bg-white text-purple-700 px-3 py-1 rounded hover:bg-gray-200">Déconnexion</a>
    </div>
  </header>
  <main class="container mx-auto px-4 py-6 grid gap-4 md:grid-cols-3">
    <div class="bg-white p-4 rounded shadow">
      <h2 class="font-semibold">Utilisateurs</h2>
      <p class="text-sm text-gray-600">Gestion basique (à étendre).</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
      <h2 class="font-semibold">Exploitations</h2>
      <p class="text-sm text-gray-600">Vue d'ensemble (à étendre).</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
      <h2 class="font-semibold">Rapports</h2>
      <p class="text-sm text-gray-600">Suivi des rapports (à étendre).</p>
    </div>
  </main>
</body>
</html>

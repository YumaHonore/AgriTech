<?php
session_start();
require_once 'includes/config.php';

$erreur = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $mdp = $_POST['mot_de_passe'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && hash('sha256', $mdp) === $user['mot_de_passe']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        switch ($user['role']) {
            case 'superadmin':
                header("Location: admin/index.php"); break;
            case 'admin':
                header("Location: admin_simple/dashboard.php"); break;
            case 'agriculteur':
                header("Location: agriculteur/dashboard.php"); break;
            case 'inspecteur':
                header("Location: inspecteur/dashboard.php"); break;
        }
        exit();
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - AgroProject</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-100 to-blue-100 flex items-center justify-center">
  <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-6">
    <h2 class="text-2xl font-bold mb-4 text-center text-green-700">Connexion</h2>
    <?php if ($erreur): ?>
      <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-sm">
        <?= $erreur ?>
      </div>
    <?php endif; ?>
    <form method="POST" class="space-y-4">
      <input type="email" name="email" placeholder="Email" required class="w-full p-2 border rounded" />
      <input type="password" name="mot_de_passe" placeholder="Mot de passe" required class="w-full p-2 border rounded" />
      <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Se connecter</button>
    </form>
  </div>
</body>
</html>

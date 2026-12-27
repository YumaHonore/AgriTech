<?php
session_start();
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

// --- Sécurité CSRF ---
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$errors = [];

// --- Traitement du formulaire ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // CSRF
  if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $errors[] = "Session expirée. Réessayez.";
  }

  // Rôle autorisé (pas de superadmin ici)
  $allowed_roles = ['agriculteur', 'inspecteur']; // Un admin sera créé par le superadmin
  $role = sanitize($_POST['role'] ?? '');
  if (!in_array($role, $allowed_roles, true)) {
    $errors[] = "Rôle invalide.";
  }

  // Champs
  $nom = sanitize($_POST['nom'] ?? '');
  $email = sanitize($_POST['email'] ?? '');
  $pwd = $_POST['mot_de_passe'] ?? '';
  $pwd2 = $_POST['mot_de_passe_confirm'] ?? '';

  if (!$nom || !$email || !$pwd || !$pwd2) {
    $errors[] = "Tous les champs sont requis.";
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email invalide.";
  }
  if (strlen($pwd) < 8) {
    $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
  }
  if ($pwd !== $pwd2) {
    $errors[] = "Les mots de passe ne correspondent pas.";
  }

  // Unicité email
  if (!$errors) {
    $st = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
    $st->execute([$email]);
    if ($st->fetch()) {
      $errors[] = "Un compte existe déjà avec cet email.";
    }
  }

  // Insertion + auto-login + redirection
  if (!$errors) {
    $hash = hash('sha256', $pwd); // cohérent avec login.php actuel
    $ins = $pdo->prepare('INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?,?,?,?)');
    $ins->execute([$nom, $email, $hash, $role]);

    // Auto-login
    $user_id = (int)$pdo->lastInsertId();
    $_SESSION['user_id'] = $user_id;
    $_SESSION['role'] = $role;

    switch ($role) {
      case 'agriculteur': header('Location: agriculteur/dashboard.php'); break;
      case 'inspecteur': header('Location: inspecteur/dashboard.php'); break;
    }
    exit();
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Créer un compte – AgroProject</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-green-50 to-blue-50">
  <header class="py-4">
    <div class="max-w-2xl mx-auto px-4 flex items-center justify-between">
      <h1 class="text-lg font-semibold text-green-800">AgroProject</h1>
      <a href="login.php" class="text-sm text-green-700 hover:underline">Se connecter</a>
    </div>
  </header>

  <main class="max-w-2xl mx-auto px-4 py-2">
    <div class="bg-white rounded-2xl shadow p-5 md:p-8">
      <h2 class="text-2xl font-bold text-gray-800">Créer un compte</h2>
      <p class="text-sm text-gray-600 mt-1">Inscription progressive</p>

      <?php if (!empty($errors)): ?>
        <div class="mt-4 bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded">
          <ul class="list-disc pl-5">
          <?php foreach ($errors as $e): ?>
            <li><?= $e ?></li>
          <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <!-- Wizard Steps -->
      <div class="mt-6">
        <ol class="flex items-center text-xs md:text-sm text-gray-600">
          <li class="step-item step-1 font-medium">1. Qui êtes-vous ?</li>
          <li class="mx-2">→</li>
          <li class="step-item step-2">2. Vos informations</li>
          <li class="mx-2">→</li>
          <li class="step-item step-3">3. Vérification</li>
        </ol>
      </div>

      <form method="POST" class="mt-5" id="registerForm">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <!-- Étape 1 : Choix du rôle -->
        <section id="step1" class="space-y-3">
          <p class="text-sm text-gray-700">Sélectionnez votre profil :</p>
          <div class="grid gap-3 sm:grid-cols-2">
            <label class="block border rounded-xl p-4 hover:shadow cursor-pointer">
              <input type="radio" name="role" value="agriculteur" class="hidden" />
              <div class="flex items-start gap-3">
                <div class="shrink-0 w-9 h-9 rounded bg-green-100"></div>
                <div>
                  <div class="font-semibold">Agriculteur</div>
                  <div class="text-xs text-gray-600">Je saisis mes champs, cultures et localisations.</div>
                </div>
              </div>
            </label>
            <label class="block border rounded-xl p-4 hover:shadow cursor-pointer">
              <input type="radio" name="role" value="inspecteur" class="hidden" />
              <div class="flex items-start gap-3">
                <div class="shrink-0 w-9 h-9 rounded bg-blue-100"></div>
                <div>
                  <div class="font-semibold">Inspecteur</div>
                  <div class="text-xs text-gray-600">Je contrôle sur le terrain et rédige des rapports.</div>
                </div>
              </div>
            </label>
          </div>
          <div class="flex justify-end mt-2">
            <button type="button" id="toStep2" class="px-4 py-2 rounded bg-gray-900 text-white disabled:opacity-50" disabled>Continuer</button>
          </div>
        </section>

        <!-- Étape 2 : Informations utilisateur -->
        <section id="step2" class="hidden space-y-3">
          <div class="grid gap-3">
            <input type="text" name="nom" placeholder="Nom complet" class="w-full p-2 border rounded" />
            <input type="email" name="email" placeholder="Adresse email" class="w-full p-2 border rounded" />
            <input type="password" name="mot_de_passe" placeholder="Mot de passe (min. 8 caractères)" class="w-full p-2 border rounded" />
            <input type="password" name="mot_de_passe_confirm" placeholder="Confirmer le mot de passe" class="w-full p-2 border rounded" />
          </div>
          <div class="flex items-center justify-between text-xs text-gray-600">
            <button type="button" id="backTo1" class="px-3 py-1 rounded border">Retour</button>
            <button type="button" id="toStep3" class="px-4 py-2 rounded bg-gray-900 text-white">Continuer</button>
          </div>
        </section>

        <!-- Étape 3 : Vérification & Envoi -->
        <section id="step3" class="hidden space-y-4">
          <div class="rounded border p-3 bg-gray-50 text-sm">
            <div><span class="font-medium">Rôle :</span> <span id="recapRole"></span></div>
            <div><span class="font-medium">Nom :</span> <span id="recapNom"></span></div>
            <div><span class="font-medium">Email :</span> <span id="recapEmail"></span></div>
          </div>
          <div class="flex items-center justify-between text-xs text-gray-600">
            <button type="button" id="backTo2" class="px-3 py-1 rounded border">Retour</button>
            <button type="submit" class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700">Créer mon compte</button>
          </div>
        </section>
      </form>

   <!-- <p class="mt-5 text-xs text-gray-500">Note : les comptes <strong>superadmin</strong> sont créés uniquement en base par un responsable.</p> -->
    </div>
  </main>

  <script>
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');

    const toStep2 = document.getElementById('toStep2');
    const toStep3 = document.getElementById('toStep3');
    const backTo1 = document.getElementById('backTo1');
    const backTo2 = document.getElementById('backTo2');

    const roleInputs = document.querySelectorAll('input[name="role"]');

    const recapRole = document.getElementById('recapRole');
    const recapNom = document.getElementById('recapNom');
    const recapEmail = document.getElementById('recapEmail');

    roleInputs.forEach(r => r.addEventListener('change', () => {
      toStep2.disabled = false;
    }));

    toStep2.addEventListener('click', () => {
      step1.classList.add('hidden');
      step2.classList.remove('hidden');
      document.querySelector('.step-1').classList.remove('font-medium');
      document.querySelector('.step-2').classList.add('font-medium');
    });

    backTo1.addEventListener('click', () => {
      step2.classList.add('hidden');
      step1.classList.remove('hidden');
      document.querySelector('.step-2').classList.remove('font-medium');
      document.querySelector('.step-1').classList.add('font-medium');
    });

    toStep3.addEventListener('click', () => {
      const role = document.querySelector('input[name="role"]:checked');
      const nom = document.querySelector('input[name="nom"]').value.trim();
      const email = document.querySelector('input[name="email"]').value.trim();
      const pwd = document.querySelector('input[name="mot_de_passe"]').value;
      const pwd2 = document.querySelector('input[name="mot_de_passe_confirm"]').value;

      if (!role || !nom || !email || !pwd || !pwd2) {
        alert('Veuillez remplir tous les champs.');
        return;
      }
      if (pwd.length < 8) {
        alert('Mot de passe trop court. (min. 8)');
        return;
      }
      if (pwd !== pwd2) {
        alert('Les mots de passe ne correspondent pas.');
        return;
      }

      recapRole.textContent = role.value.charAt(0).toUpperCase() + role.value.slice(1);
      recapNom.textContent = nom;
      recapEmail.textContent = email;

      step2.classList.add('hidden');
      step3.classList.remove('hidden');
      document.querySelector('.step-2').classList.remove('font-medium');
      document.querySelector('.step-3').classList.add('font-medium');
    });

    backTo2.addEventListener('click', () => {
      step3.classList.add('hidden');
      step2.classList.remove('hidden');
      document.querySelector('.step-3').classList.remove('font-medium');
      document.querySelector('.step-2').classList.add('font-medium');
    });
  </script>
</body>
</html>

<?php
require_once __DIR__.'/session_check.php';
require_once __DIR__.'/config.php';
require_once __DIR__.'/functions.php';

$user = current_user($pdo);
if(!$user){ redirect('../login.php'); }

// $allowed_roles est défini dans la page qui inclut ce fichier
if(isset($allowed_roles) && !in_array($user['role'], $allowed_roles)){
  // Accès interdit → renvoyer vers le bon tableau de bord
  switch ($user['role']) {
    case 'superadmin': redirect('../admin/index.php');
    case 'admin': redirect('../admin_simple/dashboard.php');
    case 'agriculteur': redirect('../agriculteur/dashboard.php');
    case 'inspecteur': redirect('../inspecteur/dashboard.php');
  }
}
?>



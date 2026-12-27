<?php
function sanitize($str){
  return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}
function redirect($path){
  header("Location: $path");
  exit();
}
function current_user(PDO $pdo){
  if(!isset($_SESSION['user_id'])) return null;
  $stmt = $pdo->prepare("SELECT id, nom, email, role FROM utilisateurs WHERE id = ?");
  $stmt->execute([$_SESSION['user_id']]);
  return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

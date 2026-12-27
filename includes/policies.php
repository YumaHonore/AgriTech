<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/functions.php';

function user_zones_ids(PDO $pdo, int $user_id){
  $st = $pdo->prepare('SELECT zone_id FROM user_zones WHERE user_id = ?');
  $st->execute([$user_id]);
  return array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
}

function exploitation_in_user_zones(PDO $pdo, int $exploitation_id, array $zones){
  if(empty($zones)) return false;
  $in = str_repeat('?,', count($zones)-1).'?';
  $sql = "SELECT COUNT(*) FROM exploitations e
          JOIN utilisateurs u ON u.id = e.id_agriculteur
          LEFT JOIN user_zones uz ON uz.user_id = u.id
          WHERE e.id = ? AND uz.zone_id IN ($in)";
  $params = array_merge([$exploitation_id], $zones);
  $st = $pdo->prepare($sql); $st->execute($params);
  return $st->fetchColumn() > 0;
}

function notify(PDO $pdo, int $user_id, string $message, string $link = null){
  $st = $pdo->prepare('INSERT INTO notifications(user_id, message, link) VALUES (?,?,?)');
  $st->execute([$user_id, $message, $link]);
}

function unread_notifications(PDO $pdo, int $user_id){
  $st = $pdo->prepare('SELECT id, message, link, created_at FROM notifications WHERE user_id=? AND is_read=0 ORDER BY id DESC LIMIT 10');
  $st->execute([$user_id]);
  return $st->fetchAll(PDO::FETCH_ASSOC);
}
?>

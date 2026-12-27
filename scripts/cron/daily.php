<?php
// À exécuter 1x/jour via cron: php /path/to/scripts/cron/daily.php
require_once __DIR__.'/../../includes/config.php';
require_once __DIR__.'/../../includes/functions.php';
require_once __DIR__.'/../../includes/policies.php';

// 1) Rappels des tâches du jour
$st = $pdo->query("SELECT t.id,t.user_id,t.libelle,t.date_prev FROM taches t WHERE t.statut='a_faire' AND t.date_prev = CURDATE() AND t.rappel_envoye=0");
while($t = $st->fetch(PDO::FETCH_ASSOC)){
  notify($pdo, (int)$t['user_id'], 'Rappel de tâche: '.$t['libelle'], '/agriculteur/suivi.php');
  $upd = $pdo->prepare('UPDATE taches SET rappel_envoye=1 WHERE id=?'); $upd->execute([$t['id']]);
}

// 2) Alerte "en retard"
$st2 = $pdo->query("UPDATE taches SET statut='en_retard' WHERE statut='a_faire' AND date_prev < CURDATE()");

// 3) Proposition d'inspection: nouvelles exploitations sans rapport depuis 30j
$st3 = $pdo->query("SELECT e.id,e.id_agriculteur,MAX(r.date_rapport) last_r FROM exploitations e LEFT JOIN rapports r ON r.id_exploitation=e.id GROUP BY e.id HAVING (last_r IS NULL OR last_r < DATE_SUB(CURDATE(), INTERVAL 30 DAY))");
$exps=[]; while($r=$st3->fetch(PDO::FETCH_ASSOC)) $exps[]=$r['id'];
if(!empty($exps)){
  // Notifier tous les inspecteurs (simple)
  $insp = $pdo->query("SELECT id FROM utilisateurs WHERE role='inspecteur'");
  $ids = $insp->fetchAll(PDO::FETCH_COLUMN);
  foreach($ids as $uid){ notify($pdo, (int)$uid, 'Des champs nécessitent une inspection', '/inspecteur/assignations.php'); }
}

echo "OK daily cron";
?>

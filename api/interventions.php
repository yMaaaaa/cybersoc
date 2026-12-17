<?php
require_once __DIR__ . '/_outils.php';

exigerauth();

$incidentId = isset($_GET['incident_id']) ? (int) $_GET['incident_id'] : null;
if ($incidentId === null) {
    repondre(400, ['erreur' => 'Paramètre incident_id requis.']);
}

$pdo = Connexion::getConnexion();
$stmt = $pdo->prepare(
    'SELECT i.id, i.date_intervention, i.duree_minutes, i.action,
            a.nom, a.prenom
     FROM intervention i
     JOIN analyste a ON a.id = i.analyste_id
     WHERE i.incident_id = ?
     ORDER BY i.date_intervention');
$stmt->execute([$incidentId]);
repondre(200, $stmt->fetchAll());
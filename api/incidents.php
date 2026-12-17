<?php
require_once __DIR__ . '/_outils.php';

$analyste = exigerauth();   // contient le rôle
$pdo = Connexion::getConnexion();
$methode = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

// GET : liste complète ou détail — ouvert à tout analyste authentifié
if ($methode === 'GET') {
    if ($id === null) {
        $rows = $pdo->query('SELECT * FROM incident ORDER BY date_detection DESC')->fetchAll();
        repondre(200, $rows);
    }
    $stmt = $pdo->prepare('SELECT * FROM incident WHERE id = ?');
    $stmt->execute([$id]);
    $incident = $stmt->fetch();
    $incident ? repondre(200, $incident)
             : repondre(404, ['erreur' => 'Incident introuvable.']);
}

// À partir d'ici, on écrit : réservé à l'administrateur (403 sinon)
if ($analyste['role'] !== 'admin') {
    repondre(403, ['erreur' => 'Action réservée aux administrateurs.']);
}

// POST : création — la date et le statut viennent du SERVEUR (NOW(), Ouvert)
if ($methode === 'POST') {
    $c = json_decode(file_get_contents('php://input'), true);
    foreach (['titre', 'categorie', 'gravite'] as $champ) {
        if (empty($c[$champ])) {
            repondre(400, ['erreur' => "Champ manquant : $champ"]);
        }
    }
    $stmt = $pdo->prepare(
        'INSERT INTO incident (titre, categorie, gravite, date_detection, statut)
         VALUES (?, ?, ?, NOW(), ?)');
    $stmt->execute([$c['titre'], $c['categorie'], $c['gravite'], $c['statut'] ?? 'Ouvert']);
    $id = (int) $pdo->lastInsertId();
    // On relit l'incident créé : la réponse contient la date réelle du serveur
    $stmt = $pdo->prepare('SELECT * FROM incident WHERE id = ?');
    $stmt->execute([$id]);
    repondre(201, $stmt->fetch());
}

// PUT : modification du statut (comme sur le site, on ne modifie QUE le statut)
if ($methode === 'PUT') {
    if ($id === null) { repondre(400, ['erreur' => 'id requis.']); }
    $c = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare('UPDATE incident SET statut = ? WHERE id = ?');
    $stmt->execute([$c['statut'] ?? 'Ouvert', $id]);
    if ($stmt->rowCount() === 0) { repondre(404, ['erreur' => 'Incident introuvable ou inchangé.']); }
    repondre(200, ['message' => "Incident $id mis à jour."]);
}

// DELETE : suppression — avec la garde d'intégrité du site
if ($methode === 'DELETE') {
    if ($id === null) { repondre(400, ['erreur' => 'id requis.']); }

    // Garde : un incident qui a des interventions n'est JAMAIS supprimé
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM intervention WHERE incident_id = ?');
    $stmt->execute([$id]);
    if ((int) $stmt->fetchColumn() > 0) {
        repondre(403, ['erreur' => 'Impossible : cet incident a des interventions (intégrité des données).']);
    }

    $stmt = $pdo->prepare('DELETE FROM incident WHERE id = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) { repondre(404, ['erreur' => 'Incident introuvable.']); }
    repondre(200, ['message' => "Incident $id supprimé."]);
}

repondre(405, ['erreur' => 'Méthode non autorisée.']);
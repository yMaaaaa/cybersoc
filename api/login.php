<?php
require_once __DIR__ . '/_outils.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    repondre(405, ['erreur' => 'Utilisez POST pour se connecter.']);
}

$corps = json_decode(file_get_contents('php://input'), true);
$login = $corps['login'] ?? '';
$mdp = $corps['mot_de_passe'] ?? '';

$pdo = Connexion::getConnexion();
$stmt = $pdo->prepare('SELECT * FROM analyste WHERE login = ?');
$stmt->execute([$login]);
$analyste = $stmt->fetch();

if ($analyste === false || !password_verify($mdp, $analyste['mot_de_passe'])) {
    repondre(401, ['erreur' => 'Identifiants incorrects.']);
}

// Création du token et enregistrement en base (validité : 8 heures)
$token = bin2hex(random_bytes(32));
$stmt = $pdo->prepare(
    'INSERT INTO jeton (token, analyste_id, expire_le)
     VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 8 HOUR))');
$stmt->execute([$token, $analyste['id']]);

repondre(200, [
    'analyste' => ['id' => $analyste['id'], 'nom' => $analyste['nom'],
                   'prenom' => $analyste['prenom'], 'role' => $analyste['role']],
    'token' => $token
]);
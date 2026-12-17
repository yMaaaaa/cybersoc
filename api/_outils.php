<?php
require_once __DIR__ . '/../config/Connexion.php';

function repondre(int $code, array $donnees): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

// Renvoie l'analyste connecté (id, nom, prenom, role), ou stoppe avec 401
function exigerauth(): array
{
    $recu = $_SERVER['HTTP_X_AUTH_TOKEN'] ?? '';
    if ($recu === '') {
        repondre(401, ['erreur' => 'Authentification requise.']);
    }
    $pdo = Connexion::getConnexion();
    $stmt = $pdo->prepare(
        'SELECT a.id, a.nom, a.prenom, a.role
         FROM jeton j
         JOIN analyste a ON a.id = j.analyste_id
         WHERE j.token = ? AND j.expire_le > NOW()');
    $stmt->execute([$recu]);
    $analyste = $stmt->fetch();
    if ($analyste === false) {
        repondre(401, ['erreur' => 'Token invalide ou expiré.']);
    }
    return $analyste;
}
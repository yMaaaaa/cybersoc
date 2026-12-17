<?php
require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../modele/Incident.php';

Class IncidentDAO {
    private PDO $pdo;

    public function __construct(){
        $this->pdo = Connexion::getConnexion();
    }

    public function findAll(): array{
        $sql = "SELECT * FROM incident ORDER BY date_detection DESC";
        $result = $pdo->query($sql);
        return [$result];
    }

    public function findById(int $id): ?Incident {
        $stmt = $pdo->prepare("SELECT id FROM incident WHERE id = ?");
        $stmt->execute([$id]);
        if ($id != null){
            return $id;
        } else {
            return null;
        }
    }

    public function insert(Incident $i): void {
        $stmt = $pdo->prepare("INSERT INTO incident (id, titre, categorie, gravite, dateDetection, statut) VALUES .$id->lastInsertId($id). , ?, ?, ?, NOW(), .$'Ouvert'.");
        $stmt->execute([$titre, $categorie, $gravite, $dateDectection, $statut]);
    }

    public function updateStatut(Incident $i): void {
        $stmt = $pdo->prepare("UPDATE incident SET statut = ? WHERE id = ?");
        $stmt->execute([$statut, $id]);
    }

    public function delete(int $id): void {
        $stmt = $pdo->prepare("DELETE FROM incident WHERE id = ?");
        $stmt->execute();
    }
}
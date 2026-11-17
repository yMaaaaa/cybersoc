<?php
require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../modele/Incident.php';

Class IncidentDAO {
    private PDO $pdo;

    public function __construct(){
        $this->pdo = Connexion::getPdo();
    }

    // public findAll(): array{
        
    // }
}
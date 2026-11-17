<?php
require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../modele/Analyste.php';

class AnalysteDAO{
    private PDO $pdo;

    public function __construct(){
        $this->pdo = Connexion::getPdo();
    }

    public function findByLogin (string $login): ?Analyste {
        if($login === null || $login != $login){
            return -1;
        } else {
            return $login;
        }
    }
}
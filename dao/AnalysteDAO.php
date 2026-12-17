<?php
require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../modele/Analyste.php';

class AnalysteDAO{
    private PDO $pdo;

    public function __construct(){
        $this->pdo = Connexion::getConnexion();
    }

    public function findByLogin (string $login): ?Analyste {
        // if($login === null || $login != $login){
        //     return -1;
        // } else {
        //     return $login;
        // }
        $sql = "SELECT * FROM Analyste WHERE login=?";
        $stmt=$this->pdo->prepare($sql);
        $stmt->execute([$login]);
        $ligne=$stmt->fetch();
        if($ligne === false){
            return null;
        } else {
            return new Analyste(
                (int)$ligne['id'],
                $ligne['nom'],
                $ligne['prenom'],
                $ligne['login'],
                $ligne['password'],
                $ligne['role']
            );
        }
    }
}
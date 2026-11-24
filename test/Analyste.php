<?php
require_once __DIR__ .'/../modele/Analyste.php';

$analyste = new Analyste(1, "Dubois", "Nicolas", "hash_fictif", "mdp", "analyste");

echo "Id :".$analyste->getId(). PHP_EOL;
echo "Nom : ".$analyste->getNom(). PHP_EOL;
echo "Prenom :".$analyste->getPrenom(). PHP_EOL;
echo "Login : ".$analyste->getLogin(). PHP_EOL;
echo "Role :".$analyste->getRole(). PHP_EOL;

if($analyste->estAdmin()){
    echo "Administrateur ". PHP_EOL;
} else {
    echo "Analyste ". PHP_EOL;
}
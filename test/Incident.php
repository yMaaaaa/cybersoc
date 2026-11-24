<?php
require_once __DIR__ .'/../modele/Incident.php';

$incident = new Incident(null, "Connexion Suspectes", "Force brute", "Haute", "2026-11-24 10:00:00", "Ouvert");

echo "Id :".$incident->getId(). PHP_EOL;
echo "Titre : ".$incident->getTitre(). PHP_EOL;
echo "Categorie :".$incident->getCategorie(). PHP_EOL;
echo "Gravite : ".$incident->getGravite(). PHP_EOL;
echo "Date :".$incident->getDateDetection(). PHP_EOL;
echo "Statut :".$incident->getStatut(). PHP_EOL;

$incident->setId(1);
echo "Nouvel id :".$incident->getId(). PHP_EOL;

$incident->setStatut('En cours');
echo "Nouveau statut :".$incident->getStatut() . PHP_EOL;
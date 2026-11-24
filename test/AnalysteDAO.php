<?php
require_once __DIR__ . '/../dao/AnalysteDAO.php';

$dao = new AnalysteDAO();
$analyste = $dao->findByLogin('cmartin');
if ($analyste !==null) {
    echo $analyste->getPrenom() . ' ' . $analyste->getNom();
    echo ' - ' . $analyste->getRole() . PHP_EOL;
} else {
    echo "Compte introuvable" . PHP_EOL;
}
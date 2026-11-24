<?php
require_once __DIR__ . '/dao/IncidentDAO.php';
require_once __DIR__ . '/entete.php';
?>

<h1>Incidents CyberSOC</h1>

<!-- TODO 8 : remplacer ce tableau statique par une boucle foreach
     sur (new IncidentDAO())->findAll(),
     une ligne par incident : titre, catégorie, gravité, date, statut,
     et un lien « Détail » vers incident.php?id=... -->

<table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Catégorie</th>
            <th>Gravité</th>
            <th>Date</th>
            <th>Statut</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Exemple : campagnes de phishing</td>
            <td>Phishing</td>
            <td>Haute</td>
            <td>2026-10-12</td>
            <td>Ouvert</td>
            <td><a href="incident.php?id=1">Détail</a></td>
        </tr>
    </tbody>
</table>

<?php require_once __DIR__ . '/pied.php'; ?>
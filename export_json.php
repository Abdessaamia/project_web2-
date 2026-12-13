<?php
require_once 'includes/config.php';
// Seuls les champs utiles sont exportés
$monuments = [];
foreach ((new Monument($cnx))->getTous() as $m) {
    $monuments[] = ['id' => $m['id'], 'titre' => $m['titre'], 'description' => $m['description'],
        'ville' => $m['ville'], 'pays' => $m['pays'], 'categorie' => $m['categorie']];
}

header('Content-Type: application/json; charset=UTF-8');
echo json_encode($monuments, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

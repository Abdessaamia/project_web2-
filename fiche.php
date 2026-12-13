<?php
// Contrôleur : fiche d'un monument
require_once 'includes/config.php';
$monumentModel = new Monument($cnx);
$imageModel = new Image($cnx);

$id = (int)get('id');
$m = $monumentModel->getDetail($id);
if (!$m) {
    retour('catalogue.php', "Ce monument n'existe pas.", 'erreur');
}
$images = $imageModel->getParMonument($id);
$similaires = $monumentModel->getSimilaires((int)$m['categorie_id'], $id);

$titrePage = $m['titre'];
require 'views/fiche.php';

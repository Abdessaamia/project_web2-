<?php
// Contrôleur : accueil
require_once 'includes/config.php';
$monumentModel = new Monument($cnx);
$imageModel = new Image($cnx);
$categorieModel = new Categorie($cnx);

$derniers = $monumentModel->getDerniers();
$apercu = $imageModel->getApercu();
$categories = $categorieModel->getAvecTotaux();
$total = [
    'monuments' => $monumentModel->compter(),
    'villes' => (new Ville($cnx))->compter(),
    'pays' => (new Pays($cnx))->compter()
];

$titrePage = 'Accueil';
require 'views/accueil.php';

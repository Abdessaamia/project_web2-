<?php
// Contrôleur : catalogue avec filtres, tri et pagination
require_once 'includes/config.php';
$monumentModel = new Monument($cnx);

$pays = (int)get('pays');
$ville = (int)get('ville');
$cat = (int)get('categorie');
$mot = get('mot');
$tri = get('tri') === 'recent' ? 'recent' : 'az';

$total = $monumentModel->compterFiltres($pays, $ville, $cat, $mot);
$parPage = 8;
$nbPages = max(1, (int)(($total + $parPage - 1) / $parPage));
$page = min(max(1, (int)get('page')), $nbPages);
$monuments = $monumentModel->chercher($pays, $ville, $cat, $mot, $tri, ($page - 1) * $parPage, $parPage);

$listePays = (new Pays($cnx))->getTous();
$listeVilles = (new Ville($cnx))->getTous();
$listeCats = (new Categorie($cnx))->getTous();

$titrePage = 'Catalogue';
require 'views/catalogue.php';

<?php
// Contrôleur : galerie
require_once 'includes/config.php';
$images = (new Image($cnx))->getGalerie();
$titrePage = 'Galerie';
require 'views/galerie.php';

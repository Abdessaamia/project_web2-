<?php
require_once '../includes/auth.php';
$monumentModel = new Monument($cnx);
$messageModel = new Message($cnx);

$parCat = $monumentModel->statsParCategorie();
$parPays = $monumentModel->statsParPays();
$parVille = $monumentModel->statsParVille();
$nonLus = $messageModel->compterNonLus();
$derniers = $messageModel->getDerniers();

$titrePage = 'Tableau de bord';
require '../views/admin/dashboard.php';

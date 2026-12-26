<?php
session_start();

mysqli_report(MYSQLI_REPORT_OFF);

$cnx = mysqli_connect("localhost", "root", "", "patrimoine",3308);
if (!$cnx) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
mysqli_set_charset($cnx, "utf8mb4");

function e($texte)
{
    return htmlspecialchars((string)$texte);
}

function image_ou_defaut($chemin)
{
    if ($chemin) {
        return $chemin;
    }
    return 'images/default.jpg';
}

function get($nom)
{
    return isset($_GET[$nom]) ? trim($_GET[$nom]) : '';
}
function post($nom)
{
    return isset($_POST[$nom]) ? trim($_POST[$nom]) : '';
}

function retour($page, $message, $type = 'ok')
{
    $_SESSION['flash'] = ['texte' => $message, 'type' => $type];
    header('Location: ' . $page);
    exit;
}

require_once __DIR__ . '/../models/Modele.php';
require_once __DIR__ . '/../models/Monument.php';
require_once __DIR__ . '/../models/Image.php';
require_once __DIR__ . '/../models/Categorie.php';
require_once __DIR__ . '/../models/Pays.php';
require_once __DIR__ . '/../models/Ville.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/Utilisateur.php';

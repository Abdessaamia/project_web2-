<?php
// Configuration commune : session, connexion MySQLi et fonctions utiles
session_start();

// On teste nous-mêmes les retours (FALSE), comme dans le cours
mysqli_report(MYSQLI_REPORT_OFF);

$cnx = mysqli_connect("localhost", "root", "", "patrimoine");
if (!$cnx) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
mysqli_set_charset($cnx, "utf8mb4");

// Échappement de toute sortie HTML
function e($texte)
{
    return htmlspecialchars((string)$texte);
}

// Image principale d'un monument (ou image par défaut)
function image_ou_defaut($chemin)
{
    if ($chemin) {
        return $chemin;
    }
    return 'images/default.jpg';
}

// Valeurs nettoyées venant de $_GET / $_POST
function get($nom)
{
    return isset($_GET[$nom]) ? trim($_GET[$nom]) : '';
}
function post($nom)
{
    return isset($_POST[$nom]) ? trim($_POST[$nom]) : '';
}

// Message affiché après une redirection
function retour($page, $message, $type = 'ok')
{
    $_SESSION['flash'] = ['texte' => $message, 'type' => $type];
    header('Location: ' . $page);
    exit;
}

// Les modèles (la classe mère en premier)
require_once __DIR__ . '/../models/Modele.php';
require_once __DIR__ . '/../models/Monument.php';
require_once __DIR__ . '/../models/Image.php';
require_once __DIR__ . '/../models/Categorie.php';
require_once __DIR__ . '/../models/Pays.php';
require_once __DIR__ . '/../models/Ville.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/Utilisateur.php';

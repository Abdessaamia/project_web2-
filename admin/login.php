<?php
require_once '../includes/config.php';
$base = '../';
$erreur = '';
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}
if (isset($_POST['login'])) {
    $compte = (new Utilisateur($cnx))->verifier(post('login'), post('mdp'));
    if ($compte) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $compte['id'];
        $_SESSION['admin_login'] = $compte['login'];
        header('Location: dashboard.php');
        exit;
    }
    $erreur = "Identifiant ou mot de passe incorrect.";
}
$titrePage = 'Connexion';
require '../views/admin/login.php';

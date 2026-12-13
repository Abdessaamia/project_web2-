<?php
require_once '../includes/config.php';
$base = '../';
$erreur = '';
$utilisateurModel = new Utilisateur($cnx);

// Par sécurité, la page se bloque dès qu'un compte existe
if ($utilisateurModel->compter() > 0) {
    retour('login.php', "Un compte administrateur existe déjà.", 'erreur');
}
if (isset($_POST['login'])) {
    $login = post('login');
    $mdp = post('mdp');
    if (strlen($login) < 3 || strlen($mdp) < 8) {
        $erreur = "Identifiant : 3 caractères minimum. Mot de passe : 8 minimum.";
    } elseif ($utilisateurModel->ajouter($login, $mdp)) {
        retour('login.php', "Compte créé. Vous pouvez vous connecter.");
    } else {
        $erreur = "La création du compte a échoué.";
    }
}
$titrePage = 'Créer le compte';
require '../views/admin/creer_admin.php';

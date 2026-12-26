<?php
require_once '../includes/config.php';
$base = '../';
/* $base kanst3mloh bach nwslo les dessiers li kikono kharjin 3la dossier li khdamin 3lih
matalan kona f includes/footer.php odrna f src dyal script/script js wla css script.js le navigateur 
ghadi i9lb nfns dossier li hna fih ghir lien complet ghadi ikon project_web2/admin/script/script.js 
oscript normalement f dossier akhor f project_web2 min kandiro $base = '../' kiwli lien complet 
project_web2/script/script.js okanl9aw dossier js dyalna */
$erreur = '';
$utilisateurModel = new Utilisateur($cnx);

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

<?php
require_once '../includes/auth.php';
$paysModel = new Pays($cnx);

if (isset($_POST['id'])) {
    $id = (int)post('id');
    if (post('action') === 'supprimer') {
        $n = $paysModel->nbUtilisations($id);
        if ($n > 0) {
            retour('pays.php', "Suppression refusée : $n ville(s) appartiennent à ce pays.", 'erreur');
        }
        $ok = $paysModel->supprimer($id);
        retour('pays.php', $ok ? "Pays supprimé." : "La suppression a échoué.", $ok ? 'ok' : 'erreur');
    }
    $nom = post('nom');
    $code = strtoupper(post('code_iso'));
    if ($nom === '' || strlen($code) !== 2) {
        retour('pays.php', "Indiquez un nom et un code ISO de 2 lettres.", 'erreur');
    }
    $ok = $paysModel->enregistrer($id, $nom, $code);
    retour('pays.php', $ok ? "Pays enregistré." : "Ce nom ou ce code existe déjà.", $ok ? 'ok' : 'erreur');
}

$lignesForm = [['id' => 0, 'nom' => '', 'code_iso' => '']];
foreach ($paysModel->getTous() as $l) { $lignesForm[] = $l; }
$titrePage = 'Pays';
require '../views/admin/pays.php';

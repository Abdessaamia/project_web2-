<?php
require_once '../includes/auth.php';
$villeModel = new Ville($cnx);

if (isset($_POST['id'])) {
    $id = (int)post('id');
    if (post('action') === 'supprimer') {
        $n = $villeModel->nbUtilisations($id);
        if ($n > 0) {
            retour('villes.php', "Suppression refusée : $n monument(s) sont situés dans cette ville.", 'erreur');
        }
        $ok = $villeModel->supprimer($id);
        retour('villes.php', $ok ? "Ville supprimée." : "La suppression a échoué.", $ok ? 'ok' : 'erreur');
    }
    $nom = post('nom');
    $pays = (int)post('pays_id');
    if ($nom === '' || !$pays) {
        retour('villes.php', "Le nom et le pays sont obligatoires.", 'erreur');
    }
    $ok = $villeModel->enregistrer($id, $nom, post('description'), $pays);
    retour('villes.php', $ok ? "Ville enregistrée." : "Cette ville existe déjà dans ce pays.", $ok ? 'ok' : 'erreur');
}

$listePays = (new Pays($cnx))->getTous();
$lignesForm = [['id' => 0, 'nom' => '', 'description' => '', 'pays_id' => 0]];
foreach ($villeModel->getTous() as $l) { $lignesForm[] = $l; }
$titrePage = 'Villes';
require '../views/admin/villes.php';

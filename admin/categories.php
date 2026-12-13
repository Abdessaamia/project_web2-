<?php
require_once '../includes/auth.php';
$categorieModel = new Categorie($cnx);

if (isset($_POST['id'])) {
    $id = (int)post('id');
    if (post('action') === 'supprimer') {
        $n = $categorieModel->nbUtilisations($id);
        if ($n > 0) {
            retour('categories.php', "Suppression refusée : $n monument(s) utilisent cette catégorie.", 'erreur');
        }
        $ok = $categorieModel->supprimer($id);
        retour('categories.php', $ok ? "Catégorie supprimée." : "La suppression a échoué.", $ok ? 'ok' : 'erreur');
    }
    $nom = post('nom');
    if ($nom === '') {
        retour('categories.php', "Le nom est obligatoire.", 'erreur');
    }
    $ok = $categorieModel->enregistrer($id, $nom, post('description'));
    retour('categories.php', $ok ? "Catégorie enregistrée." : "Ce nom existe déjà.", $ok ? 'ok' : 'erreur');
}

// Première ligne vide : formulaire d'ajout
$lignesForm = [['id' => 0, 'nom' => '', 'description' => '']];
foreach ($categorieModel->getTous() as $l) { $lignesForm[] = $l; }
$titrePage = 'Catégories';
require '../views/admin/categories.php';

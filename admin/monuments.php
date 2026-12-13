<?php
require_once '../includes/auth.php';
$monumentModel = new Monument($cnx);
$imageModel = new Image($cnx);

if (isset($_POST['id'])) {
    $id = (int)post('id');
    if (post('action') === 'supprimer') {
        // Mémoriser les fichiers avant la suppression en cascade
        $fichiers = $imageModel->getParMonument($id);
        if (!$monumentModel->supprimer($id)) {
            retour('monuments.php', "La suppression a échoué.", 'erreur');
        }
        foreach ($fichiers as $f) {
            $imageModel->effacerFichier($f['chemin']);
        }
        retour('monuments.php', "Monument et images supprimés.");
    }
    $titre = post('titre');
    $desc = post('description');
    $cat = (int)post('categorie_id');
    $ville = (int)post('ville_id');
    if ($titre === '' || strlen($titre) > 150 || $desc === '' || !$cat || !$ville) {
        retour('monuments.php' . ($id ? "?id=$id" : ''), "Tous les champs sont obligatoires (titre : 150 caractères maximum).", 'erreur');
    }
    if ($id) {
        $ok = $monumentModel->modifier($id, $titre, $desc, $cat, $ville);
    } else {
        $ok = $monumentModel->ajouter($titre, $desc, $cat, $ville);
    }
    retour('monuments.php', $ok ? "Monument enregistré." : "L'enregistrement a échoué.", $ok ? 'ok' : 'erreur');
}

// Formulaire : vide (ajout) ou rempli (modification)
$m = ['id' => 0, 'titre' => '', 'description' => '', 'categorie_id' => 0, 'ville_id' => 0];
$id = (int)get('id');
if ($id) {
    $trouve = $monumentModel->getById($id);
    if ($trouve) { $m = $trouve; }
}
$cats = (new Categorie($cnx))->getTous();
$villes = (new Ville($cnx))->getTous();
$q = get('q');
$liste = $monumentModel->chercherParTitre($q);

$titrePage = 'Monuments';
require '../views/admin/monuments.php';

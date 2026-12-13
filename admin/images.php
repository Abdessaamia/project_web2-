<?php
require_once '../includes/auth.php';
$imageModel = new Image($cnx);

if (isset($_POST['monument_id'])) {
    $monument = (int)post('monument_id');
    $page = "images.php?monument=$monument";

    if (post('action') === 'supprimer') {
        $id = (int)post('id');
        $image = $imageModel->getById($id);
        if ($image && $imageModel->supprimer($id)) {
            $imageModel->effacerFichier($image['chemin']);
            retour($page, "Image supprimée.");
        }
        retour($page, "La suppression a échoué.", 'erreur');
    }

    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        retour($page, "Envoi impossible : choisissez une image de 2 Mo maximum.", 'erreur');
    }
    $fileName = $_FILES['photo']['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    if (!in_array($fileExtension, ['jpg', 'jpeg', 'png'])) {
        retour($page, "Extensions acceptées : jpg, jpeg, png.", 'erreur');
    }
    if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
        retour($page, "Image trop lourde : 2 Mo maximum.", 'erreur');
    }
    $nouveau = md5(time() . $fileName) . '.' . $fileExtension;
    if (!move_uploaded_file($_FILES['photo']['tmp_name'], '../images/' . $nouveau)) {
        retour($page, "Le fichier n'a pas pu être enregistré.", 'erreur');
    }
    $chemin = 'images/' . $nouveau;
    $legende = post('legende');
    if (!$imageModel->ajouter($chemin, $legende, $monument)) {
        unlink('../' . $chemin);
        retour($page, "L'enregistrement a échoué.", 'erreur');
    }
    retour($page, "Image ajoutée.");
}

$monument = (int)get('monument');
$monuments = (new Monument($cnx))->chercherParTitre('');
$images = $imageModel->getParMonument($monument);

$titrePage = 'Images';
require '../views/admin/images.php';

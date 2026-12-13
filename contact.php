<?php
// Contrôleur : formulaire de contact
require_once 'includes/config.php';
$erreurs = [];
$nom = $email = $sujet = $contenu = '';

if (isset($_POST['nom'])) {
    $nom = post('nom');
    $email = post('email');
    $sujet = post('sujet');
    $contenu = post('contenu');

    // Validation côté serveur
    if (strlen($nom) < 2 || strlen($nom) > 100) { $erreurs['nom'] = "Le nom doit contenir au moins 2 caractères."; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) { $erreurs['email'] = "L'adresse e-mail n'est pas valide."; }
    if (strlen($sujet) < 3 || strlen($sujet) > 150) { $erreurs['sujet'] = "Le sujet doit contenir au moins 3 caractères."; }
    if (strlen($contenu) < 10) { $erreurs['contenu'] = "Le message doit contenir au moins 10 caractères."; }

    if (!$erreurs) {
        $messageModel = new Message($cnx);
        if ($messageModel->ajouter($nom, $email, $sujet, $contenu)) {
            retour('contact.php', "Votre message a bien été envoyé.");
        }
        $erreurs['general'] = "L'enregistrement a échoué. Réessayez.";
    }
}
$titrePage = 'Contact';
require 'views/contact.php';

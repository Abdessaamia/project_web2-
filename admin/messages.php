<?php
require_once '../includes/auth.php';
$messageModel = new Message($cnx);

if (isset($_POST['id'])) {
    $id = (int)post('id');
    $action = post('action');
    if ($action === 'supprimer') {
        $ok = $messageModel->supprimer($id);
    } else {
        $ok = $messageModel->marquer($id, $action === 'lu' ? 1 : 0);
    }
    retour('messages.php', $ok ? "Message mis à jour." : "L'opération a échoué.", $ok ? 'ok' : 'erreur');
}

$id = (int)get('id');
$detail = $id ? $messageModel->getById($id) : null;
$liste = $messageModel->getTous();
$titrePage = 'Messages';
require '../views/admin/messages.php';

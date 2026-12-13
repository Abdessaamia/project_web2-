<?php
session_start();
// 1. Vider la session
$_SESSION = [];
// 2. Supprimer le cookie de session
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 42000, '/');
}
// 3. Détruire la session
session_destroy();
header('Location: login.php');
exit;

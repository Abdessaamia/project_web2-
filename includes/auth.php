<?php
// Inclus en haut de chaque page admin protégée
require_once __DIR__ . '/config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
$base = '../';

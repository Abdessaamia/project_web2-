<?php
if (!isset($base)) { $base = ''; }
if (!isset($titrePage)) { $titrePage = 'Patrimoine'; }
$admin = isset($_SESSION['admin_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titrePage) ?> | Patrimoine</title>
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body>
<header class="entete">
    <a class="logo" href="<?= $base ?>index.php"><span></span>Patrimoine <small>Maroc &amp; Afrique</small></a>
    <nav>
        <a href="<?= $base ?>index.php" class="<?= $titrePage === 'Accueil' ? 'actif' : '' ?>">Accueil</a>
        <a href="<?= $base ?>catalogue.php" class="<?= $titrePage === 'Catalogue' ? 'actif' : '' ?>">Catalogue</a>
        <a href="<?= $base ?>galerie.php" class="<?= $titrePage === 'Galerie' ? 'actif' : '' ?>">Galerie</a>
        <a href="<?= $base ?>contact.php" class="<?= $titrePage === 'Contact' ? 'actif' : '' ?>">Contact</a>
        <a href="<?= $base ?>admin/<?= $admin ? 'dashboard.php' : 'login.php' ?>"><?= $admin ? 'Administration' : 'Connexion' ?></a>
    </nav>
</header>
<?php if ($admin && $base === '../') : ?>
<nav class="menu-admin">
    <a href="dashboard.php">Tableau de bord</a>
    <a href="monuments.php">Monuments</a>
    <a href="images.php">Images</a>
    <a href="categories.php">Catégories</a>
    <a href="pays.php">Pays</a>
    <a href="villes.php">Villes</a>
    <a href="messages.php">Messages</a>
    <a href="logout.php">Déconnexion</a>
</nav>
<?php endif; ?>
<main>
<?php if (isset($_SESSION['flash'])) : ?>
    <p class="alerte <?= e($_SESSION['flash']['type']) ?>"><?= e($_SESSION['flash']['texte']) ?></p>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

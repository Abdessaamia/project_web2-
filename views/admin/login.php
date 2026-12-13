<?php require '../includes/header.php'; ?>
<h1>Connexion</h1>
<?php if ($erreur) : ?><p class="alerte erreur"><?= e($erreur) ?></p><?php endif; ?>
<form method="post" class="formulaire">
    <label>Identifiant <input type="text" name="login" required></label>
    <label>Mot de passe <input type="password" name="mdp" required></label>
    <button type="submit">Se connecter</button>
    <a href="creer_admin.php">Première installation : créer le compte</a>
</form>
<?php require '../includes/footer.php'; ?>

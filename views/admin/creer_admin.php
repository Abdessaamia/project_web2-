<?php require '../includes/header.php'; ?>
<h1>Créer le compte administrateur</h1>
<?php if ($erreur) : ?><p class="alerte erreur"><?= e($erreur) ?></p><?php endif; ?>
<form method="post" class="formulaire">
    <label>Identifiant <input type="text" name="login" required></label>
    <label>Mot de passe <input type="password" name="mdp" required minlength="8"></label>
    <button type="submit">Créer le compte</button>
</form>
<?php require '../includes/footer.php'; ?>

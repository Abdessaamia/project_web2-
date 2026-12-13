<?php require 'includes/header.php'; ?>
<h1>Contact</h1>
<?php if (isset($erreurs['general'])) : ?>
    <p class="alerte erreur"><?= e($erreurs['general']) ?></p>
<?php endif; ?>
<form method="post" action="contact.php" id="form-contact" class="formulaire" novalidate>
    <label>Nom <input type="text" name="nom" id="nom" value="<?= e($nom) ?>" maxlength="100">
    <span class="erreur-texte" id="err-nom"><?= isset($erreurs['nom']) ? e($erreurs['nom']) : '' ?></span></label>
    <label>E-mail <input type="email" name="email" id="email" value="<?= e($email) ?>" maxlength="150">
    <span class="erreur-texte" id="err-email"><?= isset($erreurs['email']) ? e($erreurs['email']) : '' ?></span></label>
    <label>Sujet <input type="text" name="sujet" id="sujet" value="<?= e($sujet) ?>" maxlength="150">
    <span class="erreur-texte" id="err-sujet"><?= isset($erreurs['sujet']) ? e($erreurs['sujet']) : '' ?></span></label>
    <label>Message <textarea name="contenu" id="contenu" rows="6"><?= e($contenu) ?></textarea>
    <small id="compteur">0 caractère(s), 10 minimum</small>
    <span class="erreur-texte" id="err-contenu"><?= isset($erreurs['contenu']) ? e($erreurs['contenu']) : '' ?></span></label>
    <button type="submit">Envoyer le message</button>
</form>
<?php require 'includes/footer.php'; ?>

<?php require '../includes/header.php'; ?>
<h1>Catégories</h1>
<?php foreach ($lignesForm as $c) : ?>
<div class="ligne">
    <form method="post">
        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
        <input type="text" name="nom" value="<?= e($c['nom']) ?>" placeholder="Nouvelle catégorie" maxlength="100" required>
        <input type="text" name="description" value="<?= e($c['description']) ?>" placeholder="Description">
        <button><?= $c['id'] ? 'Enregistrer' : 'Ajouter' ?></button>
    </form>
    <?php if ($c['id']) : ?>
    <form method="post" class="confirmer">
        <input type="hidden" name="action" value="supprimer">
        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
        <button class="danger">Supprimer</button>
    </form>
    <?php endif; ?>
</div>
<?php endforeach; ?>
<?php require '../includes/footer.php'; ?>

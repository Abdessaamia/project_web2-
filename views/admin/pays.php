<?php require '../includes/header.php'; ?>
<h1>Pays</h1>
<?php foreach ($lignesForm as $p) : ?>
<div class="ligne">
    <form method="post">
        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
        <input type="text" name="nom" value="<?= e($p['nom']) ?>" placeholder="Nouveau pays" maxlength="100" required>
        <input type="text" name="code_iso" value="<?= e($p['code_iso']) ?>" placeholder="Code ISO" maxlength="2" required>
        <button><?= $p['id'] ? 'Enregistrer' : 'Ajouter' ?></button>
    </form>
    <?php if ($p['id']) : ?>
    <form method="post" class="confirmer">
        <input type="hidden" name="action" value="supprimer">
        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
        <button class="danger">Supprimer</button>
    </form>
    <?php endif; ?>
</div>
<?php endforeach; ?>
<?php require '../includes/footer.php'; ?>

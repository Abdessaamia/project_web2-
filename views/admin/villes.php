<?php require '../includes/header.php'; ?>
<h1>Villes</h1>
<?php foreach ($lignesForm as $v) : ?>
<div class="ligne">
    <form method="post">
        <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
        <input type="text" name="nom" value="<?= e($v['nom']) ?>" placeholder="Nouvelle ville" maxlength="100" required>
        <select name="pays_id" required>
            <option value="">Pays</option>
            <?php foreach ($listePays as $p) : ?>
                <option value="<?= (int)$p['id'] ?>" <?= $p['id'] == $v['pays_id'] ? 'selected' : '' ?>><?= e($p['nom']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="description" value="<?= e($v['description']) ?>" placeholder="Description">
        <button><?= $v['id'] ? 'Enregistrer' : 'Ajouter' ?></button>
    </form>
    <?php if ($v['id']) : ?>
    <form method="post" class="confirmer">
        <input type="hidden" name="action" value="supprimer">
        <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
        <button class="danger">Supprimer</button>
    </form>
    <?php endif; ?>
</div>
<?php endforeach; ?>
<?php require '../includes/footer.php'; ?>

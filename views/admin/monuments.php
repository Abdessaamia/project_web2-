<?php require '../includes/header.php'; ?>
<h1>Monuments</h1>
<form method="post" action="monuments.php" class="formulaire">
    <h2><?= $m['id'] ? 'Modifier le monument' : 'Ajouter un monument' ?></h2>
    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
    <label>Titre <input type="text" name="titre" maxlength="150" required value="<?= e($m['titre']) ?>"></label>
    <label>Description <textarea name="description" rows="5" required><?= e($m['description']) ?></textarea></label>
    <label>Catégorie
        <select name="categorie_id" required>
            <option value="">Choisir</option>
            <?php foreach ($cats as $c) : ?>
                <option value="<?= (int)$c['id'] ?>" <?= $c['id'] == $m['categorie_id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Ville
        <select name="ville_id" required>
            <option value="">Choisir</option>
            <?php foreach ($villes as $v) : ?>
                <option value="<?= (int)$v['id'] ?>" <?= $v['id'] == $m['ville_id'] ? 'selected' : '' ?>><?= e($v['nom'] . ' (' . $v['pays'] . ')') ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Enregistrer le monument</button>
    <?php if ($m['id']) : ?><a href="monuments.php">Annuler</a><?php endif; ?>
</form>

<form method="get" action="monuments.php" class="filtres">
    <label>Rechercher un monument <input type="text" name="q" value="<?= e($q) ?>"></label>
    <button>Rechercher</button>
    <a href="monuments.php">Tout afficher</a>
</form>
<?php if (!$liste) : ?><p>Aucun monument ne correspond à cette recherche.</p><?php endif; ?>
<div class="defile"><table>
    <tr><th>Titre</th><th>Ville</th><th>Catégorie</th><th>Actions</th></tr>
    <?php foreach ($liste as $l) : ?>
    <tr>
        <td><?= e($l['titre']) ?></td><td><?= e($l['ville']) ?></td><td><?= e($l['categorie']) ?></td>
        <td class="actions">
            <a href="monuments.php?id=<?= (int)$l['id'] ?>">Modifier</a>
            <a href="images.php?monument=<?= (int)$l['id'] ?>">Images</a>
            <form method="post" class="confirmer">
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="id" value="<?= (int)$l['id'] ?>">
                <button class="danger">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table></div>
<?php require '../includes/footer.php'; ?>

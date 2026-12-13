<?php require '../includes/header.php'; ?>
<h1>Images des monuments</h1>
<form method="get" class="filtres">
    <label>Monument
        <select name="monument">
            <option value="0">Choisir un monument</option>
            <?php foreach ($monuments as $m) : ?>
                <option value="<?= (int)$m['id'] ?>" <?= $m['id'] == $monument ? 'selected' : '' ?>><?= e($m['titre']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button>Afficher</button>
</form>
<?php if ($monument) : ?>
<form method="post" enctype="multipart/form-data" class="formulaire">
    <input type="hidden" name="monument_id" value="<?= $monument ?>">
    <label>Image (jpg, jpeg, png, 2 Mo maximum) <input type="file" name="photo" accept=".jpg,.jpeg,.png" required></label>
    <label>Légende <input type="text" name="legende" maxlength="200"></label>
    <button>Ajouter l’image</button>
</form>
<div class="mosaique">
    <?php foreach ($images as $i) : ?>
    <figure>
        <img src="../<?= e($i['chemin']) ?>" alt="<?= e($i['legende']) ?>">
        <figcaption><?= e($i['legende']) ?></figcaption>
        <form method="post" class="confirmer">
            <input type="hidden" name="action" value="supprimer">
            <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
            <input type="hidden" name="monument_id" value="<?= $monument ?>">
            <button class="danger">Supprimer</button>
        </form>
    </figure>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php require '../includes/footer.php'; ?>

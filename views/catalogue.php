<?php require 'includes/header.php'; ?>
<h1>Catalogue des monuments</h1>

<form method="get" action="catalogue.php" class="filtres">
    <label>Pays
        <select name="pays" id="filtre-pays">
            <option value="0">Tous les pays</option>
            <?php foreach ($listePays as $p) : ?>
                <option value="<?= (int)$p['id'] ?>" <?= $pays == $p['id'] ? 'selected' : '' ?>><?= e($p['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Ville
        <select name="ville" id="filtre-ville">
            <option value="0">Toutes les villes</option>
            <?php foreach ($listeVilles as $v) : ?>
                <option value="<?= (int)$v['id'] ?>" class="pays-<?= (int)$v['pays_id'] ?>" <?= $ville == $v['id'] ? 'selected' : '' ?>><?= e($v['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Catégorie
        <select name="categorie">
            <option value="0">Toutes les catégories</option>
            <?php foreach ($listeCats as $c) : ?>
                <option value="<?= (int)$c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Mot-clé
        <input type="text" name="mot" value="<?= e($mot) ?>" placeholder="Titre ou description">
    </label>
    <label>Trier par
        <select name="tri">
            <option value="az">Titre (A à Z)</option>
            <option value="recent" <?= $tri === 'recent' ? 'selected' : '' ?>>Plus récents</option>
        </select>
    </label>
    <button type="submit">Filtrer</button>
    <a href="catalogue.php">Réinitialiser</a>
</form>

<p><?= $total ?> monument(s) trouvé(s)</p>
<div class="grille">
    <?php foreach ($monuments as $m) { require 'includes/carte.php'; } ?>
</div>
<?php if ($total == 0) : ?>
    <p>Aucun monument ne correspond. Élargissez les filtres ou réinitialisez-les.</p>
<?php endif; ?>

<?php if ($nbPages > 1) : ?>
<nav class="pagination">
    <?php for ($n = 1; $n <= $nbPages; $n++) : ?>
        <?php $lien = "catalogue.php?pays=$pays&ville=$ville&categorie=$cat&mot=" . urlencode($mot) . "&tri=$tri&page=$n"; ?>
        <a href="<?= e($lien) ?>" class="<?= $n == $page ? 'actif' : '' ?>"><?= $n ?></a>
    <?php endfor; ?>
</nav>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>

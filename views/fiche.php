<?php require 'includes/header.php'; ?>
<article class="fiche">
    <img class="principale" src="<?= e(image_ou_defaut($images ? $images[0]['chemin'] : '')) ?>" alt="<?= e($m['titre']) ?>">
    <div>
        <h1><?= e($m['titre']) ?></h1>
        <p><strong><?= e($m['ville']) ?>, <?= e($m['pays']) ?></strong></p>
        <p class="etiquette"><?= e($m['categorie']) ?></p>
        <p><?= nl2br(e($m['description'])) ?></p>
        <a href="catalogue.php">Retour au catalogue</a>
    </div>
</article>
<section>
    <h2>Galerie</h2>
    <div class="mosaique">
        <?php foreach ($images as $i) : ?>
            <figure>
                <img class="zoom" src="<?= e($i['chemin']) ?>" alt="<?= e($i['legende']) ?>">
                <figcaption><?= e($i['legende']) ?></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
    <?php if (!$images) : ?><p>Aucune image pour ce monument.</p><?php endif; ?>
</section>
<?php if ($similaires) : ?>
<section>
    <h2>Monuments similaires</h2>
    <div class="grille">
        <?php foreach ($similaires as $m) { require 'includes/carte.php'; } ?>
    </div>
</section>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>

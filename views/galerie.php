<?php require 'includes/header.php'; ?>
<h1>Galerie</h1>
<p>Cliquez sur une image pour l’agrandir. Échap pour fermer, flèches pour naviguer.</p>
<div class="mosaique">
    <?php foreach ($images as $i) : ?>
        <figure>
            <img class="zoom" src="<?= e($i['chemin']) ?>" alt="<?= e($i['legende']) ?>">
            <figcaption><?= e($i['legende']) ?><br><a href="fiche.php?id=<?= (int)$i['id'] ?>"><?= e($i['titre']) ?></a></figcaption>
        </figure>
    <?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>

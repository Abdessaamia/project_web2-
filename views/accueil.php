<?php require 'includes/header.php'; ?>
<section class="hero">
    <div>
        <h1>Des médinas du Maroc aux cités de l’Afrique</h1>
        <p>Découvrez les lieux, leur histoire et leurs images, des ksour de terre aux sites antiques.</p>
        <p class="actions">
            <a class="bouton or" href="catalogue.php">Parcourir le catalogue</a>
            <a class="bouton clair" href="galerie.php">Voir la galerie</a>
        </p>
    </div>
</section>
<ul class="chiffres">
    <li><strong><?= (int)$total['monuments'] ?></strong> monuments</li>
    <li><strong><?= (int)$total['villes'] ?></strong> villes</li>
    <li><strong><?= (int)$total['pays'] ?></strong> pays</li>
</ul>

<section>
    <h2>Explorer par catégorie</h2>
    <div class="categories">
        <?php foreach ($categories as $c) : ?>
            <a href="catalogue.php?categorie=<?= (int)$c['id'] ?>">
                <img src="<?= e(image_ou_defaut($c['img'])) ?>" alt="">
                <span><strong><?= e($c['nom']) ?></strong><?= (int)$c['n'] ?> monument(s)</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2>Derniers monuments ajoutés</h2>
    <div class="grille">
        <?php foreach ($derniers as $m) { require 'includes/carte.php'; } ?>
    </div>
</section>

<section>
    <h2>Aperçu de la galerie</h2>
    <div class="mosaique">
        <?php foreach ($apercu as $i) : ?>
            <a href="fiche.php?id=<?= (int)$i['monument_id'] ?>">
                <img src="<?= e($i['chemin']) ?>" alt="<?= e($i['legende']) ?>">
            </a>
        <?php endforeach; ?>
    </div>
    <p><a class="bouton" href="galerie.php">Voir toutes les images</a></p>
</section>
<?php require 'includes/footer.php'; ?>

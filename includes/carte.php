<article class="carte">
    <a href="fiche.php?id=<?= (int)$m['id'] ?>">
        <img src="<?= e(image_ou_defaut($m['img'])) ?>" alt="<?= e($m['titre']) ?>">
        <div>
            <p class="etiquette"><?= e($m['categorie']) ?></p>
            <h3><?= e($m['titre']) ?></h3>
            <p><?= e($m['ville']) ?>, <?= e($m['pays']) ?></p>
        </div>
    </a>
</article>

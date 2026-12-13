<?php require '../includes/header.php'; ?>
<h1>Tableau de bord</h1>
<?php if (isset($_SESSION['admin_login'])) : ?>
    <p>Connecté en tant que <strong><?= e($_SESSION['admin_login']) ?></strong></p>
<?php endif; ?>
<p class="alerte ok"><a href="messages.php"><?= $nonLus ?> message(s) non lu(s)</a></p>
<div class="stats">
<?php foreach (['Par catégorie' => $parCat, 'Par pays' => $parPays, 'Par ville' => $parVille] as $titre => $donnees) : ?>
    <section>
        <h2><?= e($titre) ?></h2>
        <table>
            <?php foreach ($donnees as $d) : ?>
                <tr><td><?= e($d['nom']) ?></td><td><?= (int)$d['n'] ?></td></tr>
            <?php endforeach; ?>
        </table>
    </section>
<?php endforeach; ?>
</div>
<section>
    <h2>Derniers messages</h2>
    <div class="defile"><table>
        <?php foreach ($derniers as $d) : ?>
            <tr>
                <td><?= e($d['nom']) ?></td>
                <td><a href="messages.php?id=<?= (int)$d['id'] ?>"><?= e($d['sujet']) ?></a></td>
                <td><?= e($d['date_envoi']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table></div>
    <?php if (!$derniers) : ?><p>Aucun message pour le moment.</p><?php endif; ?>
</section>
<?php require '../includes/footer.php'; ?>

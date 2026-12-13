<?php require '../includes/header.php'; ?>
<h1>Messages reçus</h1>
<?php if ($detail) : ?>
<article class="formulaire">
    <h2><?= e($detail['sujet']) ?></h2>
    <p><?= e($detail['nom']) ?> (<?= e($detail['email']) ?>), le <?= e($detail['date_envoi']) ?></p>
    <p><?= nl2br(e($detail['contenu'])) ?></p>
    <form method="post" class="actions">
        <input type="hidden" name="id" value="<?= (int)$detail['id'] ?>">
        <button name="action" value="<?= $detail['lu'] ? 'non_lu' : 'lu' ?>">Marquer comme <?= $detail['lu'] ? 'non lu' : 'lu' ?></button>
    </form>
    <form method="post" class="confirmer">
        <input type="hidden" name="id" value="<?= (int)$detail['id'] ?>">
        <input type="hidden" name="action" value="supprimer">
        <button class="danger">Supprimer</button>
    </form>
</article>
<?php endif; ?>
<div class="defile"><table>
    <tr><th>Expéditeur</th><th>Sujet</th><th>Date</th><th>État</th></tr>
    <?php foreach ($liste as $msg) : ?>
    <tr class="<?= $msg['lu'] ? '' : 'non-lu' ?>">
        <td><?= e($msg['nom']) ?></td>
        <td><a href="messages.php?id=<?= (int)$msg['id'] ?>"><?= e($msg['sujet']) ?></a></td>
        <td><?= e($msg['date_envoi']) ?></td>
        <td><?= $msg['lu'] ? 'Lu' : 'Non lu' ?></td>
    </tr>
    <?php endforeach; ?>
</table></div>
<?php if (!$liste) : ?><p>Aucun message pour le moment.</p><?php endif; ?>
<?php require '../includes/footer.php'; ?>

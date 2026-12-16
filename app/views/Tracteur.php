<?php

/** Variables attendues : $items (liste des tracteurs) */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tracteurs</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php require __DIR__ . '/Layout.php'; ?>

<main>
<h1>Liste des tracteurs</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Recette minimum</th>
    </tr>

    <?php foreach ($items as $t): ?>
    <tr>
        <td><?= h($t['idTracteur']) ?></td>
        <td><?= h($t['nom']) ?></td>
        <td><?= ar($t['recetteMinimum']) ?></td>
    </tr>
    <?php endforeach; ?>

    <?php if (!$items): ?>
    <tr><td colspan="3">Aucun tracteur enregistré.</td></tr>
    <?php endif; ?>
</table>

</main>

</body>
</html>

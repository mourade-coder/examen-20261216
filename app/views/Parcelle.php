<?php

/** Variables attendues : $items (liste des parcelles) */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Parcelles</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php require __DIR__ . '/Layout.php'; ?>

<main>
<h1>Liste des parcelles</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Client</th>
        <th>Surface</th>
    </tr>

    <?php foreach ($items as $p): ?>
    <tr>
        <td><?= h($p['idParcelle']) ?></td>
        <td><?= h($p['nom']) ?></td>
        <td><?= h($p['client']) ?></td>
        <td><?= h($p['hectares']) ?> ha</td>
    </tr>
    <?php endforeach; ?>

    <?php if (!$items): ?>
    <tr><td colspan="4">Aucune parcelle enregistrée.</td></tr>
    <?php endif; ?>
</table>

</main>

</body>
</html>

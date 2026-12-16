<?php

/** Variables attendues : $items (historique des pannes) */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Pannes</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php require __DIR__ . '/Layout.php'; ?>

<main>
<h1>Historique des pannes</h1>

<table>
    <tr>
        <th>Tracteur</th>
        <th>Date début</th>
        <th>Date fin</th>
        <th>Description</th>
    </tr>

    <?php foreach ($items as $p): ?>
    <tr>
        <td><?= h($p['tracteur']) ?></td>
        <td><?= h($p['dateDebut']) ?></td>
        <td><?= $p['dateFin'] ? h($p['dateFin']) : 'En cours' ?></td>
        <td><?= h($p['description']) ?></td>
    </tr>
    <?php endforeach; ?>

    <?php if (!$items): ?>
    <tr><td colspan="4">Aucune panne enregistrée.</td></tr>
    <?php endif; ?>
</table>

</main>

</body>
</html>

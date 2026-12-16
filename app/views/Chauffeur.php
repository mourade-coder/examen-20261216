<?php

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chauffeurs</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php require __DIR__ . '/Layout.php'; ?>

<main>
<h1>Liste des chauffeurs</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
    </tr>

    <?php foreach ($items as $c): ?>
    <tr>
        <td><?= h($c['idChauffeur']) ?></td>
        <td><?= h($c['nom']) ?></td>
    </tr>
    <?php endforeach; ?>

    <?php if (!$items): ?>
    <tr><td colspan="2">Aucun chauffeur enregistré.</td></tr>
    <?php endif; ?>
</table>

</main>

</body>
</html>

<?php

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Activités</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php require __DIR__ . '/Layout.php'; ?>

<main>
<h1>Activités journalières</h1>

<form method="GET" action="/activite">
    <label>Choisir une date</label>
    <input type="date" name="date" value="<?= h($date) ?>">
    <button>Rechercher</button>
</form>

<table>
    <tr>
        <th>Tracteur</th>
        <th>Chauffeur</th>
        <th>Hectares</th>
        <th>Recette</th>
        <th>Gasoil</th>
        <th>Bénéfice</th>
    </tr>

    <?php foreach ($items as $i): ?>
    <tr>
        <td><?= h($i['tracteur']) ?></td>
        <td><?= h($i['chauffeur']) ?></td>
        <td><?= h($i['hectares']) ?> ha</td>
        <td><?= ar($i['recette']) ?></td>
        <td><?= ar($i['gasoil']) ?></td>
        <td><?= ar($i['benefice']) ?></td>
    </tr>
    <?php endforeach; ?>

    <?php if (!$items): ?>
    <tr><td colspan="6">Aucune activité ce jour.</td></tr>
    <?php endif; ?>
</table>

<h2>Bénéfices par tracteur</h2>

<table>
    <tr>
        <th>Tracteur</th>
        <th>Bénéfice</th>
    </tr>

    <?php foreach ($benefices as $b): ?>
    <tr>
        <td><?= h($b['tracteur']) ?></td>
        <td><?= ar($b['benefice']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Bénéfices par jour</h2>

<table>
    <tr>
        <th>Date</th>
        <th>Bénéfice</th>
    </tr>

    <?php foreach ($jours as $j): ?>
    <tr>
        <td><?= h($j['dateJour']) ?></td>
        <td><?= ar($j['benefice']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</main>

</body>
</html>

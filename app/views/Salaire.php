<?php

/** Variables attendues : $date, $items, $taux (peut être false), $erreur */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Salaires</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php require __DIR__ . '/Layout.php'; ?>

<main>
<h1>Salaires journaliers</h1>

<form method="GET" action="/salaire">
    <label>Date</label>
    <input type="date" name="date" value="<?= h($date) ?>">
    <button>Afficher</button>
</form>

<?php if (!$taux): ?>
    <p class="erreur">Aucun taux de salaire défini à cette date. Ajoutez-en un ci-dessous.</p>
<?php endif; ?>

<table>
    <tr>
        <th>Chauffeur</th>
        <th>Tracteur</th>
        <th>Recette</th>
        <th>Minimum</th>
        <th>Salaire</th>
    </tr>

    <?php foreach ($items as $s): ?>
    <tr>
        <td><?= h($s['chauffeur']) ?></td>
        <td><?= h($s['tracteur']) ?></td>
        <td><?= ar($s['recette']) ?></td>
        <td><?= ar($s['recetteMinimum']) ?></td>
        <td><?= ar($s['salaire']) ?></td>
    </tr>
    <?php endforeach; ?>

    <?php if (!$items): ?>
    <tr><td colspan="5">Aucun salaire à afficher.</td></tr>
    <?php endif; ?>
</table>

<h2>Modifier les pourcentages</h2>

<?php if (!empty($erreur)): ?>
    <p class="erreur"><?= h($erreur) ?></p>
<?php endif; ?>

<form method="POST" action="/salaire?date=<?= h($date) ?>">

    <label>Taux inférieur (%)</label>
    <input type="number" name="tauxBas"
           min="0" max="100" step="0.01"
           value="<?= $taux ? h(round($taux['tauxBas'] * 100, 2)) : '' ?>" required>

    <label>Taux supérieur (%)</label>
    <input type="number" name="tauxHaut"
           min="0" max="100" step="0.01"
           value="<?= $taux ? h(round($taux['tauxHaut'] * 100, 2)) : '' ?>" required>

    <label>Date d'effet</label>
    <input type="date" name="dateEffet" required>

    <button type="submit">Modifier les taux</button>

</form>

</main>

</body>
</html>

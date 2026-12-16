<?php

/** Variables attendues : $tracteurs, $chauffeurs, $parcelles, $erreur, $old */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Interventions</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php require __DIR__ . '/Layout.php'; ?>

<main>
<h1>Nouvelle intervention</h1>

<?php if (!empty($erreur)): ?>
    <p class="erreur"><?= h($erreur) ?></p>
<?php endif; ?>

<form method="POST" action="/intervention">

    <label>Tracteur</label>
    <select name="idTracteur" required>
        <?php foreach ($tracteurs as $t): ?>
            <option value="<?= h($t['idTracteur']) ?>"
                <?= (($old['idTracteur'] ?? '') == $t['idTracteur']) ? 'selected' : '' ?>>
                <?= h($t['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Chauffeur</label>
    <select name="idChauffeur" required>
        <?php foreach ($chauffeurs as $c): ?>
            <option value="<?= h($c['idChauffeur']) ?>"
                <?= (($old['idChauffeur'] ?? '') == $c['idChauffeur']) ? 'selected' : '' ?>>
                <?= h($c['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Parcelle</label>
    <select name="idParcelle" required>
        <?php foreach ($parcelles as $p): ?>
            <option value="<?= h($p['idParcelle']) ?>"
                <?= (($old['idParcelle'] ?? '') == $p['idParcelle']) ? 'selected' : '' ?>>
                <?= h($p['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Date et heure de début</label>
    <input type="datetime-local" name="dateDebut" value="<?= h($old['dateDebut'] ?? '') ?>" required>

    <label>Date et heure de fin</label>
    <input type="datetime-local" name="dateFin" value="<?= h($old['dateFin'] ?? '') ?>" required>

    <label>Recette (Ar)</label>
    <input type="number" name="recette" min="0" step="any" value="<?= h($old['recette'] ?? '') ?>" required>

    <label>Gasoil (Ar)</label>
    <input type="number" name="gasoil" min="0" step="any" value="<?= h($old['gasoil'] ?? '') ?>" required>

    <button type="submit">Enregistrer</button>

</form>

</main>

</body>
</html>

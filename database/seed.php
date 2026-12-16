<?php
// Données d'exemple. Usage : php database/seed.php
// Ne fait rien si la table Tracteur contient déjà des lignes.

$db = require __DIR__ . '/init.php';

if ($db->query("SELECT COUNT(*) FROM Tracteur")->fetchColumn() > 0) {
    echo "Base déjà remplie, rien à faire.\n";
    exit;
}

$db->exec("INSERT INTO Tracteur (nom, recetteMinimum) VALUES
    ('Tracteur A', 200000), ('Tracteur B', 300000)");
$db->exec("INSERT INTO Chauffeur (nom) VALUES ('Rakoto'), ('Rabe'), ('Soa')");
$db->exec("INSERT INTO Parcelle (nom, hectares, client) VALUES
    ('Parcelle Nord', 2.5, 'Client 1'), ('Parcelle Sud', 4, 'Client 2')");
// Exemple de taux : 10 % sous le minimum, 15 % au-dessus (modifiable depuis /salaire)
$db->exec("INSERT INTO TauxSalaire (dateEffet, tauxBas, tauxHaut) VALUES ('2000-01-01', 0.10, 0.15)");

echo "Données d'exemple insérées.\n";

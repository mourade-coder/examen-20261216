
<?php

$db = new PDO('sqlite:' . __DIR__ . '/app.sqlite');

$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');

$db->exec("
CREATE TABLE IF NOT EXISTS Tracteur (
    idTracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    recetteMinimum REAL NOT NULL
)");

$db->exec("
CREATE TABLE IF NOT EXISTS Chauffeur (
    idChauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)");

$db->exec("
CREATE TABLE IF NOT EXISTS Parcelle (
    idParcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    hectares REAL NOT NULL,
    client TEXT NOT NULL
)");

$db->exec("
CREATE TABLE IF NOT EXISTS AffectationJour (
    idAffectation INTEGER PRIMARY KEY AUTOINCREMENT,
    dateJour TEXT NOT NULL,
    idTracteur INTEGER NOT NULL,
    idChauffeur INTEGER NOT NULL,
    UNIQUE(dateJour, idTracteur),
    UNIQUE(dateJour, idChauffeur),
    FOREIGN KEY(idTracteur) REFERENCES Tracteur(idTracteur),
    FOREIGN KEY(idChauffeur) REFERENCES Chauffeur(idChauffeur)
)");

$db->exec("
CREATE TABLE IF NOT EXISTS Intervention (
    idIntervention INTEGER PRIMARY KEY AUTOINCREMENT,
    idAffectation INTEGER NOT NULL,
    idParcelle INTEGER NOT NULL,
    dateDebut TEXT NOT NULL,
    dateFin TEXT NOT NULL,
    recette REAL NOT NULL,
    gasoil REAL NOT NULL,
    FOREIGN KEY(idAffectation) REFERENCES AffectationJour(idAffectation),
    FOREIGN KEY(idParcelle) REFERENCES Parcelle(idParcelle)
)");

$db->exec("
CREATE TABLE IF NOT EXISTS Panne (
    idPanne INTEGER PRIMARY KEY AUTOINCREMENT,
    idTracteur INTEGER NOT NULL,
    dateDebut TEXT NOT NULL,
    dateFin TEXT,
    description TEXT NOT NULL,
    FOREIGN KEY(idTracteur) REFERENCES Tracteur(idTracteur)
)");

$db->exec("
CREATE TABLE IF NOT EXISTS TauxSalaire (
    idTaux INTEGER PRIMARY KEY AUTOINCREMENT,
    dateEffet TEXT NOT NULL,
    tauxBas REAL NOT NULL,
    tauxHaut REAL NOT NULL
)");

return $db;

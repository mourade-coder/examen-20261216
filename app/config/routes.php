<?php

require_once __DIR__ . '/../Controllers/ActiviteController.php';
require_once __DIR__ . '/../Controllers/InterventionController.php';
require_once __DIR__ . '/../Controllers/SalaireController.php';
require_once __DIR__ . '/../Controllers/ReferenceController.php';

$activite     = new ActiviteController();
$intervention = new InterventionController();
$salaire      = new SalaireController();
$reference    = new ReferenceController();

Flight::route('GET /', function () {
    Flight::redirect('/activite');
});

Flight::route('GET /activite', [$activite, 'index']);

Flight::route('GET /intervention', [$intervention, 'form']);
Flight::route('POST /intervention', [$intervention, 'enregistrer']);

Flight::route('GET /salaire', [$salaire, 'index']);
Flight::route('POST /salaire', [$salaire, 'modifier']);

Flight::route('GET /tracteurs', [$reference, 'tracteurs']);
Flight::route('GET /chauffeurs', [$reference, 'chauffeurs']);
Flight::route('GET /parcelles', [$reference, 'parcelles']);
Flight::route('GET /pannes', [$reference, 'pannes']);

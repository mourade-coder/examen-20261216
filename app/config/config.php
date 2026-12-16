<?php

require_once __DIR__ . '/../helpers.php';

$db = require __DIR__ . '/../../database/init.php';

Flight::set('db', $db);
Flight::set('flight.views.path', __DIR__ . '/../views');

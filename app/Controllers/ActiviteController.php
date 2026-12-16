<?php

require_once __DIR__ . '/../Models/ActiviteModel.php';

class ActiviteController
{
    public function index()
    {
        $date = dateOuAujourdhui(Flight::request()->query->date);

        $model = new ActiviteModel(Flight::get('db'));

        Flight::render('Activite', [
            'date' => $date,
            'items' => $model->parJour($date),
            'benefices' => $model->beneficesParTracteur(),
            'jours' => $model->beneficesParJour()
        ]);
    }
}

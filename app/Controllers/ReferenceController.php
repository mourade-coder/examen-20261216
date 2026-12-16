<?php

require_once __DIR__ . '/../Models/ReferenceModel.php';

class ReferenceController
{
    private function model()
    {
        return new ReferenceModel(Flight::get('db'));
    }

    public function tracteurs()
    {
        Flight::render('Tracteur', ['items' => $this->model()->tracteurs()]);
    }

    public function chauffeurs()
    {
        Flight::render('Chauffeur', ['items' => $this->model()->chauffeurs()]);
    }

    public function parcelles()
    {
        Flight::render('Parcelle', ['items' => $this->model()->parcelles()]);
    }

    public function pannes()
    {
        Flight::render('Panne', ['items' => $this->model()->pannes()]);
    }
}

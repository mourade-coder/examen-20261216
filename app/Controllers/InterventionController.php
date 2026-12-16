<?php

require_once __DIR__ . '/../Models/InterventionModel.php';

class InterventionController
{
    public function form($erreur = null, $old = [])
    {
        $model = new InterventionModel(Flight::get('db'));

        Flight::render('Intervention', [
            'tracteurs' => $model->tracteurs(),
            'chauffeurs' => $model->chauffeurs(),
            'parcelles' => $model->parcelles(),
            'erreur' => $erreur,
            'old' => $old
        ]);
    }

    public function enregistrer()
    {
        $data = Flight::request()->data->getData();

        try {
            $model = new InterventionModel(Flight::get('db'));
            $model->ajouter($data);

            $date = substr((string) ($data['dateDebut'] ?? ''), 0, 10);
            Flight::redirect('/activite?date=' . urlencode($date));
            return;

        } catch (Throwable $e) {
            Flight::response()->status(400);
            $this->form($e->getMessage(), $data);
        }
    }
}

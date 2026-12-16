<?php

require_once __DIR__ . '/../Models/SalaireModel.php';

class SalaireController
{
    public function index($erreur = null, $dateForcee = null)
    {
        $date = $dateForcee ?: dateOuAujourdhui(Flight::request()->query->date);

        $model = new SalaireModel(Flight::get('db'));

        Flight::render('Salaire', [
            'items' => $model->salairesParJour($date),
            'taux' => $model->tauxActuels($date),
            'date' => $date,
            'erreur' => $erreur
        ]);
    }

    public function modifier()
    {
        $data = Flight::request()->data;
        $dateEffet = (string) $data->dateEffet;

        try {
            if (!is_numeric($data->tauxBas) || !is_numeric($data->tauxHaut)) {
                throw new Exception("Les taux doivent être des nombres.");
            }

            $bas = (float) $data->tauxBas / 100;
            $haut = (float) $data->tauxHaut / 100;

            $model = new SalaireModel(Flight::get('db'));
            $model->modifierTaux($bas, $haut, $dateEffet);

            Flight::redirect('/salaire?date=' . urlencode($dateEffet));
            return;

        } catch (Throwable $e) {
            Flight::response()->status(400);
            $this->index($e->getMessage(), dateOuAujourdhui(Flight::request()->query->date));
        }
    }
}

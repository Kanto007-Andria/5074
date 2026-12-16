<?php
namespace App\Controllers;

use App\Models\CooperativeModel;
use Flight;

class Cooperative
{
    public function index(): void
    {        $model = new CooperativeModel(Flight::db());
        Flight::render('cooperative', [
            'listeParJour'        => $model->getListeParJour(),
            'beneficeParTracteur' => $model->getBeneficeParTracteur(),
            'beneficeParJour'     => $model->getBeneficeParJour()
        ]);
        

    }
        // Afficher les tracteurs disponibles
    public function disponibilite(): void
    {
        $model = new CooperativeModel(Flight::db());

        $date = $_GET['date'] ?? date('Y-m-d');

        Flight::render('disponibilite', [
            'date' => $date,
            'tracteurs' => $model->getTracteursDisponibles($date)
        ]);
    }

    // Afficher les salaires
public function salaires(): void
{
    $model = new CooperativeModel(Flight::db());

    Flight::render('salaire', [
        'salaires' => $model->getSalaireJournalier(),
        'tracteurs' => $model->getTracteurs()
    ]);
}

    // Modifier les pourcentages
    public function modifierPourcentages(): void
    {
        $model = new CooperativeModel(Flight::db());

        $date = $_POST['date_application'];
        $bas = $_POST['pourcentage_bas'];
        $haut = $_POST['pourcentage_haut'];

        $model->modifierPourcentages($date, $bas, $haut);

        header('Location: /salaires');
        exit;
    }

    // Modifier la recette minimum
    public function modifierRecetteMinimum(): void
    {
        $model = new CooperativeModel(Flight::db());

        $id = $_POST['id_tracteur'];
        $montant = $_POST['recette_minimum'];

        $model->modifierRecetteMinimum($id, $montant);

        header('Location: /salaires');
        exit;
    }
}


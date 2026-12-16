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



    public function ajouter() {
        $model = new CooperativeModel(Flight::db());

        $tracteurs = $model->getTracteurs();
        $chauffeurs = $model->getChauffeurs();
        $parcelles = $model->getParcelles();

        Flight::render('ajouter_intervention', [
            'tracteurs' => $tracteurs,
            'chauffeurs' => $chauffeurs,
            'parcelles' => $parcelles
        ]);
    }

    public function inserer_intervention() {
        $id_tracteur = $_GET['id_tracteur'];
        $id_chauffeur = $_GET['id_chauffeur'];
        $id_parcelle = $_GET['id_parcelle'];
        $debut = $_GET['debut'];
        $fin = $_GET['fin'];
        $recette = $_GET['recette'];
        $gasoil = $_GET['gasoil'];

        $model = new CooperativeModel(Flight::db());
        $model->inserer($id_tracteur, $id_chauffeur, $id_parcelle, $debut, $fin, $recette, $gasoil);

        Flight::redirect('/');
    }
    public function liste_jour() {
        $model = new CooperativeModel(Flight::db());

        $date = $_GET['date'] ?? '';
        $liste = $model->getListeParDate($date);

        Flight::render('liste_jour', [
            'liste' => $liste,
            'date'  => $date
        ]);
    }
    public function salaire_chauffeur() {
        $model = new CooperativeModel(Flight::db());

        $salaires = $model->getSalaireJournalier();

        Flight::render('salaire_chauffeur', [
            'salaires' => $salaires
        ]);
    }


        public function stats() {
        $model = new CooperativeModel(Flight::db());

        $rentables = $model->getInterventionsPlusRentables();
        $pannes = $model->getTauxPannesParMois();

        Flight::render('stats', [
            'rentables' => $rentables,
            'pannes'    => $pannes
        ]);
    }



    

}


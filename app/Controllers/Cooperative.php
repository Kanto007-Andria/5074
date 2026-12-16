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
}

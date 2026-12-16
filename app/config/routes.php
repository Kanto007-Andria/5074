<?php
use App\Controllers\Cooperative;

Flight::route('GET /', [Cooperative::class, 'index']);
Flight::route('GET /Aceuil', [Cooperative::class, 'index']);

// Disponibilité des tracteurs
Flight::route('GET /disponibilite', [
    Cooperative::class,
    'disponibilite'
]);

// Salaires des chauffeurs
Flight::route('GET /salaires', [
    Cooperative::class,
    'salaires'
]);

// Modifier les pourcentages
Flight::route('POST /modifier-pourcentages', [
    Cooperative::class,
    'modifierPourcentages'
]);

// Modifier la recette minimum
Flight::route('POST /modifier-recette-minimum', [
    Cooperative::class,
    'modifierRecetteMinimum'
]);

Flight::route('GET /ajouter', [Cooperative::class, 'ajouter']);
Flight::route('GET /inserer_intervention', [Cooperative::class, 'inserer_intervention']);


Flight::route('GET /liste_jour', [Cooperative::class, 'liste_jour']);


Flight::route('GET /salaire_chauffeur', [Cooperative::class, 'salaire_chauffeur']);

Flight::route('GET /stats', [Cooperative::class, 'stats']);

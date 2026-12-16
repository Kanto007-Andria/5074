<?php
// Exécuter : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

// Suppression dans l'ordre inverse des clés étrangères
$pdo->exec('DROP TABLE IF EXISTS intervention');
$pdo->exec('DROP TABLE IF EXISTS affectation');
$pdo->exec('DROP TABLE IF EXISTS parcelle');
$pdo->exec('DROP TABLE IF EXISTS chauffeur');
$pdo->exec('DROP TABLE IF EXISTS tracteur');

// 1. Table des tracteurs
$pdo->exec('CREATE TABLE tracteur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT NOT NULL UNIQUE,
    modele TEXT NOT NULL
)');

// 2. Table des chauffeurs
$pdo->exec('CREATE TABLE chauffeur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    telephone TEXT NOT NULL
)');

// 3. Table des parcelles (connues à l\'avance avec leur surface en hectares)
$pdo->exec('CREATE TABLE parcelle (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    client TEXT NOT NULL,
    surface_ha REAL NOT NULL
)');

// 4. Table des affectations journalières (1 chauffeur + 1 tracteur par jour)
$pdo->exec('CREATE TABLE affectation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_jour DATE NOT NULL,
    id_tracteur INTEGER NOT NULL,
    id_chauffeur INTEGER NOT NULL,
    UNIQUE(date_jour, id_tracteur),
    UNIQUE(date_jour, id_chauffeur),
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id),
    FOREIGN KEY (id_chauffeur) REFERENCES chauffeur(id)
)');

// 5. Table des interventions (début, fin, recette, gasoil)
$pdo->exec('CREATE TABLE intervention (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_affectation INTEGER NOT NULL,
    id_parcelle INTEGER NOT NULL,
    date_heure_debut DATETIME NOT NULL,
    date_heure_fin DATETIME NOT NULL,
    montant_recette REAL NOT NULL,
    montant_gasoil REAL NOT NULL,
    FOREIGN KEY (id_affectation) REFERENCES affectation(id),
    FOREIGN KEY (id_parcelle) REFERENCES parcelle(id)
)');

// --- INSERTION DES DONNÉES DE TEST ---

$stTracteur = $pdo->prepare('INSERT INTO tracteur (immatriculation, modele) VALUES (?, ?)');
foreach ([
    ['4812 TAD', 'Massey Ferguson 240'],
    ['7390 TAE', 'John Deere 5050D'],
    ['1904 TAF', 'New Holland TT75'],
] as $row) {
    $stTracteur->execute($row);
}

$stChauffeur = $pdo->prepare('INSERT INTO chauffeur (nom, telephone) VALUES (?, ?)');
foreach ([
    ['Rakotomalala Jean', '034 12 458 90'],
    ['Randrianarisoa Hery', '033 89 102 44'],
    ['Rasoanaivo Mamy', '032 45 771 18'],
] as $row) {
    $stChauffeur->execute($row);
}

$stParcelle = $pdo->prepare('INSERT INTO parcelle (nom, client, surface_ha) VALUES (?, ?, ?)');
foreach ([
    ['Parcelle Antanety', 'Ravelo', 2.5],
    ['Parcelle Vinaninkarena', 'Razanadrakoto', 3.0],
    ['Parcelle Andranomanelatra', 'Andriamanjato', 4.2],
    ['Parcelle Ambohimena', 'Razafindrabe', 5.0],
    ['Parcelle Betafo', 'Rabemananjara', 3.5],
] as $row) {
    $stParcelle->execute($row);
}

$stAffectation = $pdo->prepare('INSERT INTO affectation (date_jour, id_tracteur, id_chauffeur) VALUES (?, ?, ?)');
foreach ([
    ['2026-12-15', 1, 1], // Jean sur Massey Ferguson
    ['2026-12-15', 2, 2], // Hery sur John Deere
    ['2026-12-16', 2, 1], // Jean sur John Deere le lendemain
    ['2026-12-16', 3, 3], // Mamy sur New Holland
] as $row) {
    $stAffectation->execute($row);
}

$stIntervention = $pdo->prepare('INSERT INTO intervention (id_affectation, id_parcelle, date_heure_debut, date_heure_fin, montant_recette, montant_gasoil) VALUES (?, ?, ?, ?, ?, ?)');
foreach ([
    [1, 1, '2026-12-15 07:30:00', '2026-12-15 11:00:00', 160000, 38000],
    [1, 2, '2026-12-15 13:00:00', '2026-12-15 17:00:00', 180000, 42000],
    [2, 3, '2026-12-15 08:00:00', '2026-12-15 13:30:00', 275000, 65000],
    [3, 4, '2026-12-16 07:00:00', '2026-12-16 14:00:00', 330000, 78000],
    [4, 5, '2026-12-16 08:30:00', '2026-12-16 13:00:00', 225000, 52000],
] as $row) {
    $stIntervention->execute($row);
}

echo "Base creee : database/app.sqlite\n";

<?php
namespace App\Models;

use PDO;

/** Accès aux données de la coopérative : tout le SQL est ici. */
class CooperativeModel
{
   private PDO $db;

public function __construct(PDO $db)
{
    $this->db = $db;
}

    public function getListeParJour(): array
    {
        $sql = 'SELECT 
                    a.date_jour,
                    t.immatriculation,
                    t.modele,
                    c.nom AS chauffeur,
                    COALESCE(SUM(p.surface_ha), 0) AS hectares_travailles,
                    COALESCE(SUM(i.montant_recette), 0) AS montant_recette,
                    COALESCE(SUM(i.montant_gasoil), 0) AS montant_gasoil
                FROM affectation a
                JOIN tracteur t ON a.id_tracteur = t.id
                JOIN chauffeur c ON a.id_chauffeur = c.id
                LEFT JOIN intervention i ON i.id_affectation = a.id
                LEFT JOIN parcelle p ON i.id_parcelle = p.id
                GROUP BY a.id
                ORDER BY a.date_jour DESC, t.immatriculation ASC';

        return $this->db->query($sql)->fetchAll();
    }



    public function getBeneficeParTracteur(): array
    {
        $sql = 'SELECT 
                    t.immatriculation,
                    t.modele,
                    COALESCE(SUM(i.montant_recette - i.montant_gasoil), 0) AS benefice
                FROM tracteur t
                LEFT JOIN affectation a ON t.id = a.id_tracteur
                LEFT JOIN intervention i ON a.id = i.id_affectation
                GROUP BY t.id
                ORDER BY benefice DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function getBeneficeParJour(): array
    {
        $sql = 'SELECT 
                    a.date_jour,
                    COALESCE(SUM(i.montant_recette - i.montant_gasoil), 0) AS benefice
                FROM affectation a
                LEFT JOIN intervention i ON a.id = i.id_affectation
                GROUP BY a.date_jour
                ORDER BY a.date_jour DESC';
        return $this->db->query($sql)->fetchAll();
    }
    // Liste des tracteurs disponibles selon une date
public function getTracteursDisponibles($date): array
{
    $sql = 'SELECT
                t.id,
                t.immatriculation,
                t.modele
            FROM tracteur t
            WHERE NOT EXISTS (
                SELECT 1
                FROM panne p
                WHERE p.id_tracteur = t.id
                AND DATE(p.date_debut) <= DATE(?)
                AND DATE(p.date_fin) >= DATE(?)
            )
            ORDER BY t.immatriculation';

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$date, $date]);

    return $stmt->fetchAll();
}

// Liste des salaires journaliers

// Liste de tous les tracteurs
public function getTracteurs(): array
{
    $sql = 'SELECT * FROM tracteur ORDER BY immatriculation';

    return $this->db->query($sql)->fetchAll();
}
// Liste des salaires journaliers
public function getSalaireJournalier(): array
{
    $sql = 'SELECT
                a.date_jour,
                c.nom AS chauffeur,
                t.immatriculation,
                SUM(i.montant_recette) AS recette_journaliere,
                t.recette_minimum,

                CASE
                    WHEN SUM(i.montant_recette) >= t.recette_minimum
                    THEN ps.pourcentage_haut
                    ELSE ps.pourcentage_bas
                END AS pourcentage_applique,

                ROUND(
                    SUM(i.montant_recette) *
                    CASE
                        WHEN SUM(i.montant_recette) >= t.recette_minimum
                        THEN ps.pourcentage_haut
                        ELSE ps.pourcentage_bas
                    END / 100,
                    2
                ) AS salaire

            FROM affectation a
            JOIN chauffeur c ON a.id_chauffeur = c.id
            JOIN tracteur t ON a.id_tracteur = t.id
            JOIN intervention i ON i.id_affectation = a.id

            LEFT JOIN parametre_salaire ps
                ON ps.date_application = (
                    SELECT MAX(ps2.date_application)
                    FROM parametre_salaire ps2
                    WHERE DATE(ps2.date_application) <= DATE(a.date_jour)
                )

            GROUP BY a.id
            ORDER BY a.date_jour DESC';

    return $this->db->query($sql)->fetchAll();
}
// Modifier les pourcentages pour une nouvelle date d'application
public function modifierPourcentages($date, $bas, $haut): void
{
    $sql = 'INSERT INTO parametre_salaire
            (date_application, pourcentage_bas, pourcentage_haut)
            VALUES (?, ?, ?)';

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$date, $bas, $haut]);
}

// Modifier la recette minimum d'un tracteur
public function modifierRecetteMinimum($id, $montant): void
{
    $sql = 'UPDATE tracteur
            SET recette_minimum = ?
            WHERE id = ?';

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$montant, $id]);
}

public function getChauffeurs() {
    $stmt = $this->db->query("SELECT * FROM chauffeur");
    return $stmt->fetchAll();
}

public function getParcelles() {
    $stmt = $this->db->query("SELECT * FROM parcelle");
    return $stmt->fetchAll();
}

public function inserer($id_tracteur, $id_chauffeur, $id_parcelle, $debut, $fin, $recette, $gasoil) {
    $date_jour = date('Y-m-d', strtotime($debut));

    // On regarde si une affectation existe déjà ce jour-là pour ce tracteur et ce chauffeur
    $st = $this->db->query("SELECT * FROM affectation WHERE date_jour = '$date_jour' AND id_tracteur = $id_tracteur AND id_chauffeur = $id_chauffeur");
    $aff = $st->fetch();

    if ($aff) {
        $id_affectation = $aff['id'];
    } else {
        $this->db->exec("INSERT INTO affectation (date_jour, id_tracteur, id_chauffeur) VALUES ('$date_jour', $id_tracteur, $id_chauffeur)");
        $id_affectation = $this->db->lastInsertId();
    }

    // Insertion de l'intervention
    $sql = "INSERT INTO intervention (id_affectation, id_parcelle, date_heure_debut, date_heure_fin, montant_recette, montant_gasoil) 
            VALUES ($id_affectation, $id_parcelle, '$debut', '$fin', $recette, $gasoil)";
    $this->db->exec($sql);
}

public function getListeParDate($date) {
    $sql = "SELECT 
                a.date_jour,
                t.immatriculation,
                t.modele,
                c.nom AS chauffeur,
                SUM(p.surface_ha) AS hectares_travailles,
                SUM(i.montant_recette) AS montant_recette,
                SUM(i.montant_gasoil) AS montant_gasoil
            FROM affectation a
            JOIN tracteur t ON a.id_tracteur = t.id
            JOIN chauffeur c ON a.id_chauffeur = c.id
            LEFT JOIN intervention i ON i.id_affectation = a.id
            LEFT JOIN parcelle p ON i.id_parcelle = p.id";

    if ($date != '') {
        $sql .= " WHERE a.date_jour = '$date'";
    }

    $sql .= " GROUP BY a.id ORDER BY a.date_jour DESC";

    $za = $this->db->query($sql);
    return $za->fetchAll();
}

public function getInterventionsPlusRentables() {
    $sql = "SELECT 
                a.date_jour,
                p.nom AS parcelle,
                t.immatriculation,
                c.nom AS chauffeur,
                MAX(i.montant_recette - i.montant_gasoil) AS benefice
            FROM intervention i
            JOIN affectation a ON i.id_affectation = a.id
            JOIN parcelle p ON i.id_parcelle = p.id
            JOIN tracteur t ON a.id_tracteur = t.id
            JOIN chauffeur c ON a.id_chauffeur = c.id
            GROUP BY a.date_jour
            ORDER BY a.date_jour DESC";

    $za = $this->db->query($sql);
    return $za->fetchAll();
}

public function getTauxPannesParMois() {
    $sql = "SELECT 
                t.immatriculation,
                t.modele,
                strftime('%Y-%m', p.date_debut) AS mois,
                SUM(julianday(DATE(p.date_fin)) - julianday(DATE(p.date_debut)) + 1) AS jours_panne,
                ROUND((SUM(julianday(DATE(p.date_fin)) - julianday(DATE(p.date_debut)) + 1) * 100.0) / 22, 2) AS taux_panne
            FROM tracteur t
            LEFT JOIN panne p ON t.id = p.id_tracteur
            GROUP BY t.id, mois
            ORDER BY mois DESC";

    $za = $this->db->query($sql);
    return $za->fetchAll();
}



}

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

}

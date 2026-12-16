<?php
namespace App\Models;

use PDO;

/** Accès aux données de la coopérative : tout le SQL est ici. */
class CooperativeModel
{
    public function __construct(private PDO $db) {}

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

}

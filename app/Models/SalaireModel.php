<?php

class SalaireModel
{
    public $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    /** Taux en vigueur à la date donnée (valeurs en fraction : 0.15 = 15 %). */
    public function tauxActuels($date)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM TauxSalaire
            WHERE dateEffet <= ?
            ORDER BY dateEffet DESC, idTaux DESC
            LIMIT 1
        ");

        $stmt->execute([$date]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function salairesParJour($date)
    {
        $taux = $this->tauxActuels($date);

        if (!$taux) {
            return [];
        }

        $stmt = $this->db->prepare("
            SELECT
                a.dateJour,
                c.nom AS chauffeur,
                t.nom AS tracteur,
                t.recetteMinimum,
                SUM(i.recette) AS recette,
                CASE
                    WHEN SUM(i.recette) >= t.recetteMinimum
                    THEN SUM(i.recette) * ?
                    ELSE SUM(i.recette) * ?
                END AS salaire
            FROM AffectationJour a
            JOIN Tracteur t ON a.idTracteur = t.idTracteur
            JOIN Chauffeur c ON a.idChauffeur = c.idChauffeur
            JOIN Intervention i ON a.idAffectation = i.idAffectation
            WHERE a.dateJour = ?
            GROUP BY a.idAffectation, a.dateJour, c.nom, t.nom, t.recetteMinimum
            ORDER BY c.nom
        ");

        $stmt->execute([
            $taux['tauxHaut'],
            $taux['tauxBas'],
            $date
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** $bas et $haut sont des fractions (0.15 = 15 %). */
    public function modifierTaux($bas, $haut, $date)
    {
        if ($bas < 0 || $haut > 1 || $bas > $haut) {
            throw new Exception("Les taux doivent être entre 0 et 100 %, avec taux inférieur ≤ taux supérieur.");
        }

        $d = DateTime::createFromFormat('Y-m-d', (string) $date);

        if (!$d || $d->format('Y-m-d') !== $date) {
            throw new Exception("La date d'effet est invalide.");
        }

        // Un seul taux par date d'effet : on met à jour s'il existe déjà
        $stmt = $this->db->prepare("SELECT idTaux FROM TauxSalaire WHERE dateEffet = ?");
        $stmt->execute([$date]);
        $idTaux = $stmt->fetchColumn();

        if ($idTaux) {
            $stmt = $this->db->prepare("
                UPDATE TauxSalaire SET tauxBas = ?, tauxHaut = ? WHERE idTaux = ?
            ");
            $stmt->execute([$bas, $haut, $idTaux]);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO TauxSalaire (dateEffet, tauxBas, tauxHaut)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$date, $bas, $haut]);
        }
    }
}

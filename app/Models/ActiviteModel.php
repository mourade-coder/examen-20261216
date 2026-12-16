<?php

class ActiviteModel
{
    public $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function parJour($date)
    {
        $stmt = $this->db->prepare("
            SELECT
                a.dateJour,
                t.nom AS tracteur,
                c.nom AS chauffeur,
                SUM(p.hectares) AS hectares,
                SUM(i.recette) AS recette,
                SUM(i.gasoil) AS gasoil,
                SUM(i.recette - i.gasoil) AS benefice
            FROM AffectationJour a
            JOIN Tracteur t ON a.idTracteur = t.idTracteur
            JOIN Chauffeur c ON a.idChauffeur = c.idChauffeur
            JOIN Intervention i ON a.idAffectation = i.idAffectation
            JOIN Parcelle p ON i.idParcelle = p.idParcelle
            WHERE a.dateJour = ?
            GROUP BY a.idAffectation, a.dateJour, t.nom, c.nom
            ORDER BY t.nom
        ");

        $stmt->execute([$date]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function beneficesParTracteur()
    {
        return $this->db->query("
            SELECT
                t.nom AS tracteur,
                SUM(i.recette - i.gasoil) AS benefice
            FROM AffectationJour a
            JOIN Tracteur t ON a.idTracteur = t.idTracteur
            JOIN Intervention i ON a.idAffectation = i.idAffectation
            GROUP BY t.idTracteur, t.nom
            ORDER BY benefice DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function beneficesParJour()
    {
        return $this->db->query("
            SELECT
                a.dateJour,
                SUM(i.recette - i.gasoil) AS benefice
            FROM AffectationJour a
            JOIN Intervention i ON a.idAffectation = i.idAffectation
            GROUP BY a.dateJour
            ORDER BY a.dateJour DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }
}

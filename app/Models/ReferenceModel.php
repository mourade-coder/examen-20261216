<?php

/** Lecture des listes de référence : tracteurs, chauffeurs, parcelles, pannes. */
class ReferenceModel
{
    public $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function tracteurs()
    {
        return $this->db->query("SELECT * FROM Tracteur ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function chauffeurs()
    {
        return $this->db->query("SELECT * FROM Chauffeur ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function parcelles()
    {
        return $this->db->query("SELECT * FROM Parcelle ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function pannes()
    {
        return $this->db->query("
            SELECT p.idPanne, t.nom AS tracteur, p.dateDebut, p.dateFin, p.description
            FROM Panne p
            JOIN Tracteur t ON p.idTracteur = t.idTracteur
            ORDER BY p.dateDebut DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }
}

<?php

class InterventionModel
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

    public function ajouter($data)
    {
        // ---------- Validation des champs ----------
        $debut = str_replace('T', ' ', trim((string) ($data['dateDebut'] ?? '')));
        $fin = str_replace('T', ' ', trim((string) ($data['dateFin'] ?? '')));

        if ($debut === '' || $fin === '' || strtotime($debut) === false || strtotime($fin) === false) {
            throw new Exception("Les dates de début et de fin sont obligatoires et doivent être valides.");
        }

        if (strtotime($fin) <= strtotime($debut)) {
            throw new Exception("La date de fin doit être après la date de début.");
        }

        $date = substr($debut, 0, 10);

        if (substr($fin, 0, 10) !== $date) {
            throw new Exception("Une intervention doit commencer et finir le même jour.");
        }

        $idTracteur = (int) ($data['idTracteur'] ?? 0);
        $idChauffeur = (int) ($data['idChauffeur'] ?? 0);
        $idParcelle = (int) ($data['idParcelle'] ?? 0);

        if ($idTracteur <= 0 || $idChauffeur <= 0 || $idParcelle <= 0) {
            throw new Exception("Tracteur, chauffeur et parcelle sont obligatoires.");
        }

        $recette = $data['recette'] ?? '';
        $gasoil = $data['gasoil'] ?? '';

        if (!is_numeric($recette) || $recette < 0 || !is_numeric($gasoil) || $gasoil < 0) {
            throw new Exception("La recette et le gasoil doivent être des nombres positifs ou nuls.");
        }

        // ---------- Règles métier ----------
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare("
                SELECT idAffectation, idChauffeur
                FROM AffectationJour
                WHERE dateJour = ? AND idTracteur = ?
            ");
            $stmt->execute([$date, $idTracteur]);
            $affectation = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$affectation) {
                // Le chauffeur ne doit pas déjà conduire un autre tracteur ce jour-là
                $stmt = $this->db->prepare("
                    SELECT idAffectation
                    FROM AffectationJour
                    WHERE dateJour = ? AND idChauffeur = ?
                ");
                $stmt->execute([$date, $idChauffeur]);

                if ($stmt->fetch()) {
                    throw new Exception("Ce chauffeur est déjà affecté à un autre tracteur ce jour.");
                }

                $stmt = $this->db->prepare("
                    INSERT INTO AffectationJour (dateJour, idTracteur, idChauffeur)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$date, $idTracteur, $idChauffeur]);

                $idAffectation = $this->db->lastInsertId();
            } else {
                $idAffectation = $affectation['idAffectation'];

                if ((int) $affectation['idChauffeur'] !== $idChauffeur) {
                    throw new Exception("Ce tracteur est déjà affecté à un autre chauffeur ce jour.");
                }
            }

            // Pas de chevauchement avec une autre intervention de la même affectation
            $stmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM Intervention
                WHERE idAffectation = ?
                AND dateDebut < ?
                AND dateFin > ?
            ");
            $stmt->execute([$idAffectation, $fin, $debut]);

            if ($stmt->fetchColumn() > 0) {
                throw new Exception("Une autre intervention existe déjà sur cette période.");
            }

            // Le tracteur ne doit pas être en panne pendant la période
            $stmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM Panne
                WHERE idTracteur = ?
                AND dateDebut < ?
                AND (dateFin IS NULL OR dateFin > ?)
            ");
            $stmt->execute([$idTracteur, $fin, $debut]);

            if ($stmt->fetchColumn() > 0) {
                throw new Exception("Ce tracteur est en panne pendant cette période.");
            }

            $stmt = $this->db->prepare("
                INSERT INTO Intervention
                (idAffectation, idParcelle, dateDebut, dateFin, recette, gasoil)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$idAffectation, $idParcelle, $debut, $fin, $recette, $gasoil]);

            $this->db->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}

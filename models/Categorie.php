<?php
class Categorie extends Modele
{
    protected $table = 'categorie';

    public function getTous()
    {
        $s = mysqli_prepare($this->cnx, "SELECT id, nom, description FROM categorie ORDER BY nom");
        return $this->lignes($s);
    }

    public function getAvecTotaux()
    {
        $s = mysqli_prepare($this->cnx, "SELECT c.id, c.nom, COUNT(m.id) AS n,
            (SELECT i.chemin FROM image i JOIN monument x ON i.monument_id = x.id
             WHERE x.categorie_id = c.id ORDER BY i.id LIMIT 1) AS img
            FROM categorie c LEFT JOIN monument m ON m.categorie_id = c.id
            GROUP BY c.id, c.nom ORDER BY c.id");
        return $this->lignes($s);
    }

    public function nbUtilisations($id)
    {
        $s = mysqli_prepare($this->cnx, "SELECT COUNT(*) AS n FROM monument WHERE categorie_id = ?");
        mysqli_stmt_bind_param($s, "i", $id);
        return (int)$this->lignes($s)[0]['n'];
    }

    public function enregistrer($id, $nom, $desc)
    {
        if ($id) {
            $s = mysqli_prepare($this->cnx, "UPDATE categorie SET nom = ?, description = ? WHERE id = ?");
            mysqli_stmt_bind_param($s, "ssi", $nom, $desc, $id);
        } else {
            $s = mysqli_prepare($this->cnx, "INSERT INTO categorie (nom, description) VALUES (?, ?)");
            mysqli_stmt_bind_param($s, "ss", $nom, $desc);
        }
        return mysqli_stmt_execute($s);
    }
}

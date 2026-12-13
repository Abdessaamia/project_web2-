<?php
class Ville extends Modele
{
    protected $table = 'ville';

    public function getTous()
    {
        $s = mysqli_prepare($this->cnx, "SELECT v.id, v.nom, v.description, v.pays_id, p.nom AS pays
            FROM ville v JOIN pays p ON v.pays_id = p.id ORDER BY p.nom, v.nom");
        return $this->lignes($s);
    }

    public function nbUtilisations($id)
    {
        $s = mysqli_prepare($this->cnx, "SELECT COUNT(*) AS n FROM monument WHERE ville_id = ?");
        mysqli_stmt_bind_param($s, "i", $id);
        return (int)$this->lignes($s)[0]['n'];
    }

    public function enregistrer($id, $nom, $desc, $pays)
    {
        if ($id) {
            $s = mysqli_prepare($this->cnx, "UPDATE ville SET nom = ?, description = ?, pays_id = ? WHERE id = ?");
            mysqli_stmt_bind_param($s, "ssii", $nom, $desc, $pays, $id);
        } else {
            $s = mysqli_prepare($this->cnx, "INSERT INTO ville (nom, description, pays_id) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($s, "ssi", $nom, $desc, $pays);
        }
        return mysqli_stmt_execute($s);
    }
}

<?php
class Image extends Modele
{
    protected $table = 'image';

    public function getParMonument($monument)
    {
        $s = mysqli_prepare($this->cnx, "SELECT id, chemin, legende FROM image WHERE monument_id = ? ORDER BY id");
        mysqli_stmt_bind_param($s, "i", $monument);
        return $this->lignes($s);
    }

    public function getGalerie()
    {
        $s = mysqli_prepare($this->cnx, "SELECT i.chemin, i.legende, m.id, m.titre
            FROM image i JOIN monument m ON i.monument_id = m.id ORDER BY m.titre, i.id");
        return $this->lignes($s);
    }

    public function getApercu()
    {
        $s = mysqli_prepare($this->cnx, "SELECT chemin, legende, monument_id FROM image ORDER BY id LIMIT 6");
        return $this->lignes($s);
    }

    public function ajouter($chemin, $legende, $monument)
    {
        $s = mysqli_prepare($this->cnx, "INSERT INTO image (chemin, legende, monument_id) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($s, "ssi", $chemin, $legende, $monument);
        return mysqli_stmt_execute($s);
    }

    // Supprime le fichier du dossier images/ (appelé depuis admin/)
    public function effacerFichier($chemin)
    {
        if ($chemin !== 'images/default.jpg' && file_exists('../' . $chemin)) {
            unlink('../' . $chemin);
        }
    }
}

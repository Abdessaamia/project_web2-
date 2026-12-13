<?php
class Pays extends Modele
{
    protected $table = 'pays';

    public function getTous()
    {
        $s = mysqli_prepare($this->cnx, "SELECT id, nom, code_iso FROM pays ORDER BY nom");
        return $this->lignes($s);
    }

    public function nbUtilisations($id)
    {
        $s = mysqli_prepare($this->cnx, "SELECT COUNT(*) AS n FROM ville WHERE pays_id = ?");
        mysqli_stmt_bind_param($s, "i", $id);
        return (int)$this->lignes($s)[0]['n'];
    }

    public function enregistrer($id, $nom, $code)
    {
        if ($id) {
            $s = mysqli_prepare($this->cnx, "UPDATE pays SET nom = ?, code_iso = ? WHERE id = ?");
            mysqli_stmt_bind_param($s, "ssi", $nom, $code, $id);
        } else {
            $s = mysqli_prepare($this->cnx, "INSERT INTO pays (nom, code_iso) VALUES (?, ?)");
            mysqli_stmt_bind_param($s, "ss", $nom, $code);
        }
        return mysqli_stmt_execute($s);
    }
}

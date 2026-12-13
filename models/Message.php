<?php
class Message extends Modele
{
    protected $table = 'message';

    public function getTous()
    {
        $s = mysqli_prepare($this->cnx, "SELECT id, nom, sujet, lu, date_envoi FROM message ORDER BY date_envoi DESC");
        return $this->lignes($s);
    }

    public function getDerniers()
    {
        $s = mysqli_prepare($this->cnx, "SELECT id, nom, sujet, date_envoi FROM message ORDER BY date_envoi DESC LIMIT 5");
        return $this->lignes($s);
    }

    public function compterNonLus()
    {
        $s = mysqli_prepare($this->cnx, "SELECT COUNT(*) AS n FROM message WHERE lu = 0");
        return (int)$this->lignes($s)[0]['n'];
    }

    public function ajouter($nom, $email, $sujet, $contenu)
    {
        $s = mysqli_prepare($this->cnx, "INSERT INTO message (nom, email, sujet, contenu) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($s, "ssss", $nom, $email, $sujet, $contenu);
        return mysqli_stmt_execute($s);
    }

    public function marquer($id, $lu)
    {
        $s = mysqli_prepare($this->cnx, "UPDATE message SET lu = ? WHERE id = ?");
        mysqli_stmt_bind_param($s, "ii", $lu, $id);
        return mysqli_stmt_execute($s);
    }
}

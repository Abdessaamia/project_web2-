<?php
// Classe mère de tous les modèles : la connexion et les traitements communs
abstract class Modele
{
    protected $cnx;
    protected $table = '';

    public function __construct($cnx)
    {
        $this->cnx = $cnx;
    }

    // Exécute un SELECT préparé et retourne toutes les lignes
    protected function lignes($stmt)
    {
        if (!mysqli_stmt_execute($stmt)) {
            die("Erreur lors de l'exécution de la requête.");
        }
        $res = mysqli_stmt_get_result($stmt);
        $tab = [];
        while ($ligne = mysqli_fetch_array($res, MYSQLI_ASSOC)) {
            $tab[] = $ligne;
        }
        return $tab;
    }

    // $this->table est fixée dans chaque classe fille (jamais saisie par l'utilisateur)
    public function compter()
    {
        $s = mysqli_prepare($this->cnx, "SELECT COUNT(*) AS n FROM $this->table");
        return (int)$this->lignes($s)[0]['n'];
    }

    public function getById($id)
    {
        $s = mysqli_prepare($this->cnx, "SELECT * FROM $this->table WHERE id = ?");
        mysqli_stmt_bind_param($s, "i", $id);
        $res = $this->lignes($s);
        return $res ? $res[0] : null;
    }

    public function supprimer($id)
    {
        $s = mysqli_prepare($this->cnx, "DELETE FROM $this->table WHERE id = ?");
        mysqli_stmt_bind_param($s, "i", $id);
        return mysqli_stmt_execute($s);
    }
}

<?php
class Utilisateur extends Modele
{
    protected $table = 'utilisateur';

    public function ajouter($login, $mdp)
    {
        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $s = mysqli_prepare($this->cnx, "INSERT INTO utilisateur (login, mot_de_passe) VALUES (?, ?)");
        mysqli_stmt_bind_param($s, "ss", $login, $hash);
        return mysqli_stmt_execute($s);
    }

    // Retourne le compte si le mot de passe est correct, sinon null
    public function verifier($login, $mdp)
    {
        $s = mysqli_prepare($this->cnx, "SELECT id, login, mot_de_passe FROM utilisateur WHERE login = ?");
        mysqli_stmt_bind_param($s, "s", $login);
        $res = $this->lignes($s);
        if ($res && password_verify($mdp, $res[0]['mot_de_passe'])) {
            return $res[0];
        }
        return null;
    }
}

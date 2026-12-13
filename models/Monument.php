<?php
class Monument extends Modele
{
    protected $table = 'monument';

    // Partie commune des requêtes qui affichent des cartes ou des détails
    private $selection = "SELECT m.id, m.titre, m.description, m.categorie_id, v.nom AS ville,
        p.nom AS pays, p.code_iso, c.nom AS categorie,
        (SELECT chemin FROM image WHERE monument_id = m.id ORDER BY id LIMIT 1) AS img
        FROM monument m
        JOIN ville v ON m.ville_id = v.id
        JOIN pays p ON v.pays_id = p.id
        JOIN categorie c ON m.categorie_id = c.id";

    // Chaque filtre est ignoré quand il vaut 0 ou vide
    private $filtres = " WHERE (? = 0 OR v.pays_id = ?) AND (? = 0 OR m.ville_id = ?)
        AND (? = 0 OR m.categorie_id = ?) AND (? = '' OR m.titre LIKE ? OR m.description LIKE ?)";

    public function getDerniers()
    {
        $s = mysqli_prepare($this->cnx, "$this->selection ORDER BY m.id DESC LIMIT 4");
        return $this->lignes($s);
    }

    public function getTous()
    {
        $s = mysqli_prepare($this->cnx, "$this->selection ORDER BY m.id");
        return $this->lignes($s);
    }

    public function getDetail($id)
    {
        $s = mysqli_prepare($this->cnx, "$this->selection WHERE m.id = ?");
        mysqli_stmt_bind_param($s, "i", $id);
        $res = $this->lignes($s);
        return $res ? $res[0] : null;
    }

    public function getSimilaires($categorie, $id)
    {
        $s = mysqli_prepare($this->cnx, "$this->selection WHERE m.categorie_id = ? AND m.id <> ? ORDER BY m.titre LIMIT 3");
        mysqli_stmt_bind_param($s, "ii", $categorie, $id);
        return $this->lignes($s);
    }

    public function compterFiltres($pays, $ville, $cat, $mot)
    {
        $like = '%' . $mot . '%';
        $s = mysqli_prepare($this->cnx, "SELECT COUNT(*) AS n FROM monument m JOIN ville v ON m.ville_id = v.id $this->filtres");
        mysqli_stmt_bind_param($s, "iiiiiisss", $pays, $pays, $ville, $ville, $cat, $cat, $mot, $like, $like);
        return (int)$this->lignes($s)[0]['n'];
    }

    public function chercher($pays, $ville, $cat, $mot, $tri, $debut, $parPage)
    {
        $like = '%' . $mot . '%';
        $ordre = ($tri === 'recent') ? 'm.id DESC' : 'm.titre';
        $s = mysqli_prepare($this->cnx, "$this->selection $this->filtres ORDER BY $ordre LIMIT ?, ?");
        mysqli_stmt_bind_param($s, "iiiiiisssii", $pays, $pays, $ville, $ville, $cat, $cat, $mot, $like, $like, $debut, $parPage);
        return $this->lignes($s);
    }

    public function chercherParTitre($q)
    {
        $like = '%' . $q . '%';
        $s = mysqli_prepare($this->cnx, "$this->selection WHERE m.titre LIKE ? ORDER BY m.titre");
        mysqli_stmt_bind_param($s, "s", $like);
        return $this->lignes($s);
    }

    public function ajouter($titre, $desc, $cat, $ville)
    {
        $s = mysqli_prepare($this->cnx, "INSERT INTO monument (titre, description, categorie_id, ville_id) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($s, "ssii", $titre, $desc, $cat, $ville);
        return mysqli_stmt_execute($s);
    }

    public function modifier($id, $titre, $desc, $cat, $ville)
    {
        $s = mysqli_prepare($this->cnx, "UPDATE monument SET titre = ?, description = ?, categorie_id = ?, ville_id = ? WHERE id = ?");
        mysqli_stmt_bind_param($s, "ssiii", $titre, $desc, $cat, $ville, $id);
        return mysqli_stmt_execute($s);
    }

    public function statsParCategorie()
    {
        $s = mysqli_prepare($this->cnx, "SELECT c.nom, COUNT(m.id) AS n FROM categorie c
            LEFT JOIN monument m ON m.categorie_id = c.id GROUP BY c.id, c.nom ORDER BY n DESC");
        return $this->lignes($s);
    }

    public function statsParPays()
    {
        $s = mysqli_prepare($this->cnx, "SELECT p.nom, COUNT(m.id) AS n FROM pays p
            LEFT JOIN ville v ON v.pays_id = p.id LEFT JOIN monument m ON m.ville_id = v.id
            GROUP BY p.id, p.nom ORDER BY n DESC");
        return $this->lignes($s);
    }

    public function statsParVille()
    {
        $s = mysqli_prepare($this->cnx, "SELECT v.nom, COUNT(m.id) AS n FROM ville v
            LEFT JOIN monument m ON m.ville_id = v.id GROUP BY v.id, v.nom ORDER BY n DESC, v.nom");
        return $this->lignes($s);
    }
}

INSTALLATION (XAMPP)
1. Copier le dossier patrimoine dans C:\xampp\htdocs\
2. Démarrer Apache et MySQL.
3. http://localhost/phpmyadmin > Importer > sql/patrimoine.sql
4. http://localhost/patrimoine/admin/creer_admin.php (créer le compte)
5. http://localhost/patrimoine/
Connexion MySQL : includes/config.php (root, sans mot de passe par défaut).

NOTES
- Les images fournies sont des illustrations dessinées, pas des photos.
  Pour les remplacer : Administration > Images (ajouter puis supprimer).
- includes/carte.php (carte d'un monument) est le seul fichier ajouté à
  l'arborescence, pour ne pas répéter le même HTML.

METTRE VOS PHOTOS SANS TOUCHER AU CODE
Remplacez un fichier de images/ par votre photo en gardant le même nom
(ex. volubilis-1.jpg). La légende se termine par "(illustration, ...)" :
ajoutez la photo via l'administration si vous voulez une légende exacte.

ORGANISATION (POO + MVC)
models/   une classe par table ; toutes héritent de Modele (SQL uniquement)
views/    affichage HTML uniquement
*.php et admin/*.php   contrôleurs : ils reçoivent la demande, appellent les
          modèles puis chargent la vue (mêmes adresses que le cahier des charges)

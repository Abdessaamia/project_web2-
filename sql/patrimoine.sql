-- Base du mini-projet : 7 tables + jeu d'essai
-- Attention : réimporter ce script efface les données existantes
CREATE DATABASE IF NOT EXISTS patrimoine CHARACTER SET utf8mb4;
USE patrimoine;
SET NAMES utf8mb4;
DROP TABLE IF EXISTS image, monument, ville, pays, categorie, utilisateur, message;

CREATE TABLE categorie (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL UNIQUE,
  description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pays (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL UNIQUE,
  code_iso CHAR(2) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ville (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  description TEXT,
  pays_id INT NOT NULL,
  CONSTRAINT uq_ville UNIQUE (pays_id, nom),
  CONSTRAINT fk_ville_pays FOREIGN KEY (pays_id) REFERENCES pays(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE monument (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  categorie_id INT NOT NULL,
  ville_id INT NOT NULL,
  CONSTRAINT fk_monument_categorie FOREIGN KEY (categorie_id) REFERENCES categorie(id) ON DELETE RESTRICT,
  CONSTRAINT fk_monument_ville FOREIGN KEY (ville_id) REFERENCES ville(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE image (
  id INT AUTO_INCREMENT PRIMARY KEY,
  chemin VARCHAR(255) NOT NULL,
  legende VARCHAR(200),
  monument_id INT NOT NULL,
  CONSTRAINT fk_image_monument FOREIGN KEY (monument_id) REFERENCES monument(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE utilisateur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('admin') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE message (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  sujet VARCHAR(150) NOT NULL,
  contenu TEXT NOT NULL,
  lu TINYINT(1) NOT NULL DEFAULT 0,
  date_envoi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categorie (nom, description) VALUES
 ('Villes et médinas historiques', 'Cités anciennes fortifiées'),
 ('Kasbahs et ksour', 'Habitations et forteresses en terre'),
 ('Mosquées, médersas et mausolées', 'Monuments religieux et funéraires'),
 ('Palais et résidences', 'Palais royaux et demeures historiques'),
 ('Remparts, portes et tours', 'Ouvrages défensifs et monumentaux'),
 ('Sites archéologiques', 'Vestiges antiques');

INSERT INTO pays (nom, code_iso) VALUES
 ('Maroc','MA'), ('Mali','ML'), ('Sénégal','SN'), ('Éthiopie','ET'), ('Zimbabwe','ZW');

INSERT INTO ville (nom, pays_id) VALUES
 ('Fès',1),
 ('Meknès',1),
 ('Ouarzazate',1),
 ('Rabat',1),
 ('Tombouctou',2),
 ('Dakar',3),
 ('Marrakech',1),
 ('Essaouira',1),
 ('Tétouan',1),
 ('Larache',1),
 ('Lalibela',4),
 ('Masvingo',5);

INSERT INTO monument (titre, description, categorie_id, ville_id) VALUES
 ('Volubilis', 'Cité antique de Maurétanie tingitane, près de Meknès. Son arc de triomphe, sa basilique et ses mosaïques témoignent de la présence romaine au Maroc. Inscrite au patrimoine mondial de l''UNESCO.', 6, 2),
 ('Aït Ben Haddou', 'Ksar fortifié en pisé, sur l''ancienne route caravanière entre le Sahara et Marrakech. Ses maisons serrées et ses tours d''angle sont inscrites au patrimoine mondial de l''UNESCO.', 2, 3),
 ('Tour Hassan', 'Minaret inachevé d''une grande mosquée voulue par le sultan almohade Yacoub el-Mansour à la fin du XIIe siècle. L''esplanade conserve des centaines de colonnes.', 5, 4),
 ('Médina de Fès', 'Fès el-Bali est l''une des plus grandes médinas anciennes habitées au monde, avec ses ruelles, ses fondouks, ses médersas et ses tanneries.', 1, 1),
 ('Mosquée Qarawiyyine', 'Fondée au IXe siècle par Fatima al-Fihri, la Qarawiyyine est une grande mosquée et un haut lieu du savoir, parmi les plus anciennes universités du monde.', 3, 1),
 ('Koutoubia', 'La mosquée Koutoubia et son minaret, édifiés au XIIe siècle sous les Almohades, dominent Marrakech et restent le repère de la ville.', 3, 7),
 ('Médina de Marrakech', 'Fondée au XIe siècle par les Almoravides, la médina ocre s''organise autour de la place Jemaa el-Fna et de ses souks.', 1, 7),
 ('Palais Bahia', 'Palais de la fin du XIXe siècle, remarquable par ses cours, ses jardins, ses zelliges et ses plafonds en bois de cèdre peint.', 4, 7),
 ('Palais El Badi', 'Vaste palais construit par le sultan saadien Ahmed al-Mansour à la fin du XVIe siècle. Il en reste de puissantes murailles, des bassins et des jardins encaissés.', 4, 7),
 ('Mausolée Mohammed V', 'Face à la Tour Hassan, ce mausolée au toit de tuiles vertes abrite les tombeaux de Mohammed V et de Hassan II. Il illustre l''artisanat marocain.', 3, 4),
 ('Kasbah des Oudayas', 'Forteresse dominant l''embouchure du Bouregreg, avec sa porte almohade, ses ruelles blanches et bleues et son jardin andalou.', 2, 4),
 ('Kasbah de Taourirt', 'Grande kasbah en pisé de Ouarzazate, liée à la famille Glaoui, aux façades ornées de motifs géométriques.', 2, 3),
 ('Bab Mansour', 'Porte monumentale de Meknès, achevée au XVIIIe siècle, célèbre pour ses décors de zellige et ses colonnes de marbre.', 5, 2),
 ('Chellah', 'Site de Rabat réunissant les vestiges de la cité antique de Sala et une nécropole mérinide ceinte de remparts, habitée par les cigognes.', 6, 4),
 ('Médina d''Essaouira', 'Ville portuaire fortifiée au XVIIIe siècle, mêlant architecture militaire européenne et urbanisme marocain face à l''Atlantique.', 1, 8),
 ('Médina de Tétouan', 'Médina blanche marquée par l''héritage andalou, inscrite au patrimoine mondial de l''UNESCO.', 1, 9),
 ('Lixus', 'Site antique près de Larache, d''origine phénicienne puis romaine, dominant la vallée du Loukkos. On y voit un amphithéâtre et des installations de salaison.', 6, 10),
 ('Mosquée Djingareyber', 'Grande mosquée en banco de Tombouctou, construite au XIVe siècle sous le règne de Mansa Moussa et entretenue par les habitants.', 3, 5),
 ('Île de Gorée', 'Île au large de Dakar, lieu de mémoire de la traite des esclaves, aux maisons colorées de l''époque coloniale.', 1, 6),
 ('Églises de Lalibela', 'Ensemble d''églises monolithes creusées dans la roche volcanique, haut lieu de pèlerinage du christianisme éthiopien.', 3, 11),
 ('Grand Zimbabwe', 'Vestiges d''une capitale médiévale aux murailles en pierre sèche et à la grande tour conique, qui a donné son nom au pays.', 6, 12);

INSERT INTO image (chemin, legende, monument_id) VALUES
 ('images/volubilis-1.jpg', 'Volubilis (illustration, de jour)', 1),
 ('images/volubilis-2.jpg', 'Volubilis (illustration, au couchant)', 1),
 ('images/ait-ben-haddou-1.jpg', 'Aït Ben Haddou (illustration, de jour)', 2),
 ('images/ait-ben-haddou-2.jpg', 'Aït Ben Haddou (illustration, au couchant)', 2),
 ('images/tour-hassan-1.jpg', 'Tour Hassan (illustration, de jour)', 3),
 ('images/tour-hassan-2.jpg', 'Tour Hassan (illustration, au couchant)', 3),
 ('images/medina-fes-1.jpg', 'Médina de Fès (illustration, de jour)', 4),
 ('images/medina-fes-2.jpg', 'Médina de Fès (illustration, au couchant)', 4),
 ('images/qarawiyyine-1.jpg', 'Mosquée Qarawiyyine (illustration, de jour)', 5),
 ('images/qarawiyyine-2.jpg', 'Mosquée Qarawiyyine (illustration, au couchant)', 5),
 ('images/koutoubia-1.jpg', 'Koutoubia (illustration, de jour)', 6),
 ('images/koutoubia-2.jpg', 'Koutoubia (illustration, au couchant)', 6),
 ('images/medina-marrakech-1.jpg', 'Médina de Marrakech (illustration, de jour)', 7),
 ('images/medina-marrakech-2.jpg', 'Médina de Marrakech (illustration, au couchant)', 7),
 ('images/palais-bahia-1.jpg', 'Palais Bahia (illustration, de jour)', 8),
 ('images/palais-bahia-2.jpg', 'Palais Bahia (illustration, au couchant)', 8),
 ('images/palais-el-badi-1.jpg', 'Palais El Badi (illustration, de jour)', 9),
 ('images/palais-el-badi-2.jpg', 'Palais El Badi (illustration, au couchant)', 9),
 ('images/mausolee-mohammed-v-1.jpg', 'Mausolée Mohammed V (illustration, de jour)', 10),
 ('images/mausolee-mohammed-v-2.jpg', 'Mausolée Mohammed V (illustration, au couchant)', 10),
 ('images/oudayas-1.jpg', 'Kasbah des Oudayas (illustration, de jour)', 11),
 ('images/oudayas-2.jpg', 'Kasbah des Oudayas (illustration, au couchant)', 11),
 ('images/taourirt-1.jpg', 'Kasbah de Taourirt (illustration, de jour)', 12),
 ('images/taourirt-2.jpg', 'Kasbah de Taourirt (illustration, au couchant)', 12),
 ('images/bab-mansour-1.jpg', 'Bab Mansour (illustration, de jour)', 13),
 ('images/bab-mansour-2.jpg', 'Bab Mansour (illustration, au couchant)', 13),
 ('images/chellah-1.jpg', 'Chellah (illustration, de jour)', 14),
 ('images/chellah-2.jpg', 'Chellah (illustration, au couchant)', 14),
 ('images/essaouira-1.jpg', 'Médina d''Essaouira (illustration, de jour)', 15),
 ('images/essaouira-2.jpg', 'Médina d''Essaouira (illustration, au couchant)', 15),
 ('images/tetouan-1.jpg', 'Médina de Tétouan (illustration, de jour)', 16),
 ('images/tetouan-2.jpg', 'Médina de Tétouan (illustration, au couchant)', 16),
 ('images/lixus-1.jpg', 'Lixus (illustration, de jour)', 17),
 ('images/lixus-2.jpg', 'Lixus (illustration, au couchant)', 17),
 ('images/djingareyber-1.jpg', 'Mosquée Djingareyber (illustration, de jour)', 18),
 ('images/djingareyber-2.jpg', 'Mosquée Djingareyber (illustration, au couchant)', 18),
 ('images/goree-1.jpg', 'Île de Gorée (illustration, de jour)', 19),
 ('images/goree-2.jpg', 'Île de Gorée (illustration, au couchant)', 19),
 ('images/lalibela-1.jpg', 'Églises de Lalibela (illustration, de jour)', 20),
 ('images/lalibela-2.jpg', 'Églises de Lalibela (illustration, au couchant)', 20),
 ('images/grand-zimbabwe-1.jpg', 'Grand Zimbabwe (illustration, de jour)', 21),
 ('images/grand-zimbabwe-2.jpg', 'Grand Zimbabwe (illustration, au couchant)', 21);



use veillehub;
create Table formateurs (
 id int PRIMARY KEY AUTO_INCREMENT,
 nom VARCHAR(100) NOT NULL,
 pernom VARCHAR(100) NOT NULL,
 email VARCHAR(100) UNIQUE NOT NULL

);
create table apprenants(
 id int PRIMARY KEY AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
 pernom VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  classe VARCHAR(100) DEFAULT('A1')
);
CREATE Table sujets (
 id int PRIMARY KEY AUTO_INCREMENT,
 titre VARCHAR(200) NOT NULL,
 categorie ENUM('front','back','bdd','outils','soft_skills'),
 difficulte int  CHECK(difficulte in(1,2,3)) ,
 description TEXT,
 date_creation DATE DEFAULT(CURRENT_DATE),
 proposer_par VARCHAR(100)
);

CREATE TABLE presentation (
    id INT PRIMARY KEY AUTO_INCREMENT,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL,
    date_presentation DATE NOT NULL,
    note DECIMAL(4, 2) NULL CHECK (note >= 0 AND note <= 20),
    feedback TEXT ,

    UNIQUE (apprenant_id, sujet_id),

    FOREIGN KEY (apprenant_id) REFERENCES apprenants(id) ON DELETE CASCADE,
    FOREIGN KEY (sujet_id) REFERENCES sujets(id) ON DELETE RESTRICT
);
insert into sujets (titre,categorie) values('Ressponsive design','front');


select * from sujets

-- select  s.titre as titre,s.categorie as categorie , ap.nom as nom,ap.pernom as prenom
-- from presentation p  
-- join apprenants ap on ap.id = p.apprenant_id
-- RIGHT JOIN sujets s on s.id=p.sujet_id;
<?php
require './config/database.php';
$appcount = $conection->query('select count(*) from apprenants;')->fetchColumn();
$sujacc=$conection->query('select count(*) from sujets;')->fetchColumn();
$prcount = $conection->query('select count(*) from presentation;')->fetchColumn();
$pptcountvalide =$conection->query('select count(*) from presentation where  note is not null;')->fetchColumn() ;
$pptnonvalide=$conection->query('select count(*) from presentation where note is null;')->fetchColumn();
$moyenne=$conection->query('select ROUND(avg(note),2) from presentation ;')->fetchColumn();
$resentppt =$conection->query('select ap.nom , sj.titre,p.date_presentation,p.note from presentation p join sujets sj on sj.id = p.sujet_id  join apprenants ap on ap.id = p.apprenant_id order by note desc limit 4;')->fetchAll();
$top3app =$conection->query('select ap.nom , count(p.note) , round(avg(p.note),2) from presentation p join apprenants ap on ap.id  = p.apprenant_id  group by ap.nom order by avg(p.note) desc limit 3;')->fetchAll();
echo $pptnonvalide .'  '. $pptcountvalide;

?>
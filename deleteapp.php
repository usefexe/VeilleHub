
<?php 
require './config/database.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id =(int)$_POST['id'];
 $stmcre=$conection->prepare('delete from  apprenants  where id =? ; ');
 $stmcre->execute([$id]);
header('location: sucsses.php');
 exit;


}

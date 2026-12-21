<?php 
$port = '3308';
$dbname='veillehub';
$pass='12345';
$host ='127.0.0.1';
$user='root';
try{
 $conection = new PDO("mysql:host=$host;dbname=$dbname;port=$port",
 $user,$pass
 );
 echo 'db conected ';
}catch(PDOException $e){
 echo 'hahah';
 echo $e->getMessage();
}



?>
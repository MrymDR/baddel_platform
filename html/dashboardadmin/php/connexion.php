<?php

$db="pfa";
$username="root";
$host="localhost";
$pwd="";

try{
$bdd = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $username, $pwd);
$bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}catch(PDOException $e){
    die("Erreur de connexion à la base de données $db : " . $e->getMessage());
}


?>
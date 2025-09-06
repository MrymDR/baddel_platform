supprimer.php
<?php 
include("connexion.php");
$id=$_GET["id"];
$stmt = $bdd->prepare("DELETE FROM client WHERE id_client = ?");
$stmt->execute([$id]);

header("Location:gererclient.php");


?>
<?php 
include("connexion.php");
$id = $_GET["id"];
$stmt = $bdd->prepare("DELETE FROM proposition WHERE id_p = ?");
$stmt->execute([$id]);

header("Location: propoAdmin.php");
exit();
?>

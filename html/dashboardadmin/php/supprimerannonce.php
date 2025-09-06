<?php
include("connexion.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $stmt = $bdd->prepare("DELETE FROM annonce WHERE id_annonce = ?");
    $stmt->execute([$id]);
}

header("Location: annonceAdmin.php");
exit();
?>

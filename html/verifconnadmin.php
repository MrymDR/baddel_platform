<?php
include("../php/connexion.php");

// l'email et le mot de passe de l'admin du formulaire
$email = $_POST['mailadmin'];
$password = $_POST['passadmin'];
$sql = "SELECT * FROM admin WHERE adresse_email = '$email' AND mdp_admin= '$password' ";
$result = $bdd->query($sql);

if ($result->rowCount() > 0) {
    header("Location: dashboardadmin/php/index.php");
    exit();
} else {
    echo "Email ou mot de passe incorrect.";
}

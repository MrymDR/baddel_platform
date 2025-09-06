<?php
include("connexion.php");

// Récupération des données du formulaire
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['mail'];
$mdp = $_POST['pass'];
$telephone = $_POST['tel'];

// Vérif si l'email existe déjà
$verif = $bdd->prepare("SELECT COUNT(*) FROM client WHERE email = ?");
$verif->execute([$email]);
$exists = $verif->fetchColumn();

if ($exists != 0) {
    header("Location: signup.php?error=email_exists");
    exit();
} else {
    try {
        $requete = $bdd->prepare("INSERT INTO client (nom, prenom, email, mdp, telephone) VALUES (?, ?, ?, ?, ?)");
        $requete->execute([$nom, $prenom, $email, $mdp, $telephone]);
        header("Location: signup.php?success=1");
        exit();
    } catch (PDOException $e) {
        header("Location: signup.php?error=database");
        exit();
    }
}
?>
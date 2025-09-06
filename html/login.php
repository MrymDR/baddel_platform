<?php
session_start();
include('connexion.php');

// Vérification si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: signup.php?error=method");
    exit();
}

// Récupération des données
$email = $_POST['mail_log'] ?? null;
$mdp = $_POST['pass_log'] ?? null;

if (empty($email) || empty($mdp)) {
    header("Location: signup.php?error=empty");
    exit();
}

// Requête préparée pour récupérer l'utilisateur
$req = $bdd->prepare("SELECT id_client, mdp FROM client WHERE email = ?");
$req->execute([$email]);
$user = $req->fetch(PDO::FETCH_ASSOC);

// Vérification du mot de passe
if ($user && ($mdp == $user['mdp'])) {
    // Authentification réussie
    $_SESSION['user_id'] = $user['id_client'];
    $_SESSION['email'] = $email;
    
    // Mise à jour dernière connexion
    $majConnexion = $bdd->prepare("UPDATE client SET derniere_connexion = NOW() WHERE id_client = ?");
    $majConnexion->execute([$user['id_client']]);
    header("Location: utilisateur.php");
    exit();
} else {
    // Identifiants incorrects
    header("Location: signup.php?error=auth");
    exit();
}
?>
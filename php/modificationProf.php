<?php
session_start();
include('connexion.php');

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../html/signup.php");
    exit();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    
    // Nettoyer et valider les données
    $nom = htmlspecialchars(trim($_POST['nom']));
    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $telephone = htmlspecialchars(trim($_POST['telephone']));

    // Vérifier les champs obligatoires
    if (empty($nom) || empty($prenom) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_prof'] = "Veuillez remplir tous les champs correctement";
        header("Location: ../html/profil.php?id=$iddc ");
        exit();
    }
    // Mettre à jour la BDD
    try {
        $stmt = $bdd->prepare("UPDATE client SET nom=?, prenom=?, email=?, telephone=? WHERE id_client=?");
        $stmt->execute([$nom, $prenom, $email, $telephone, $userId]);
        $_SESSION['success_prof'] = "Profil mis à jour avec succès !";
    } catch (PDOException $e) {
        $_SESSION['error_prof'] = "Erreur: " . $e->getMessage();
    }

    // Rediriger vers la page profil
    header("Location: ../html/profil.php");
    exit();
} else {
    $_SESSION['error'] = "Erreur de méthode d'envoi  "; 
    header("Location: ../html/profil.php");
    exit();
}
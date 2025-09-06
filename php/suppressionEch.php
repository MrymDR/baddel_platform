<?php
include('../php/connexion.php');
session_start();

// Vérifier si l'utilisateur est connecté et a les droits
/*if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}
*/
$anon_id = intval($_GET['cancel_ech']);
if ( isset($_GET['cancel_ech']) ) {
    try {
        /*$user_id = $_SESSION['user_id'];*/
        // Vérifier que la proposition appartient bien à l'utilisateur
        /*$check = $bdd->prepare("SELECT p.id_p 
                              FROM proposition p
                              JOIN annonce a ON p.id_annonce = a.id_annonce
                              WHERE p.id_p = ? AND (p.id_client = ? OR a.id_client = ?)");
        $check->execute([$prop_id, $user_id, $user_id]) ;*/
        $check = $bdd->prepare("SELECT a.id_annonce
                              FROM proposition p
                              JOIN annonce a ON p.id_annonce = a.id_annonce
                              WHERE a.id_annonce = ?");
         $check->execute([$anon_id]);                     
        if ($check->rowCount() > 0) {
        // Suppression de l'annonce
            $delete = $bdd->prepare("DELETE FROM annonce WHERE id_annonce = ?");
            $delete->execute([$anon_id]);
            
            $_SESSION['success'] = "Annonce supprimée avec succès";
        } else {
            $_SESSION['error'] = "Action non autorisée";
        }
        
        // Redirection vers la page précédente ou profil
        $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "profil.php?id=".$user_id;
        header("Location: ".$redirect);
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur lors de l'annulation: ".$e->getMessage();
        header("Location: ../html/profil.php?id=".$user_id);
        exit;
    }
} else {
    $_SESSION['error'] = "Requête invalide";
    header("Location: ../html/profil.php?id=".$user_id);
    exit;
}
?>
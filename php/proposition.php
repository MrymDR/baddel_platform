<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('connexion.php');
session_start();

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST) && !empty($_POST)) {
            if (!isset($_SESSION['user_id'])) {
                header('Location: ../html/connexion.php?error=not_logged_in');
                exit();
            }

            $id_client = $_SESSION['user_id'];
            $article = $_POST['article'];
            $prix = $_POST['prix'];
            $message = $_POST['message'];
            $localisation = $_POST['loc'];
            $idda=$_GET['id'];//récuperer l'id de l'annonce
            // Insérer la proposition avec l'id_client
            $stmt = $bdd->prepare("INSERT INTO proposition (p_article, p_prix, p_msg, p_loc, id_client, id_annonce) 
                       VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$article, $prix, $message, $localisation,$id_client, $idda]);//à changer
            $id_p = $bdd->lastInsertId();
            
            // Gestion des images
            if (isset($_FILES['imagesupp'])) {
                $n = count($_FILES['imagesupp']['name']);
                for ($i = 0; $i < $n; $i++) {
                    if ($_FILES['imagesupp']['error'][$i] === 0 && is_uploaded_file($_FILES['imagesupp']['tmp_name'][$i])) {
                        $imgsupp = file_get_contents($_FILES['imagesupp']['tmp_name'][$i]);
                        $stmt = $bdd->prepare("INSERT INTO p_images(id_p, image) VALUES (?, ?)");
                        $stmt->bindParam(1, $id_p);
                        $stmt->bindParam(2, $imgsupp, PDO::PARAM_LOB);
                        $stmt->execute();
                    }
                }
            }
            $_SESSION['success'] = "Votre proposition a été crée avec succès .Veuillez attendre une validation de l'échangeur.  ";
            header('Location: ../html/profil.php?id='.$id_client);
            exit();

        } else {
            $_SESSION['error'] = "Tous les champs doivent être remplis";
            header('Location: ../html/propositionEchange.php?error=empty_fields');
            exit();
        }
    } else {
        $_SESSION['error'] = "Méthode de requete inattendu !";
        header('Location: ../php/propositionEchange.php?error=invalid_method');
        exit();
    }
} catch (Exception $e) {
    // Journaliser l'erreur pour le débogage
    $_SESSION['error'] = "Une erreur inattendue est survenue. Contactez l'administrateur.";
    error_log("Erreur dans propositionEchange.php: " . $e->getMessage());
    header('Location: ../html/propositionEchange.php?error=database_error');
    exit();
}
?>
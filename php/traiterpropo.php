<?php
session_start();
include('connexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_proposition = $_POST['id_proposition'];
    $id_annonce = $_POST['id_annonce'];
    $action = $_POST['action'];

    try {
        $pdo = new PDO($dsn, $username, $password, $options);
        
        if ($action === 'accepter') {
            // Vérifier si une proposition a déjà été acceptée pour cette annonce
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM proposition WHERE id_annonce = ? AND statut = 'accepté'");
            $stmt->execute([$id_annonce]);
            $count = $stmt->fetchColumn();

            if ($count > 0) {
                $_SESSION['alert'] = [
                    'type' => 'danger',
                    'message' => 'Une proposition a déjà été acceptée pour cette annonce.'
                ];
                header("Location: ../html/voirPropositions.php");//meme emplacement
                exit;
            }

            // Mettre à jour la proposition comme acceptée
            $stmt = $pdo->prepare("UPDATE proposition SET statut = 'accepté' WHERE id_p = ?");
            $stmt->execute([$id_proposition]);

            // Mettre à jour l'annonce comme réservée
            $stmt = $pdo->prepare("UPDATE annonce SET statut = 'réservée' WHERE id_annonce = ?");
            $stmt->execute([$id_annonce]);

            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Proposition acceptée avec succès. Vous serez redirigé vers le paiement de la commission.'
            ];
            
            // Redirection vers la page de paiement
            header("Location: commission.php?id=" . $id_proposition);
            exit;

        } elseif ($action === 'refuser') {
            // Supprimer la proposition refusée
            $stmt = $pdo->prepare("DELETE FROM proposition WHERE id_p = ?");
            $stmt->execute([$id_proposition]);

            $_SESSION['alert'] = [
                'type' => 'warning',
                'message' => 'La proposition a été refusée et supprimée.'
            ];
            
            header("Location: ../html/voirPropositions.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['alert'] = [
            'type' => 'danger',
            'message' => 'Erreur lors du traitement: ' . $e->getMessage()
        ];
        header("Location:../html/profil.php");
        exit;
    }
}
?>
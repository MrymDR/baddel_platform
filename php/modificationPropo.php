<?php
session_start();
include('connexion.php');

// Vérification et sécurisation de l'ID
$id_p = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_p <= 0) {
    die("ID de proposition invalide");
}

// Récupération des données existantes + ID client
try {
    $stmt = $bdd->prepare("SELECT p.*, a.id_client 
                          FROM proposition p
                          JOIN annonce a ON p.id_annonce = a.id_annonce
                          WHERE p.id_p = ?");
    $stmt->execute([$id_p]);
    $propo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$propo) {
        $_SESSION['error'] = "Proposition introuvable";
        header("Location: ../html/profil.php");
        exit;
    }
    
    // ID client récupéré depuis la jointure avec annonce
    $id_client = $propo['id_client'];
    
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur de base de données";
    header("Location: ../html/profil.php");
    exit;
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Nettoyage des données
        $article = !empty($_POST['article']) ? htmlspecialchars($_POST['article']) : null;
        $prix = isset($_POST['prix']) ? floatval($_POST['prix']) : null;
        $message = !empty($_POST['message']) ? htmlspecialchars($_POST['message']) : null;
        $loc = !empty($_POST['loc']) ? htmlspecialchars($_POST['loc']) : null;

        // Mise à jour
        $stmt = $bdd->prepare("UPDATE proposition SET 
                             p_article = ?,
                             p_prix = ?,
                             p_msg = ?,
                             p_loc = ?
                             WHERE id_p = ?");
        
        $stmt->execute([$article, $prix, $message, $loc, $id_p]);
        
        $_SESSION['success'] = "Proposition mise à jour avec succès";
        header("Location: ../html/profil.php?id=".$id_client); // Redirection avec ID client
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur lors de la mise à jour";
        header("Location: modificationEch.php?id=".$id_p);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier votre proposition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/creationEchange.css">
    <style>
        .article-card { border: 1px solid #dee2e6; border-radius: 0.375rem;}
        .form-container { padding: 2rem; background-color: white; border-radius: 0.375rem; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
    </style>
</head>
<body>
    <?php include('../html/headernoctg.php'); ?>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Modifier votre <span class="highlight">proposition</span></h1>
                </div>
            </div>
        </div>
    </section>

    <div class="breadcrumb">
        <i class="fas fa-home icon-home"></i>
        <a href="utilisateur.html">Accueil</a>
        <span class="separator">›</span>
        <span>Modifier proposition</span>
    </div>

    <div class="container py-4">
        <div class="row">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <div class="col-md-8 mx-auto">
                <div class="form-container">
                    <form method="POST" action="">
                    <div class="mb-4 text-center d-flex justify-content-center align-items-left gap-4">
                        <h2 class="section-title">Modifier votre proposition</h2>
                    </div>                        
                        <div class="mb-3">
                            <label class="form-label">Article proposé</label>
                            <input type="text" class="form-control" name="article" value="<?= htmlspecialchars($propo['p_article'] ?? '') ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Prix estimé (DT)</label>
                            <input type="number" step="0.01" class="form-control" name="prix" value="<?= htmlspecialchars($propo['p_prix'] ?? '') ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" name="message" rows="5"><?= htmlspecialchars($propo['p_msg'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Localisation</label>
                            <input type="text" class="form-control" name="loc" value="<?= htmlspecialchars($propo['p_loc'] ?? '') ?>">
                        </div>
                        <div class="d-flex justify-content-center align-items-center" style="gap: 10px;">
                            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
                            <a href="accueil.php" class="btn btn-success" style="background-color: #3F7CAF; flex: 1;">
                            <i class="bi bi-arrow-left me-2"></i> Retour</a>
                            <button id="submitB" type="submit" class="btn btn-success" style="background-color: #004792; flex: 2;">
                            <i class="fas fa-save me-2"></i> Appliquer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include('../html/footer.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
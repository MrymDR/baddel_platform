<?php
session_start();
include('../php/connexion.php');

// Vérifier si l'ID du produit est passé en paramètre
if (!isset($_GET['id'])) {
    header('Location: erreur.php?code=404');
    exit;
}

$id_annonce = intval($_GET['id']);

// Récupérer les données du produit
$req_annonce = $bdd->prepare("SELECT * FROM annonce WHERE id_annonce = ?");
$req_annonce->execute([$id_annonce]);
$annonce = $req_annonce->fetch(PDO::FETCH_ASSOC);

if (!$annonce) {
    header('Location: erreur.php?code=404');
    exit;
}

// Récupérer les images du produit
$req_images = $bdd->prepare("SELECT image FROM images WHERE id_annonce = ?");
$req_images->execute([$id_annonce]);
$images = $req_images->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($annonce['nom_article']) ?> - BADDEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/produit.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6">
                <div class="product-gallery">
                    <?php if (!empty($images)): ?>
                        <div class="main-image mb-3">
                            <img src="data:image/jpeg;base64,<?= base64_encode($images[0]['image']) ?>" 
                                 class="img-fluid rounded" 
                                 alt="<?= htmlspecialchars($annonce['nom_article']) ?>">
                        </div>
                        
                        <!-- Miniatures -->
                        <div class="thumbnails row g-2">
                            <?php foreach ($images as $key => $image): ?>
                                <div class="col-3">
                                    <img src="data:image/jpeg;base64,<?= base64_encode($image['image']) ?>" 
                                         class="img-thumbnail <?= $key === 0 ? 'active' : '' ?>" 
                                         alt="Miniature <?= $key + 1 ?>"
                                         onclick="changeMainImage(this)">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <img src="../assets/images/default.jpg" class="img-fluid rounded" alt="Image par défaut">
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Détails du produit -->
            <div class="col-md-6">
                <h1><?= htmlspecialchars($annonce['nom_article']) ?></h1>
                
                <!-- Note et prix -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="ratings">
                        <span class="text-warning">★★★★☆</span>
                        <small class="text-muted">(4.5)</small>
                    </div>
                    <div class="price">
                        <span class="h4"><?= htmlspecialchars($annonce['prix_estime']) ?> TND</span>
                    </div>
                </div>
                
                <!-- Métadonnées -->
                <div class="metadata mb-4">
                    <div class="d-flex mb-2">
                        <span class="text-muted me-2">Catégorie:</span>
                        <span><?= htmlspecialchars($annonce['categorie']) ?></span>
                    </div>
                    <div class="d-flex mb-2">
                        <span class="text-muted me-2">État:</span>
                        <span><?= htmlspecialchars($annonce['etat']) ?></span>
                    </div>
                    <div class="d-flex mb-2">
                        <span class="text-muted me-2">Localisation:</span>
                        <span><?= htmlspecialchars($annonce['localisation']) ?></span>
                    </div>
                    <div class="d-flex mb-2">
                        <span class="text-muted me-2">Date de publication:</span>
                        <span><?= date('d/m/Y', strtotime($annonce['date_creation'])) ?></span>
                    </div>
                </div>
                
                <!-- Section échange -->
                <div class="exchange-section border-top pt-3 mb-4">
                    <h5>Échange avec:</h5>
                    <p><?= htmlspecialchars($annonce['article_echange']) ?></p>
                </div>
                
                <!-- Boutons d'action -->
                <div class="action-buttons">
                    <button class="btn btn-warning btn-lg w-100 mb-2">
                        <i class="bi bi-arrow-repeat"></i> Proposer un échange
                    </button>
                    <button class="btn btn-outline-secondary w-100">
                        <i class="bi bi-heart"></i> Ajouter aux favoris
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Description détaillée -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Description</h3>
                    </div>
                    <div class="card-body">
                        <p><?= nl2br(htmlspecialchars($annonce['descrip'])) ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        
    </div>

    <!-- JavaScript -->
    <script>
        function changeMainImage(thumbnail) {
            const mainImage = document.querySelector('.main-image img');
            mainImage.src = thumbnail.src;
            
            // Mettre à jour la classe active
            document.querySelectorAll('.thumbnails img').forEach(img => {
                img.classList.remove('active');
            });
            thumbnail.classList.add('active');
        }
    </script>
</body>
</html>
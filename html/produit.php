<?php
include('../php/connexion.php');
$idd=intval($_GET['id']);
 
//les donnees de produit
$idconverti=intval($idd);
$req1=$bdd->prepare("SELECT * FROM annonce where id_annonce=?");
$req1->execute([$idd]);
$a=$req1->fetch(PDO::FETCH_ASSOC);
if(!$a){
  header('Location: erreur.php?code=404');
  die("Annonce introuvable");
  exit;
}
//les images de produit
$req2=$bdd->prepare("SELECT image FROM images where id_annonce=?");
$req2->execute([$idd]);
$images=$req2->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($a['nom_article']) ?> - BADDEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/creationEchange.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/utilisateur.css">
    <style>
        body{
            margin: 0% !important;
            padding: 0% !important;

        }
        .main-image {
            height: 600px;
            width: 600px;
            display: flex;
            object-fit: cover;
            cursor: pointer;
        }
        .rating {
            color: #ffc107;
        }
        .exchange-btn {
        background: linear-gradient(135deg, #FF7B25 0%, #FC9100 100%);
        color: white !important;
        border: none;
        border-radius: 50px;
        padding: 10px 20px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(252, 145, 0, 0.4);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    /* Animation au survol */
    .exchange-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(252, 145, 0, 0.6);
        background: linear-gradient(135deg, #FC9100 0%, #FF7B25 100%);
    }
    
    /* Animation pulsante */
    .pulse-animation {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(252, 145, 0, 0.7);
        }
        70% {
            box-shadow: 0 0 0 12px rgba(252, 145, 0, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(252, 145, 0, 0);
        }
    }
    
    /* Effet "remplissage" au clic */
    .exchange-btn:active:after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        animation: fill 0.4s ease-out;
    }
    
    @keyframes fill {
        from { width: 0; opacity: 1; }
        to { width: 100%; opacity: 0; }
    }
        .exchange-btn:hover{
          background-color:#FC9100;
        }
        .product-card {
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .price-tag {
            font-size: 1.5rem;
            color: #dc3545;
            font-weight: bold;
        }
        .main-navigation {
            background-color: white !important;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
    </style>
</head>
<?php include("sidebar.php"); ?>   
<?php include("headeruser.php"); ?>
<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script type="module" src="../js/utilisateur.js"></script>
  </section>
  <div class="breadcrumb">
    <i class="fas fa-home icon-home"></i>
    <a href="utilisateur.php" >Accueil</a>
    <span class="separator">›</span>
    <span>Proposer votre échange </span>
  </div>
    <div class="container mt-4">
        <div class="row">
            <!-- Galerie d'images -->
            <div class="col-md-6">
                <div class="product-gallery">
                    <?php if (!empty($images)): ?>
                        <!-- Image principale -->
                        <div class="main-image mb-3">
                            <img src="data:image/jpeg;base64,<?= base64_encode($images[0]['image']) ?>" 
                                 class="img-fluid rounded" 
                                 alt="<?= htmlspecialchars($a['nom_article']) ?>">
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

            <!-- Colonne des informations -->
            <div class="col-lg-6">
                <div class="product-card p-4">
                    <h1 class="mb-3"><?= htmlspecialchars($a['nom_article']) ?></h1>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-secondary me-2"><?= htmlspecialchars($a['categorie'])?></span>
                        <div class="rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span class="text-muted ms-2">(4.7/5 - 128 avis)</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-flex">
                                            <small class="text-muted">État : </small>
                                            <small class="fw-semibold"><?= htmlspecialchars($a['etat'])?></small>
                                        </div>
                                        <div class="d-flex justify-content-flex">
                                            <small class="text-muted">Couleur :</small>
                                            <small class="fw-semibold"><?= htmlspecialchars($a['couleur'])?></small>
                                        </div>
                    <div class="mb-4">
                    <span class="text-muted"> Prix estimé :</span>
                        <span class="price-tag " style="color:#FC9100"><?= htmlspecialchars($a['prix_estime'])?></span>
                    </div>
                    
                    <div class="mb-4">
                        <h4>Description</h4>
                        <p class="text-muted">
                        <?= htmlspecialchars($a['descrip'])?>
                        </p>
                    </div>
                    
                    <div class="mb-4">
                        <h4>Échange contre</h4>
                        <ul class="text-muted">
                            <li><?= htmlspecialchars($a['article_echange'])?></li>
                            
                        </ul>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                      <?php $id=$_GET['id']; ?>
                        <a href="propositionEchange.php?id=<?= $id ?>" class="btn exchange-btn me-md-2" type="button"  >
                            <i class="bi bi-arrow-repeat me-2"></i> Proposer un échange
                        </a>
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="bi bi-question-circle me-2"></i> Poser une question
                        </button>
                    </div>
                </div>
                
               
            </div>
             <!-- Section Avis -->
             <div class="product-card p-4 mt-4">
                <h4 class="mb-4">Avis clients</h4>
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Jean D.</strong>
                        <div class="rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                    </div>
                    <p class="text-muted">"Excellent produit, très satisfait de l'échange. Le vendeur est sérieux et le produit correspond parfaitement à la description."</p>
                    <small class="text-muted">Posté le 15/06/2023</small>
                </div>
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Marie L.</strong>
                        <div class="rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                        </div>
                    </div>
                    <p class="text-muted">"Bon produit mais l'autonomie est légèrement inférieure à ce qui était annoncé. Dans l'ensemble je suis satisfaite de la transaction."</p>
                    <small class="text-muted">Posté le 10/06/2023</small>
                </div>
                
                <button class="btn btn-outline-primary">Voir tous les avis (12)</button>
            </div>
        </div>
    </div>

    
    <script src="../js/utilisateur.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
<?php  include('footer.php'); ?>
</html>
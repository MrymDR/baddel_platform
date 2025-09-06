
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BADDEL - Plateforme d'échange</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

</head>
<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
:root {
    --primary-blue: #3F7CAF;
    --dark-blue: #004792;
    --navy-blue: #003051;
    --light-orange: #FFB116;
    --dark-orange: #FC9100;
    --primary-color: #004792;
    --secondary-color: #FFB116;
    --success-color: #28a745;
    --dark-color: #343a40;
}
.container {
  padding-left: 15px;
  padding-right: 15px;
}

.row {
  margin-left: -10px;
  margin-right: -10px;
}

[class^="col-"] {
  padding-left: 10px;
  padding-right: 10px;
}

/* Layout Principal */
.main-content {
    margin-left: 0;
    padding-left: 0;
    transition: margin-left 0.3s ease;
}

@media (min-width: 768px) {
    .main-content {
        margin-left: 250px;
    }
}

/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, var(--dark-blue) 0%, var(--primary-blue) 100%);
    color: white;
    margin-bottom: 2rem;
}

.hero-title {
    font-weight: 700;
    font-size: 2.5rem;
    padding: 0 1rem;
}

.highlight {
    color: var(--light-orange);
    font-weight: 800;
}

/* Cartes Produits */
.card {
    width: 100%;
    border: none;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    margin-bottom: 1.5rem;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

.card-img-top {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

/* Info sur les images */
.short_info {
    position: absolute;
    left: 0;
    bottom: 0;
    width: 100%;
    color: white;
    background: linear-gradient(to bottom, transparent, var(--navy-blue));
    padding: 10px;
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
}

.short_info .price {
    float: right;
    font-size: 1.7rem;
    font-weight: bold;
}

.short_info i {
    font-size: 1.2rem;
    display: inline-block;
    vertical-align: middle;
    color: white;
    margin-right: 5px;
}

/* Boutons */
.btn-primary {
    background-color: var(--primary-blue);
    border-color: var(--primary-blue);
}

.btn-primary:hover {
    background-color: var(--dark-blue);
    border-color: var(--dark-blue);
}

.btn-warning {
    background-color: var(--dark-orange);
    border-color: var(--light-orange);
    color: white;
    transition: all 0.3s;
}

.btn-warning:hover {
    background-color: var(--light-orange);
    border-color: var(--dark-orange);
    transform: translateY(-2px);
}

/* Badges */
.badge-warning {
    background-color: var(--light-orange);
    color: white;
}

/* Sidebar */
.sidebar {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    height: 100vh;
    position: fixed;
    width: 250px;
    left: 0;
    transition: all 0.3s;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    z-index: 1000;
}

.user-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: var(--primary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: white;
    font-size: 2rem;
    transition: all 0.3s;
}
/* Animation */
@keyframes slideUp {
  from {
      opacity: 0;
      transform: translateY(50px);
  }
  to {
      opacity: 1;
      transform: translateY(0);
  }
}

/* Classe pour les éléments à animer */
.animate-on-scroll {
  opacity: 0; /* Initialement invisible */
  animation: slideUp 0.6s ease forwards;
}

/* Délai pour chaque élément */
.product-card:nth-child(1) { animation-delay: 0.1s; }
.product-card:nth-child(2) { animation-delay: 0.2s; }
.product-card:nth-child(3) { animation-delay: 0.3s; }
.product-card:nth-child(4) { animation-delay: 0.4s; }
/* Continuez selon le nombre de produits par ligne */
.sidebar.collapsed .user-avatar {
    width: 50px;
    height: 50px;
    font-size: 1.5rem;
}

.wallet-card, .points-card {
    border: none;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s;
    margin: 0 15px 15px;
}

.profile-actions {
    background: white;
    padding: 15px;
    margin-top: 20px;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
    display: none;
}

/* Responsive */
@media (max-width: 767.98px) {
    .sidebar {
        transform: translateX(-100%);
    }
    
    .sidebar.show {
        transform: translateX(0);
    }
    
    .hero-title {
        font-size: 2rem;
        padding: 0;
    }
    
    .card-img-top {
        height: 200px;
    }
}

/* Corrections d'espacement */
.container-fluid, .container {
    padding-left: 15px;
    padding-right: 15px;
}

.row {
    margin-left: -15px;
    margin-right: -15px;
}

[class^="col-"] {
    padding-left: 15px;
    padding-right: 15px;
}

/* Suppression des marges/paddings inutiles */
body {
    padding-left: 0 !important;
}

.main-content {
    padding-left: 0 !important;
}
.title {
    margin:30px;
  color: var(--dark-blue);
  font-weight: 600;
  margin: 2rem 0 1.5rem;
  position: relative;
  padding-bottom: 10px;
}

.title::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 60px;
  height: 3px;
  background: var(--light-orange);
}
.breadcrumb {
    font-family: Arial, sans-serif;
    font-size: 14px;
    background-color: #ffffff;
    padding: 10px 20px;
    border-radius: 5px;
    display: flex;
    margin: 30px;
    align-items: center;
    gap: 5px;
    color: #4a4a4a;
  }

  .breadcrumb a {
    text-decoration: none;
    color: #3f7caf;
  }

  .breadcrumb a:hover {
    text-decoration: underline;
  }

  .breadcrumb .separator {
    color: #999;
    margin: 0 5px;
  }

  .breadcrumb .icon-home {
    font-size: 16px;
    margin-right: 5px;
  }
</style>
    <?php include('headeruser.php'); ?>
    <div class="breadcrumb">
        <i class="fas fa-home icon-home"></i>
        <a href="utilisateur.php" >Accueil</a>
        <span class="separator">›</span>
        <a href="profil.php" >Votre profil</a>
        <span class="separator">›</span>
        <span>Consulter les propositions de votre annonce </span>
    </div>
  <div class="container py-4">
        <!-- Les propositions -->
         <div class="content-column">
            <div class="container">
                <?php
                include('../php/connexion.php');
                $idpropo=$_GET['id'];//id de l'annonce 
                $reqqq=$bdd->prepare("SELECT * FROM annonce a, proposition p
                where a.id_annonce=p.id_annonce
                and p.id_annonce=?") ;
                $reqqq->execute([$idpropo]);
                $propo=$reqqq->fetchAll(PDO::FETCH_ASSOC);
                $nbre=count($propo);//nombre de propositions
                ?>
                <h2 class="title">Propositions reçues : <?= $nbre?></h2>
                <div class="row justify-content-center">
            <div class="row">
            <?php 
                foreach ($propo as $proposition):
                $idd =$proposition['id_p'];
                // Récupérer l'image de l'article proposé en échange
                $reqImg = $bdd->prepare("SELECT image FROM p_images WHERE id_p = ? LIMIT 1");
                $reqImg->execute([$idd]); // Supposons que vous stockez l'ID de l'annonce proposée
                $image = $reqImg->fetch(PDO::FETCH_ASSOC);
                ?>
            <div class="col-sm-6 col-md-4 col-lg-4 mb-4">
                <div class="card h-80 shadow-sm">
                    <a href="produit.php?id=<?= intval($proposition['id_annonce']) ?>" 
                    target="_blank" 
                    class="text-decoration-none position-relative">
                        <?php if($image): ?>
                            <img src="data:image/jpeg;base64, <?= base64_encode($image['image']) ?>" 
                                class="card-img-top img-fluid" 
                                alt="<?= htmlspecialchars($proposition['p_article'] ?? '') ?>">
                        <?php else: ?>
                            <img src="../assets/images/default.png" class="card-img-top img-fluid" alt="Image par défaut">
                        <?php endif; ?>
                        <div class="short_info">
                            <i class="bi bi-geo-alt"></i>
                            <span><?= htmlspecialchars($proposition['p_loc'] ?? '') ?></span>
                            <span class="price" style="font-size: 1.7rem;">
                                <?= htmlspecialchars($proposition['p_prix'] ?? '') ?> 
                                <span style="font-size: 0.6rem;">TND</span>
                            </span>
                        </div>
                    </a>
            
            <div class="card-body pt-0 px-0">
                <div class="px-3 pt-2">
                    <h5 class="card-title mb-1"><?= htmlspecialchars($proposition['p_article'] ?? '') ?></h5>
                </div>
                
                <hr class="mt-1 mx-3">
                
                <!-- Informations sur la proposition -->
                <div class="px-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <small class="fw-semibold">Date proposition:</small>
                        <small class="text-muted"><?= date('d/m/Y', strtotime($proposition['date_proposition'])) ?></small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small class=" fw-semibold">Message:</small>
                        <small class="text-muted"><?= htmlspecialchars($proposition['p_msg'] ?? '') ?></small>
                    </div>
                </div>
                <!-- Boutons Accepter/Refuser -->
                <div class="px-3 pb-3 pt-2 d-flex justify-content-between">
                        <a href="commission.php" name="action" value= "accepter" 
                                class="btn btn-success me-2 flex-grow-1" onclick="return confirmerAcc();">
                            <i class="bi bi-check-circle"></i> Accepter
                        </a>
                        <button type="submit" name="action" value="refuser" 
                                class="btn btn-danger flex-grow-1" onclick="return confirmerRef();">
                            <i class="bi bi-x-circle"></i> Refuser
                        </button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
     </div>
    </div>
</body>
    <?php include('footer.php'); ?>
<script>
        function confirmerAcc() {
          return confirm("Es-tu sûr de vouloir accepter cette proposition ? Des frais seront appliqués .");
        }
        function confirmerRef() {
          return confirm("Es-tu sûr de vouloir refuser cette proposition ?");
        }

    </script>

</html>
          
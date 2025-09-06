<?php
include('../php/connexion.php');
//la section les plus demandés 
$req1=$bdd->query("SELECT * FROM annonce ORDER BY date_creation DESC ");
$a=$req1->fetchAll(PDO::FETCH_ASSOC);
$_SESSION['nouvannonce']=$a;
//la section nos nouveautés 
        $req3=$bdd->prepare("SELECT * FROM annonce ORDER BY date_creation DESC LIMIT 4 ");
        $req3->execute();
        $a4=$req3->fetchAll(PDO::FETCH_ASSOC);
// Marquer les nouvelles annonces (flexible )
$actuel = new DateTime();
foreach($a as &$j) { //passage par adresse &
    $datecrea= new DateTime($j['date_creation']);
    $intervalle = $actuel->diff($datecrea);
    $totalmin = ($intervalle->days * 24 * 60) + ($intervalle->h * 60) + $intervalle->i;
    $j['nouvelle'] = ($totalmin < 1);
}
foreach($a4 as &$q) { //passage par adresse &
    $datecrea= new DateTime($q['date_creation']);
    $intervalle = $actuel->diff($datecrea);
    $totalmin = ($intervalle->days * 24 * 60) + ($intervalle->h * 60) + $intervalle->i;
    $q['nouvelle'] = ($totalmin <200000);
}
unset($k);
unset($j); // Casser la référence :supprimer la référence créée par le & dans la boucle foreach
?>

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
h2 {
  color: var(--dark-blue);
  font-weight: 600;
  margin: 2rem 0 1.5rem;
  position: relative;
  padding-bottom: 10px;
}

h2::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 60px;
  height: 3px;
  background: var(--light-orange);
}
</style>
        <div class="container">
            <div class="row justify-content-center">
                    <div class="row">
                        <h2> Nos nouveautés</h2>
                        <?php foreach ($a4 as $k):
                            $req2 = $bdd->prepare("SELECT image FROM images WHERE id_annonce = ? LIMIT 1");
                            $req2->execute([$k['id_annonce']]);
                            $image=$req2->fetch(PDO::FETCH_ASSOC);
                        ?>
                    <div class="col-sm-6 col-md-4 col-lg-4 mb-4 animate-on-scroll">
                            <div class="card h-80 shadow-sm">
                                
                            <a href="produit.php?id=<?= intval($k['id_annonce']) ?>" 
                                target="_blank" 
                                class="text-decoration-none position-relative">
                                <?php if($image) :?>
                                    <img src="data:image/jpeg;base64, <?= base64_encode($image['image']) ?>" class="card-img-top img-fluid" alt="<?= htmlspecialchars($k['nom_article'])?>" style="transition: transform 0.3s;">
                                    <?php if($k['nouvelle']):?>
                                    <span style="background-color:#003051;color:white;" class="position-absolute top-0 start-0 m-2 badge  d-flex align-items-center">
                                    Nouveau
                                    </span>
                                    <?php endif ;?>
                                    <?php else: ?> <!---recuperer l'image et le convertir-->                                                    
                                    <img src="../assets/images/default.jpg" class="card-img-top img-fluid" alt="Image par défaut">
                                    <?php endif; ?>
                                    <div class="short_info">
                                        <i class="bi bi-geo-alt " ></i>
                                        <span><?= htmlspecialchars($k['localisation'])?></span>
                                        <span class="price" style="font-size: 1.7rem;"><?= htmlspecialchars($k['prix_estime'])?> <span style="font-size: 0.6rem;">TND</span></span>
                                    </div>
                                    <div class="card-img-overlay d-flex align-items-end justify-content-center opacity-0 hover-opacity-100" 
                                         style="transition: opacity 0.3s; background: rgba(0,0,0,0.5);">
                                        <span class="text-white mb-2">Voir les détails</span>
                                    </div>
                                </a>
                                <div class="card-body pt-0 px-0">
                                    <div class="px-3 pt-2">
                                        <h5 class="card-title mb-1"><?= htmlspecialchars($k['nom_article'])?></h5>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="text-warning">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-half"></i>
                                            </div>
                                            <small class="text-muted ms-1">(4.5)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column px-3 pb-2">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Échange avec:</small>
                                            <small class="fw-semibold"><?= htmlspecialchars($k['article_echange'])?></small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">État:</small>
                                            <small class="fw-semibold"><?= htmlspecialchars($k['etat'])?></small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Couleur:</small>
                                            <small class="fw-semibold"><?= htmlspecialchars($k['couleur'])?></small>
                                        </div>
                                    </div>
                                    
                                    <hr class="mt-1 mx-3">
                                    <div class="px-3 pb-3 pt-2">
                                        <a href="propositionEchange.php?id=<?= $k['id_annonce'] ?>" class="btn btn-warning w-100 fw-bold py-2 d-flex align-items-center justify-content-center text-decoration-none">
                                            <i class="bi bi-arrow-repeat me-2" ></i> Proposer un échange
                                        </a>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="row">
                    <h2>Les plus demandés</h2>
                     <?php foreach ($a as $i):
                    $req2 = $bdd->prepare("SELECT image FROM images WHERE id_annonce = ? LIMIT 1");
                    $req2->execute([$i['id_annonce']]);
                    $image=$req2->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <div class="col-sm-6 col-md-4 col-lg-4 mb-4 animate-on-scroll">
                            <div class="card h-100 shadow-sm">
                            <a href="produit.php?id=<?= intval($i['id_annonce']) ?>" 
                                target="_blank" 
                                class="text-decoration-none position-relative">                                    <?php if($image) :?>
                                    <img src="data:image/jpeg;base64, <?= base64_encode($image['image']) ?>" class="card-img-top img-fluid" alt="<?= htmlspecialchars($i['nom_article'])?>" style="transition: transform 0.3s;">
                                    <?php if($i['nouvelle']):?>
                                    <span style="background-color:#003051;color:white;" class="position-absolute top-0 start-0 m-2 badge  d-flex align-items-center">
                                    Nouveau
                                    </span>
                                    <?php endif ;?>
                                    <?php else: ?> <!---recuperer l'image et le convertir-->                                                    
                                    <img src="../assets/images/default.jpg" class="card-img-top img-fluid" alt="Image par défaut">
                                    <?php endif; ?>
                                    <!-- Badge de prix sur l'image style Orchestra -->
                                    <div class="short_info">
                                        <!-- Localisation avec icône -->
                                        <i class="bi bi-geo-alt " ></i>
                                        <span><?= htmlspecialchars($i['localisation'])?></span>
                                        <span class="price" style="font-size: 1.7rem;"><?= htmlspecialchars($i['prix_estime'])?> <span style="font-size: 0.6rem;">TND</span></span>
                                    </div>
                                    <!-- Overlay au survol -->
                                    <div class="card-img-overlay d-flex align-items-end justify-content-center opacity-0 hover-opacity-100" 
                                         style="transition: opacity 0.3s; background: rgba(0,0,0,0.5);">
                                        <span class="text-white mb-2">Voir les détails</span>
                                    </div>
                                </a>
                                <div class="card-body pt-0 px-0">
                                    <div class="px-3 pt-2">
                                        <h5 class="card-title mb-1"><?= htmlspecialchars($i['nom_article'])?></h5>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="text-warning">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-half"></i>
                                            </div>
                                            <small class="text-muted ms-1">(4.5)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column px-3 pb-2">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Échange avec:</small>
                                            <small class="fw-semibold"><?= htmlspecialchars($i['article_echange'])?></small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">État:</small>
                                            <small class="fw-semibold"><?= htmlspecialchars($i['etat'])?></small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Couleur:</small>
                                            <small class="fw-semibold"><?= htmlspecialchars($i['couleur'])?></small>
                                        </div>
                                    </div>
                                    
                                    <hr class="mt-1 mx-3">
                                    <!-- Bouton CTA -->
                                    <div class="px-3 pb-3 pt-2">
                                        <a href="propositionEchange.php?id=<?= $i['id_annonce'] ?>" class="btn btn-warning w-100 fw-bold py-2 d-flex align-items-center justify-content-center text-decoration-none">
                                            <i class="bi bi-arrow-repeat me-2" ></i> Proposer un échange
                                        </a>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                <!-- Colonne principale décalée quand sidebar visible -->
                
                        <!--Article 1-->
                        <div class="col-sm-6 col-md-4 col-lg-4 mb-4 animate-on-scroll">
                            <div class="card h-100 shadow-sm">
                                <a href="produit.php" target="_blank" class="text-decoration-none position-relative">
                                    <img src="../assets/images/7.jpg" class="card-img-top img-fluid" alt="Trotinette électrique" style="transition: transform 0.3s;">
                                    <!-- Badge de prix sur l'image style Orchestra -->
                                    <div class="short_info">
                                        <!-- Localisation avec icône -->
                                        <i class="bi bi-geo-alt " ></i>
                                        <span>Sousse, Tunisie</span>
                                        <span class="price" style="font-size: 1.7rem;">649 <span style="font-size: 0.6rem;">TND</span></span>
                                    </div>
                                    <!-- Overlay au survol -->
                                    <div class="card-img-overlay d-flex align-items-end justify-content-center opacity-0 hover-opacity-100" 
                                         style="transition: opacity 0.3s; background: rgba(0,0,0,0.5);">
                                        <span class="text-white mb-2">Voir les détails</span>
                                    </div>
                                </a>
                                <div class="card-body pt-0 px-0">
                                    <div class="px-3 pt-2">
                                        <h5 class="card-title mb-1">Lunettes Robert Woods</h5>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="text-warning">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-half"></i>
                                            </div>
                                            <small class="text-muted ms-1">(4.5)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column px-3 pb-2">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Échange avec:</small>
                                            <small class="fw-semibold">Bicyclette</small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">État:</small>
                                            <small class="fw-semibold">Jamais porté</small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Couleur:</small>
                                            <small class="fw-semibold">Noir</small>
                                        </div>
                                    </div>
                                    
                                    <hr class="mt-1 mx-3">
                                    <!-- Bouton CTA -->
                                    <div class="px-3 pb-3 pt-2">
                                        <a href="../php/propositionEchange.php" class="btn btn-warning w-100 fw-bold py-2 d-flex align-items-center justify-content-center text-decoration-none">
                                            <i class="bi bi-arrow-repeat me-2"></i> Proposer un échange
                                        </a>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                        
                        <!--Article 2-->
                        <div class="col-sm-6 col-md-4 col-lg-4 mb-4 animate-on-scroll">
                            <div class="card h-100 shadow-sm">
                                <a href="produit.php" target="_blank" class="text-decoration-none position-relative">
                                    <img src="../assets/images/8.jpg" class="card-img-top img-fluid" alt="Trotinette électrique" style="transition: transform 0.3s;">
                                    <!-- Badge de prix sur l'image style Orchestra -->
                                    <div class="short_info">
                                        <!-- Localisation avec icône -->
                                        <i class="bi bi-geo " ></i>
                                        <span>Gabes, Tunisie</span>
                                        <span class="price" style="font-size: 1.7rem;">2,000 <span style="font-size: 0.6rem;">TND</span></span>
                                    </div>
                                    <!-- Overlay au survol -->
                                    <div class="card-img-overlay d-flex align-items-end justify-content-center opacity-0 hover-opacity-100" 
                                         style="transition: opacity 0.3s; background: rgba(0,0,0,0.5);">
                                        <span class="text-white mb-2">Voir les détails</span>
                                    </div>
                                </a>
                                <div class="card-body pt-0 px-0">
                                    <div class="px-3 pt-2">
                                        <h5 class="card-title mb-1">Trottinette électrique</h5>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="text-warning">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-half"></i>
                                            </div>
                                            <small class="text-muted ms-1">(4.5)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column px-3 pb-2">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Échange avec:</small>
                                            <small class="fw-semibold">Moto</small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">État:</small>
                                            <small class="fw-semibold">Neuf</small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Couleur:</small>
                                            <small class="fw-semibold">Noir|Gris</small>
                                        </div>
                                    </div>
                                    
                                    <hr class="mt-1 mx-3">
                                    <!-- Bouton CTA -->
                                    <div class="px-3 pb-3 pt-2">
                                        <a href="propositionEchange.html" class="btn btn-warning w-100 fw-bold py-2 d-flex align-items-center justify-content-center text-decoration-none">
                                            <i class="bi bi-arrow-repeat me-2"></i> Proposer un échange
                                        </a>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                        <!--Article 3-->
                        <div class="col-sm-6 col-md-4 col-lg-4 mb-4 animate-on-scroll">
                            <div class="card h-100 shadow-sm">
                                <a href="page-produit.html" target="_blank" class="text-decoration-none position-relative">
                                    <img src="../assets/images/1.jpg" class="card-img-top img-fluid" alt="Trotinette électrique" style="transition: transform 0.3s;">
                                    <!-- Badge de prix sur l'image style Orchestra -->
                                    <div class="short_info">
                                        <!-- Localisation avec icône -->
                                        <i class="bi bi-geo " ></i>
                                        <span>Sousse, Tunisie</span>
                                        <span class="price" style="font-size: 1.7rem;">1,899 <span style="font-size: 0.6rem;">TND</span></span>
                                    </div>
                                    <!-- Overlay au survol -->
                                    <div class="card-img-overlay d-flex align-items-end justify-content-center opacity-0 hover-opacity-100" 
                                         style="transition: opacity 0.3s; background: rgba(0,0,0,0.5);">
                                        <span class="text-white mb-2">Voir les détails</span>
                                    </div>
                                </a>
                                <div class="card-body pt-0 px-0">
                                    <div class="px-3 pt-2">
                                        <h5 class="card-title mb-1">Tapis roulant Finnlo</h5>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="text-warning">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-half"></i>
                                            </div>
                                            <small class="text-muted ms-1">(4.5)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column px-3 pb-2">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Échange avec:</small>
                                            <small class="fw-semibold">Bicyclette</small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">État:</small>
                                            <small class="fw-semibold">Neuf</small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Couleur:</small>
                                            <small class="fw-semibold">Noir</small>
                                        </div>
                                    </div>
                                    
                                    <hr class="mt-1 mx-3">
                                    <!-- Bouton CTA -->
                                    <div class="px-3 pb-3 pt-2">
                                        <a href="test3.html" class="btn btn-warning w-100 fw-bold py-2 d-flex align-items-center justify-content-center text-decoration-none">
                                            <i class="bi bi-arrow-repeat me-2"></i> Proposer un échange
                                        </a>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                        <!---Article 4-->
                        <div class="col-sm-6 col-md-4 col-lg-4 mb-4 animate-on-scroll">
                            <div class="card h-100 shadow-sm">
                                <a href="page-produit.html" target="_blank" class="text-decoration-none position-relative">
                                    <img src="../assets/images/2.jpg" class="card-img-top img-fluid" alt="Trotinette électrique" style="transition: transform 0.3s;">
                                    <!-- Badge de prix sur l'image style Orchestra -->
                                    <div class="short_info">
                                        <!-- Localisation avec icône -->
                                        <i class="bi bi-geo " ></i>
                                        <span>Manouba, Tunisie</span>
                                        <span class="price" style="font-size: 1.7rem;">15,200 <span style="font-size: 0.6rem;">TND</span></span>
                                    </div>
                                    <!-- Overlay au survol -->
                                    <div class="card-img-overlay d-flex align-items-end justify-content-center opacity-0 hover-opacity-100" 
                                         style="transition: opacity 0.3s; background: rgba(0,0,0,0.5);">
                                        <span class="text-white mb-2">Voir les détails</span>
                                    </div>
                                </a>
                                <div class="card-body pt-0 px-0">
                                    <div class="px-3 pt-2">
                                        <h5 class="card-title mb-1">Voiture Peugeot 206</h5>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="text-warning">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-half"></i>
                                            </div>
                                            <small class="text-muted ms-1">(4.5)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column px-3 pb-2">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Échange avec:</small>
                                            <small class="fw-semibold">KIA picanto</small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">État:</small>
                                            <small class="fw-semibold">20.000km parcourus </small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Couleur:</small>
                                            <small class="fw-semibold">Gris foncé</small>
                                        </div>
                                    </div>
                                    
                                    <hr class="mt-1 mx-3">
                                    <!-- Bouton CTA -->
                                    <div class="px-3 pb-3 pt-2">
                                        <a href="propositionEchange.html" class="btn btn-warning w-100 fw-bold py-2 d-flex align-items-center justify-content-center text-decoration-none">
                                            <i class="bi bi-arrow-repeat me-2"></i> Proposer un échange
                                        </a>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
    <?php if(isset($_SESSION['annonce_cree'])&& $_SESSION['annonce_cree']): ?>
<script>
  document.addEventListener('DOMContentLoaded',function(){
      alert('Votre annonce a été crée avec succès !');
  });
</script>
<?php unset($_SESSION['annonce_cree']); ?>
<?php elseif(isset($_SESSION['form_erreur'])&& $_SESSION['form_erreur']): ?>
<script>
document.addEventListener('DOMContentLoaded',function(){
      alert('Erreur lors de la création de votre annonce !');
  })
</script>
<?php unset($_SESSION['form_erreur']); ?>
<?php endif ?>
</body>
    <!-- Footer -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
    const animElements = document.querySelectorAll('.animate-on-scroll');
    
    // Fonction pour vérifier si un élément est dans la vue
    function checkScroll() {
        animElements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            if (elementPosition < windowHeight - 100) {
                element.style.opacity = '1';
            }
            });
    }
    window.addEventListener('scroll', checkScroll);
    window.addEventListener('load', checkScroll);
    checkScroll();
});
//Pagination
document.addEventListener('DOMContentLoaded', function() {
    const itemsPerPage = 8;
    const allItems = document.querySelectorAll('.col-sm-6 col-md-4 col-lg-3 mb-4'); // Sélectionnez vos éléments à paginer
    const totalPages = Math.ceil(allItems.length / itemsPerPage);
    const paginationContainer = document.getElementById('pagination');
    
    // Fonction pour afficher une page spécifique
    function showPage(page) {
        const startIndex = (page - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        
        // Masquer tous les éléments
        allItems.forEach(item => item.style.display = 'none');
        
        // Afficher seulement les éléments de la page courante
        for (let i = startIndex; i < endIndex && i < allItems.length; i++) {
            allItems[i].style.display = 'block';
        }
        
        // Mettre à jour la pagination active
        updatePaginationUI(page);
    }
    
    // Fonction pour mettre à jour l'UI de pagination
    function updatePaginationUI(currentPage) {
        paginationContainer.innerHTML = '';
        
        // Bouton Précédent
        const prevLi = document.createElement('li');
        prevLi.className = 'page-item' + (currentPage === 1 ? ' disabled' : '');
        prevLi.innerHTML = `
            <a class="page-link" href="#" aria-label="Previous" data-page="${currentPage - 1}">
                <span aria-hidden="true">&laquo;</span>
            </a>
        `;
        paginationContainer.appendChild(prevLi);
        
        // Numéros de page
        for (let i = 1; i <= totalPages; i++) {
            const pageLi = document.createElement('li');
            pageLi.className = 'page-item' + (i === currentPage ? ' active' : '');
            pageLi.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
            paginationContainer.appendChild(pageLi);
        }
        
        // Bouton Suivant
        const nextLi = document.createElement('li');
        nextLi.className = 'page-item' + (currentPage === totalPages ? ' disabled' : '');
        nextLi.innerHTML = `
            <a class="page-link" href="#" aria-label="Next" data-page="${currentPage + 1}">
                <span aria-hidden="true">&raquo;</span>
            </a>
        `;
        paginationContainer.appendChild(nextLi);
        
        // Ajouter les écouteurs d'événements
        document.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const page = parseInt(this.getAttribute('data-page'));
                if (!isNaN(page)) showPage(page);
            });
        });
    }
    
    // Initialiser avec la première page
    showPage(1);
});
    </script> 
</html>
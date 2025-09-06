<?php
include('connexion.php');
session_start();

// Récupérer le terme de recherche
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($search)) {
    header("Location: ../html/accueil.php");
    exit();
}

// Préparation de la requête (exemple pour des annonces)
try {
    $keywords1 =explode(' ', $search);
    $keywords = array_map('strtoupper', $keywords1);
    $query = "SELECT * FROM annonce WHERE ";
    //une boucle sur la chaine ecrite par 
    //l'utilsiateur , on le divise et on compare selon les champs :
    // nom_article , article_echange , couleur , etat , localisation
    // et decrip
    foreach ($keywords as $i => $keyword) {
        if ($i > 0) $query .= " AND ";
        $query .= "(upper(nom_article) LIKE :keyword$i OR upper(descrip)
        OR upper(categorie) LIKE :keyword$i OR upper(couleur) LIKE :keyword$i OR upper(localisation) LIKE :keyword$i
        OR upper(etat) LIKE :keyword$i OR upper(article_echange) LIKE :keyword$i)";
        $params[":keyword$i"] = "%$keyword%";
    }

    $stmt = $bdd->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de recherche : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/utilisateur.css">
    <title>Résultats pour "<?= mb_strtoupper(htmlspecialchars(strtoupper($search))) ?>"</title>
</head>
<style>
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
            background-color: var(--light-orange);
            border-color: var(--light-orange);
            color: white;
        }
        
        .btn-warning:hover {
            background-color: var(--dark-orange);
            border-color: var(--dark-orange);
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
        .breadcrumb {
            font-size: 14px;
            padding: 80px;
            border-radius: 5px;
            display: flex;
            margin: 80px;
            align-items: center;
            gap: 10px;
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
        
        
        /* Video Background */
        .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .video-background video {
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            opacity: 1;
        }
        
        .main-container {
            width: 100%;
            max-width: 1300px;
            margin: 20px auto;
            position: relative;
        }
        
        .content-wrapper {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        
        
        
        .cta-section {
            text-align: center;
            padding: 40px 20px;
            margin: 30px 0;
            background: linear-gradient(135deg, rgba(249, 249, 249, 0.38) 0%, rgba(205, 132, 22, 0.45) 100%);
            border-radius: 8px;
        }
        
        .cta-button {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 12px 30px;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            margin: 10px 0;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(246, 139, 30, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .cta-button:hover {
            background-color: #e07d1a;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(246, 139, 30, 0.4);
        }
        
        .phone-number {
            font-size: 20px;
            font-weight: 700;
            text-align: center;
            margin: 30px 0;
            color: var(--secondary-color);
            background: rgba(255, 255, 255, 0.9);
            padding: 15px 30px;
            border-radius: 30px;
            display: inline-block;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .phone-number i {
            color: var(--primary-color);
            margin-right: 10px;
        }
        
        @media (max-width: 768px) {
            .carousel-item img {
                height: 300px;
            }
            
            .video-background {
                display: none;
            }
            
            body {
                background: url('https://via.placeholder.com/800x600?text=Mobile+Background') center/cover no-repeat fixed;
            }
            
            .category-link {
                margin: 0 10px;
                font-size: 13px;
            }
            
            .content-wrapper {
                margin: 10px;
            }
        }
        .titre {
        color: var(--dark-blue);
        font-weight: 600;
        padding-top:1em;
        margin-left: 2em ;
        position: relative;
        padding-bottom: 10px;
        }

        .titre::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background: var(--light-orange);
        }
    </style>
<body>
    <?php include('../html/headernoctg.php'); ?>
    <!-- Video Background -->
    <div class="video-background">
        <video autoplay muted loop id="bg-video">
            <source src="../assets/images/1.mp4" type="video/mp4">
            Votre navigateur ne supporte pas les vidéos HTML5.
        </video>
    </div>
   
    <div class="main-container">
        <div class="content-wrapper">
            <div class="container">
             <div class="row justify-content-center">
             <div class="breadcrumb">
                <i class="fas fa-home icon-home"></i>
                <a href="../html/accueil.php" >Accueil</a>
                <span class="separator">›</span>
                <span>Proposer votre échange </span>
            </div>
              <div class="row">
                <h2 class="titre">Résultats pour "<?= htmlspecialchars($search) ?>"</h2>
                <?php if (empty($results)): ?>
                    <div class="alert alert-info">Aucun résultat trouvé.</div>
                <?php else: ?>
                <?php foreach ($results as $i): 
                    $req2 = $bdd->prepare("SELECT image FROM images WHERE id_annonce = ? LIMIT 1");
                    $req2->execute([$i['id_annonce']]);
                    $image=$req2->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <div class="col-sm-6 col-md-4 col-lg-3 mb-4 animate-on-scroll">
                            <div class="card h-100 shadow-sm">
                            <a href="produit.php?id=<?= intval($i['id_annonce']) ?>" 
                                target="_blank" 
                                class="text-decoration-none position-relative"> 
                                    <?php if($image) :?>
                                    <img src="data:image/jpeg;base64, <?= base64_encode($image['image']) ?>" class="card-img-top img-fluid" alt="<?= htmlspecialchars($i['nom_article'])?>" style="transition: transform 0.3s;">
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
                <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var video = document.getElementById('bg-video');
            if (typeof video.play === 'function') {
                video.play().catch(error => {
                    console.log("La lecture automatique a été bloquée:", error);
                    video.muted = true;
                    video.play();
                });
            }
        });
    </script>
</body>
<?php include('../html/footer.php'); ?>

</html>
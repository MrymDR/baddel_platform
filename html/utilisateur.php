<?php 
session_start();
include('../php/connexion.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: signup.php");
    exit();
}
    
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BADDEL - le site n°1 d'échange en Tunisie</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #f68b1e;
            --secondary-color: #333;
            --light-bg: #f5f5f5;
            --white: #ffffff;
            --dark-text: #2a2a2a;
            --light-text: #666;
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
        
        
        .category-menu {
            background-color: rgba(245, 245, 245, 0.95);
            padding: 15px 0;
            border-bottom: 1px solid #e1e1e1;
        }
        
        .category-links {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            padding-bottom: 5px;
            scrollbar-width: none;
            justify-content: center;
        }
        
        .category-links::-webkit-scrollbar {
            display: none;
        }
        
        .category-link {
            color: var(--secondary-color);
            text-decoration: none;
            margin: 0 15px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 5px 0;
            position: relative;
        }
        
        .category-link:hover {
            color: var(--primary-color);
        }
        
        .promo-banner {
            background-color: var(--primary-color);
            color: var(--white);
            text-align: center;
            padding: 12px;
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin: 20px auto;
            max-width: 80%;
            border-radius: 5px;
        }
        .navbar {
            background-color: var(--primary-color);
            padding: 12px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            color: var(--white);
            font-weight: 700;
            font-size: 26px;
            letter-spacing: 0.5px;
        }
        .carousel-container {
            max-width: 1300px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .carousel-item img {
            height: 700px;
            object-fit: cover;
            width: auto;
        }
        
        .carousel-control-prev, .carousel-control-next {
            width: 50px;
            height: 50px;
            background-color: rgba(0,0,0,0.3);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.8;
            transition: all 0.3s ease;
        }

        .carousel-control-prev {
            left: 15px; /* Position depuis la gauche */
        }

        .carousel-control-next {
            right: 15px; /* Position depuis la droite */
        }

        .carousel-control-prev:hover, .carousel-control-next:hover {
            background-color: var(--primary-color);
            opacity: 1;
        }
        
        .brand-section {
            background: linear-gradient(135deg, rgba(249, 249, 249, 0.95) 0%, rgba(241, 241, 241, 0.95) 100%);
            padding: 30px;
            text-align: center;
            margin: 25px 0;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .offer-tag {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 26px;
            margin-top: 10px;
        }
        
        .services-container {
            padding: 0 20px;
        }
        
        .service-box {
            border: 1px solid #e1e1e1;
            padding: 25px 15px;
            text-align: center;
            margin: 10px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.95);
            height: 100%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .service-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-color: var(--primary-color);
        }
        
        .service-box i {
            font-size: 30px;
            color: var(--primary-color);
            margin-bottom: 15px;
            display: block;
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
        .toggle-sidebar {
            position: absolute;
            right: -40px;
            top: 20px;
            background: white;
            border: 1px solid #dee2e6;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1001;
            transition: all 0.3s;
          }
          
          .toggle-sidebar:hover {
            background: #f8f9fa;
            transform: scale(1.05);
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
    </style>
</head>
<?php include("sidebar.php"); ?>
<header>
<?php include('headeruser.php'); ?>
</header>
<body>
   
    <div class="main-container">
        <div class="content-wrapper">
            <div class="carousel-container">
                <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="../assets/images/3.gif" class="d-block w-100" alt="Promotion 1">
                        </div>
                        <div class="carousel-item">
                            <img src="../assets/images/4.gif" class="d-block w-100" alt="Promotion 2">
                        </div>
                        <div class="carousel-item">
                            <img src="../assets/images/5.gif" class="d-block w-100" alt="Promotion 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <div class="container services-container">
                <div class="row mb-4">
                    <div class="col-md-4 mb-4">
                        <div class="service-box">
                            <i class="fas fa-undo-alt"></i>
                            <h5>Trouvez vos articles</h5>
                            <p>Proposez des échanges</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="service-box">
                            <i class="fas fa-store"></i>
                            <h5>Echanger sur BADDEL</h5>
                            <p>Créez votre annonce dès maintenant</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="service-box">
                            <i class="fas fa-shield-alt"></i>
                            <h5>Sécurité et authenticité</h5>
                            <p>Trouvez la personne idéale pour échanger</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php include('categorie/test.php');?>
            <?php include('userproducts.php'); ?>
            <?php include('marques.php'); ?>

            <div class="cta-section">
                <h4>Contactez-nous !</h4>
                <div class="text-center">
                <div class="phone-number">
                    <i class="fas fa-phone-alt"></i> 99 999 99
                </div>
            </div>
                <a href="signup.php">
                <button class="cta-button">Inscrivez-vous avec BADDEL!</button>
                </a>
            </div>

            
        </div>
    </div>
    <?php include('footer.php'); ?>
    <style>
        .carousel-control-prev, .carousel-control-next {
            width: 50px;
            height: 50px;
            background-color: rgba(0,0,0,0.3);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.8;
            transition: all 0.3s ease;
        }

        .carousel-control-prev {
            left: 15px; /* Position depuis la gauche */
        }

        .carousel-control-next {
            right: 15px; /* Position depuis la droite */
        }

        .carousel-control-prev:hover, .carousel-control-next:hover {
            background-color: var(--primary-color);
            opacity: 1;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/utilisateur.js"></script>
</body>
</html>
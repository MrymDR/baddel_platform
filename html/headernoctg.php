<?php 
include('../php/connexion.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baddel - Échange et Achat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --orange: #FF7A00;
            --orange-light: #FF9A42;
            --white: #FFFFFF;
            --gray-light: #F8F9FA;
        }
        
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }
        
        /* Top Banner */
        .top-banner {
            background-color: var(--orange);
            color: var(--white);
            text-align: center;
            padding: 12px 0;
            font-weight: 500;
            font-size: 14px;
            letter-spacing: 1px;
            transition: all 0.5s ease;
        }
        
        /* Main Header */
        .main-header {
            background-color: var(--white);
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .logo {
            height: 50px;
            transition: transform 0.3s ease;
        }
        
        .logo:hover {
            transform: scale(1.05);
        }
        
        /* Navigation */
        .main-navigation .nav-link {
            color: #333;
            font-weight: 500;
            padding: 10px 20px;
            margin: 0 5px;
            border-radius: 4px;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        
        .main-navigation .nav-link:hover {
            color: var(--orange);
            background-color: rgba(255, 122, 0, 0.1);
        }
        
        .main-navigation .nav-link.active {
            color: var(--orange);
            font-weight: 600;
        }
        
        /* User Actions */
        .user-actions .btn {
            color: #333;
            font-size: 18px;
            padding: 8px 12px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        
        .user-actions .btn:hover {
            color: var(--orange);
            background-color: rgba(255, 122, 0, 0.1);
        }
        
        /* Search Bar */
        .search-bar {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .search-bar .form-control {
            border: 1px solid #ddd;
            border-radius: 25px 0 0 25px;
            padding: 10px 20px;
            box-shadow: none;
        }
        
        .search-bar .btn {
            background-color: var(--orange);
            color: var(--white);
            border-radius: 0 25px 25px 0;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .search-bar .btn:hover {
            background-color: var(--orange-light);
        }
    </style>
</head>
<body>
    <!-- Top Banner -->
    <div class="top-banner" id="banner">
        <span id="banner-text">+20 POINTS GRATUITS POUR NOS NOUVEAUX CLIENTS</span>
    </div> 
    
    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <div class="row align-items-center">
                <!-- Logo -->
                <div class="col-md-2 text-center text-md-start">
                    <a href="#">
                        <img src="../assets/images/BADDEL (1) (2).png" alt="Baddel" class="logo">
                    </a>
                </div>
                
                <div class="col-md-7">
                <form action="../php/recherche.php" method="GET" class="d-flex search-bar input-group">
                    <input type="text" 
                        name="q" 
                        class="form-control me-2" 
                        placeholder="Rechercher..." 
                        value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                    <button type="submit" class="btn">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                 </div>
                
                <!-- User Actions -->
                <div class="col-md-3 text-end">
                <?php if (isset($_SESSION['user_id'])) :?>                   
                    <div class="user-actions">
                        <a href="historique.php" class="btn" title="Historique">
                            <i class="fas fa-history"></i>
                        </a>
                        <a href="logout.php" class="btn" title="Déconnexion">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </a>
                    </div>
                    <?php else: ?>
                    <div class="user-actions">
                    <a href="register.php" class="btn" title="Inscription">
                        <i class="fas fa-user-plus"></i> Inscription
                    </a>
                    <a href="login.php" class="btn" title="Se connecter">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </a>
                    </div>
                    <?php endif;?>

                </div>
            </div>
        </div>
    </header>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const banner = document.getElementById('banner-text');
        const messages = [
            "+20 POINTS GRATUITS POUR NOS NOUVEAUX CLIENTS",
            "LIVRAISON GRATUITE À PARTIR DE 100DT",
            "ÉCHANGEZ VOS ANCIENS APPAREILS CONTRE DU CRÉDIT"
        ];
        let i = 0;

        setInterval(() => {
            banner.style.opacity = 0;
            setTimeout(() => {
                i = (i + 1) % messages.length;
                banner.textContent = messages[i];
                banner.style.opacity = 1;
            }, 500);
        }, 3000);
    </script>
</body>
</html>
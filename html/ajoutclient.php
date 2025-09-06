<?php 
include("connexion.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootsrap/bootstrap-5.0.2-dist/css/boostrap.min.css">
    <link rel="stylesheet" href="../css/tajbra.css">
    <script src="../js/test.js"></script>
</head>
<body>

<header>
        <div class="top-banner">
            LIVRAISON GRATUITE À PARTIR DE 99€ D'ACHAT
        </div>
    
        <div class="info-bar">
            <div class="phone-number">APPELEZ LE 52 402 060</div>
            <div> <a href="gererclient.php" id="retourner"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-square-fill" viewBox="0 0 16 16">
                    <path d="M0 14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2zm4.5-6.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5a.5.5 0 0 1 0-1"/>
                    </svg><i class="bi bi-arrow-right-square-fill"></i>Retourner</a></div>
            
        </div>
    
        <div class="search-area">
            <div class="search-container">
                <input type="text" placeholder="Rechercher des produits...">
                <input type="button" value="rechercher"  class="search-btn">
            </div>
        </div>
    </header> 
    
    <nav class="main-navigation">
        <div class="nav-wrapper">
            <div class="logo">
                <img src="baddel.png" alt="Logo" class="logo">
            </div>
            <ul class="menu">
                <li><a href="acceuil.html">ACCUEIL</a></li>
                <li><a href="#">TÉLÉPHONE</a></li>
                <li><a href="#">VÉHICULE</a></li>
                <li><a href="#">PC</a></li>
                <li><a href="#">CASQUE</a></li>
                <li><a href="#" class="promo-link">EN PROMOTION</a></li>
            </ul>
        </div>
    </nav>
    <div class="login-box">
        <div class="login-snip">
           
		<input id="tab-2" type="radio" name="tab" class="sign-up"><label for="tab-2" class="tab">Inscription</label>
            <div class="login-space">

                <form class="sign-up-form" action="try.php" method="post">
                    <div class="group">
                        <label for="nom" class="label">Nom</label>
                        <input  type="text" id="nom" name="nom" class="input" placeholder="Créez votre nom"  value=""require required maxlength="10">
                    </div>
                    <div class="group">
				        <label for="preom" class="label">Prénom</label>
					    <input  type="text" id="prenom" name="prenom"  class="input" placeholder="Créez votre prénom" required  maxlength="10">
				    </div>
					<div class="group">
                        <label for="mail" class="label">Adresse Email</label>
                        <input type="email"  name="mail" id="mail" class="input" placeholder="Entrez votre addresse email" required>
                    </div>
                    <div class="group">
                        <label for="pass" class="label">Mot de passe</label>
                        <input type="password" id="pass" name="pass"  class="input" data-type="password" placeholder="Créez votre Mot de passe" required  minlength="6">
                    </div>
                    <div class="group">
                        <label for="conpass" class="label">Confirmer  votre Mot de passe</label>
                        <input type="password" id="conpass" name="conpass"  class="input" data-type="password" placeholder="Confirmez votre Mot de passe" required  mailength="6">
                    </div>
                    <div class="group">
                        <label for="tel" class="label">Entrze votre numéro de téléphone</label>
                        <input type="tel" id="tel" name="tel"  class="input" placeholder="Entrez votre numéro de téléphone" required pattern="[0-9]{8}" maxlength="8">
                    </div>
                     <div class="group">
                        <input type="submit" class="button" value="S'inscrire">
                    </div>
                    <div class="hr"></div>
               </form>
                   
         
            </div>
        </div>
    </div>
    <footer class="footer">
        <div class="footer-container">
          <div class="footer-logo">
            <img src="baddel.png" alt="Logo" height="80">
            <p>Plateforme d'échange sécurisée et simple en Tunisie.</p>
          </div>
          <div class="footer-links">
            <h3>Navigation</h3>
            <ul>
              <li><a href="#">Accueil</a></li>
              <li><a href="#">À propos</a></li>
              <li><a href="#">Contact</a></li>
              <li><a href="#">FAQ</a></li>
            </ul>
          </div>
          <div class="footer-contact">
            <h3>Contact</h3>
            <p>Email : contact@baddel.tn</p>
            <p>Téléphone : +216 00 000 000</p>
          </div>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2025 BADDEL. Tous droits réservés.</p>
        </div>
      </footer>
</body>
</html>
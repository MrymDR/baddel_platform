<?php 
 include("connexion.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion des administrateurs</title>
    <link rel="stylesheet" href="../css/signup.css">
    <script src="../js/test.js"></script>

</head>
<body>
<header>
<!-- Logo -->
    <header class="main-header">
        <div class="container">
            <div class="row align-items-center">
    <div class="col-md-2 text-center text-md-start">
        <a href="#">
            <img src="../assets/images/BADDEL (1) (2).png" alt="Baddel" class="logo">
        </a>
    </div>
</div>
</div>

</header>
<div class="messages">
        <?php
        if (isset($_GET['error'])) {
            $error = $_GET['error'];
            if ($error === 'email_exists') {
                echo '<div class="alert alert-danger">Cet email est déjà utilisé. Veuillez en choisir un autre.</div>';
            } elseif ($error === 'database') {
                echo '<div class="alert alert-danger">Une erreur technique est survenue. Veuillez réessayer.</div>';
            }
        }
    
        if (isset($_GET['success']) && $_GET['success'] == '1') {
            echo '<div class="alert alert-success">Inscription réussie ! Connectez-vous et commencez l\'aventure avec BADDEL !</div>';
        }
        if (isset($_GET['error']) && $_GET['error'] == 'auth') {
            echo '<div class="alert alert-danger">Vérifier votre e-mail et/ou votre mot de passe !</div>';
        }
        ?>
    </div>
        <h2 class="tit">Bienvenue chez l'espace Admin ,Connectez-vous dès maintenant ! </h2>
<div class="login-box">
        <div class="login-snip">
            <input id="tab-1" type="radio" name="tab" class="sign-in " checked><label for="tab-1" class="tab">Connexion </label>
		    <input id="tab-2" type="radio" name="tab" class="sign-up"><label for="tab-2" class="tab"></label>
            <div class="login-space">
                 <form  action="verifconnadmin.php" method="post" class="login">
					<div class="group">
                        <label for="mail" class="label">Adresse Email</label>
                        <input type="email" id="mail" name="mailadmin"  class="input" placeholder="Entrez votre addresse email"  required>
                    </div>
                    <div class="group">
                        <label for="pass" class="label">Mot de passe</label>
                        <input  type="password" id="pass" name="passadmin"  class="input" data-type="password" placeholder="Entrez votre Mot de passe" required>
                    </div>
                    <div class="group">
                        <input type="submit" class="button" value="Se connecter">
                    </div>
                    <div class="hr"></div>
                </form>
                          
            </div>
        </div>
    </div>
 

    
</body>
</html>
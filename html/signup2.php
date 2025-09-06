<?php
include("../php/connexion.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connectez-vous maintenant à BADDEL</title>
    <link rel="stylesheet" href="../css/signup.css">
    <script src="../js/test.js"></script>
   
</head>
<body>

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
    
    <h2 class="tit">Connectez-vous dès maintenant ! </h2>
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
    <div class="login-box">
        <div class="login-snip">
            <input id="tab-1" type="radio" name="tab" class="sign-in" checked ><label for="tab-1" class="tab">Connexion</label>
            <input id="tab-2" type="radio" name="tab" class="sign-up"><label for="tab-2" class="tab">Inscription</label>
            
            <div class="login-space">
                <!---sign up --->
                <form class="sign-up-form" id="signin" action="login2.php" method="post" onsubmit="return validerMotDePasse()">
                    <div class="group">
                        <label for="nom" class="label">Nom</label>
                        <input type="text" id="nom" name="nom" class="input" placeholder="Créez votre nom" required maxlength="10">
                    </div>
                    <div class="group">
                        <label for="prenom" class="label">Prénom</label>
                        <input type="text" id="prenom" name="prenom" class="input" placeholder="Créez votre prénom" required maxlength="10">
                    </div>
                    
                    <div class="group">
                        <label for="mail" class="label">Adresse Email</label>
                        <input type="email" name="mail" id="mails" class="input" placeholder="Entrez votre addresse email" value="" required>
                    </div>
                    <div class="group">
                        <label for="pass" class="label">Mot de passe</label>
                        <input type="password" id="passs" name="pass" class="input" placeholder="Créez votre Mot de passe" required minlength="6">
                    </div>
                    <div class="group">
                        <label for="conpass" class="label">Confirmer votre Mot de passe</label>
                        <input type="password" id="conpasss" name="conpass" class="input" placeholder="Confirmez votre Mot de passe" required minlength="6">
                    </div>
                    <div class="group">
                        <label for="tel" class="label">Votre numéro de téléphone</label>
                        <input type="tel" id="tels" name="tel" class="input" placeholder="Entrez votre numéro de téléphone" required pattern="[0-9]{8}" maxlength="8">
                    </div>
            
                    <div class="group">
                        <input type="submit" class="button" value="S'inscrire">
                    </div>
                    <div class="hr"></div>
                </form>
                
                <!---login --->
                <form action="login.php" method="post" class="login">
                    <div class="group">
                        <label for="mail" id="signup" class="label">Adresse Email</label>
                        <input type="email" name="mail_log" class="input" placeholder="Entrez votre addresse email" required>
                    </div>
                    <div class="group">
                        <label for="pass" class="label">Mot de passe</label>
                        <input type="password" id="pass" name="pass_log" class="input" data-type="password" placeholder="Entrez votre Mot de passe" required>
                    </div>
                    <div class="group">
                        <input type="submit" class="button" value="Se connecter">
                    </div>
                    <div class="hr"></div>
                    <div class="foot">
                    <a href="connadmis.php" class="admin-btn">
                        <i class="fas fa-user-cog"></i> Espace Admin
                    </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
    </body>
</html>
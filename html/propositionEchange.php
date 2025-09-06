<?php 
include('../php/connexion.php');
session_start();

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
    <title>Proposez votre échange</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/creationEchange.css">
    <link rel="stylesheet" href="../assets/dist/css/bootstrap.min.css" >
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .article-card {
      border: 1px solid #dee2e6;
      border-radius: 0.375rem;
      background-color: #f8f9fa;
    }
    .article-img {
      max-width: 100%;
      height: auto;
      border-radius: 0.25rem;
    }
    .text-warning {
      color: #ffc107 !important;
    }
    .form-container {
      padding: 2rem;
      background-color: white;
      border-radius: 0.375rem;
      box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
    }
    .montant-negatif {
      color: #dc3545;
    }
    .montant-positif {
      color: #28a745;
    }
    .hero {
    background: url('../assets/images/bg1.gif') no-repeat center center;
    background-size: cover;
    height: 600px;
    width: 90%;
    margin: 30px 30px 30px 60px ; /* centre horizontalement */
    border-radius: 20px; /* coins arrondis */
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); /* ombre douce */
    color: white;
    position: relative; 
  }
  </style>
</head>
<?php include('headernoctg.php'); ?>
  <!-- cover up-->
<body>
  <img class="hero" src="../assets/images/bg1.gif">
  <div class="breadcrumb">
    <i class="fas fa-home icon-home"></i>
    <a href="utilisateur.php" >Accueil</a>
    <span class="separator">›</span>
    <span>Proposer votre échange </span>
  </div>
  <div class="container py-4">
    
    <div class="row">
    <?php
    //des msgs d'erreur 7lowinn
      if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
        unset($_SESSION['error']);
    }
    
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">'.$_SESSION['success'].'</div>';
        unset($_SESSION['success']);
    } 
      ?>
      <!-- Partie gauche - Formulaire -->
      <div class="col-md-8">
        <div class="form-container">
        <?php 

        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            $_SESSION['error'] = "ID d'annonce manquant ou invalide";
            exit;
        }
        $id_annonce = $_GET['id'] ; // récupère l'id dans l'URL actuelle
        $reqq=$bdd->prepare("SELECT * FROM annonce WHERE id_annonce=?");
        $reqq->execute([$id_annonce]);
        $req=$reqq->fetch(PDO::FETCH_ASSOC);
        if (!$req) {
          $_SESSION['error'] = "Annonce introuvable";
          exit;
      }
        ?>
          <form id="formEchange" method="POST" action="../php/proposition.php?id=<?= $id_annonce ?>" enctype="multipart/form-data">
            <div class="mb-4 text-center d-flex justify-content-center align-items-left gap-4">
                <h2 class="section-title">Proposez votre article d'échange</h2>
                </div>
            <div class="mb-3">
              <label for="articlePropose" class="form-label">Votre article proposé</label>
              <input type="text" class="form-control" name="article" id="articlePropose" placeholder="Nom de votre article" >
            </div>
            
            <div class="mb-3">
              <label for="prixPropose" class="form-label">Prix estimé de votre article (DT)</label>
              <input type="number" class="form-control" name="prix" id="prixPropose" oninput="calculerMontantRestant()">
            </div>
            
            <div class="mb-3">
              <label for="montantRestant" class="form-label">Montant restant (DT)</label>
              <input type="number" class="form-control"  id="montantRestant" readonly  >
            </div>
            
            <div class="mb-3">
              <label for="message" class="form-label">Message complémentaire</label>
              <textarea class="form-control" id="message" name="message" rows="5" placeholder="Expliquez les détails de votre proposition d'échange..." ></textarea>
            </div>
            <div class="mb-4 ">
                <label for="loc" class="form-label" >Localisation</label>
                <input id="loc" text class="form-control" name="loc" placeholder="Intilaka">
            </div>
            <div class="mb-3">
              <label for="photos" class="form-label">Photos de votre article (max 3)</label>
              <input type="file" class="form-control" id="photos" name="imagesupp[]" multiple accept="image/*" onchange="limiteImages(this)">
            </div>
            <div class="d-flex justify-content-center align-items-center" style="gap: 10px;">
                <a href="utilisateur.php" class="btn btn-success" style="background-color: #3F7CAF; flex: 1;">
                    
                    <i class="bi bi-arrow-left me-2"></i> Retour
                    </a>
                <button id="submitB" type="submit" class="btn btn-warning py-2 fw-bold" style="background-color: #ffc107
; flex: 2;">
                    <i class="bi bi-send-fill me-2"></i> Envoyer la proposition
                  </button>
               
            </div>
            
          </form>
        </div>
      </div>
      
      <!-- Partie droite - Détails de l'article cliqué -->
       <!---->
      <div class="col-md-4">
        <div class="article-card p-3 sticky-top" style="top: 20px;">
          <div class="px-0 pt-0">
            <h5 class="card-title mb-1"><?= $req["nom_article"]?></h5>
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
          <div class="d-flex flex-column px-0 pb-0">
            <div class="d-flex justify-content-between">
              <small class="text-muted">Échange avec:</small>
              <small class="fw-semibold"><?= htmlspecialchars($req['article_echange'])?></small>
            </div>
            <div class="d-flex justify-content-between">
              <small class="text-muted">État:</small>
              <small class="fw-semibold"><?= htmlspecialchars($req["etat"])?></small>
            </div>
            <div class="d-flex justify-content-between">
              <small class="text-muted">Couleur:</small>
              <small class="fw-semibold"><?= htmlspecialchars($req["couleur"])?></small>
            </div>
            <div class="d-flex justify-content-between mt-2">
              <span class="fw-bold">Prix:</span>
              <span class="text-success fw-bold" data-prix="<?= htmlspecialchars($req["prix_estime"])?>" id="prixestime2"><?= htmlspecialchars($req["prix_estime"])?> DT</span>
            </div>
          </div>
          <hr class="mt-2 mb-2">
          <small class="text-muted">Date de publication: <?= htmlspecialchars($req["date_creation"])?></small>
        </div>
      </div>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/propositionEchange.js"></script>
</body>
<?php  include('footer.php'); ?>

</html>
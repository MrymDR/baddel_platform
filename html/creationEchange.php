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
  <!--mobiiiile-->
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, minimum-scale=1.0">
  <!--preload-->
  <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Créer une annonce d'échange</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../css/creationEchange.css">
  <link rel="stylesheet" href="../assets/dist/css/bootstrap.min.css" >
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <!-- Popup -->
<div id="popup" class="popup-overlay" >
  <div class="popup-content">
      <span class="close-popup" onclick="closePopup()">&times;</span>
      <div class="annonce-container">
          <div class="annonce-image" id="annonceimg">
              <div class="gallery">
                  <div class="gallery__item gallery__item--1">
                       <i class="gallery__icon fas fa-image"></i> 
                  </div>
                  <div id="img5preview" class="gallery__item gallery__item--2">
                      <i class="gallery__icon fas fa-image"></i>
                  </div>
                  <div id="img4preview" class="gallery__item gallery__item--3">
                      <i class="gallery__icon fas fa-image"></i>
                  </div>
                  <div id="img3preview" class="gallery__item gallery__item--4">
                      <i class="gallery__icon fas fa-image"></i>
                  </div>
                  <div id="img2preview" class="gallery__item gallery__item--5">
                      <i class="gallery__icon fas fa-image"></i>
                  </div>
                  <div id="img1preview" class="gallery__item gallery__item--6">
                      <i class="gallery__icon fas fa-image"></i>
                  </div>
              </div>
          </div>
          <div class="annonce-content">
              <h1 id="nompreview" class="annonce-title">[Votre article d'échange]</h1>
              <div id="note" style="color: #cccccc; font-size: 24px;">★★★★★</div>
              <p class="annonce-description">
                  <strong style="color: #555;"> Prix estimé : <h2 ><span id="prixprev" style="color: #FC9100;">0 </span><span style="color: #FC9100;">DT</span ></h2></strong> 
              </p>
              <span id="catpreview"  class="annonce-type">[Catégorie]</span>
              <p  class="annonce-description">
                  <strong style="color: #555;"> Echange avec : <span id="artpreview" style="color: #003051;"> [Article à échanger]</span> </strong> 
              </p>
              <div class="toggle-container" id="descriptionToggle">
                  <div class="toggle-header">
                      <span class="toggle-icon">▼</span>
                      <span  >&nbsp; Description et détails</span>
                  </div>
                  <div class="toggle-content">
                      <p id="despreview">Ajoutez ici une description complète de ce que vous proposez et de ce que vous recherchez. Décrivez les caractéristiques principales, l'état, les particularités, et toute information utile pour votre échange.</p>
                  </div>
              </div>
              
              <div class="annonce-details">
                  <div class="detail-item">
                      <div class="detail-label">Disponible en</div>
                          
                      <span style="display: inline-flex; align-items: center;">
                        <i class="fas fa-map-marker-alt" style="color: #3F7CAF; margin-right: 5px;"></i>
                        <span id="locpreview">[Localisation]</span>
                      </span>
                        
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>

<?php include('headeruser.php'); ?>
<!-- cover up-->
  <img class="hero" src="../assets/images/bg2.gif">

  <!-- barre de navigaion-->
</section>
<div class="breadcrumb">
  <i class="fas fa-home icon-home"></i>
  <a href="utilisateur.php" >Accueil</a>
  <span class="separator">›</span>
  <span>Créer votre propre annonce</span>
</div>
<i class="fas fa-eye preview-icon" id="previewBtn"></i>

<!--form principal-->
  <form id="formcreation" method="post" action="../php/creation.php" name="formcreation" enctype="multipart/form-data">
  <div class="container d-flex justify-content-center">
    <div class="form-container shadow rounded">
      <div class="mb-4 text-center d-flex justify-content-center align-items-center gap-4">
        <h2 class="section-title">Remplissez votre annonce</h2>
      </div>
        <h5 class="mb-3"><i class="bi bi-shop" style="font-size: 2rem; color: #FC9100;"></i>&nbsp;Informations sur l'échangeur</h5>
        <br>  
    <!-- Détails de l'echangeur-->
    <div class="row g-3">
      <div class="col-sm-6">
        <label for="firstName" class="form-label">Nom</label>
        <input type="text" class="form-control" id="firstName" placeholder="" value="" >
        <div class="invalid-feedback">
          Le champ nom est obligatoire .
        </div>
      </div>
      <div class="col-sm-6">
        <label for="lastName" class="form-label">Prénom</label>
        <input type="text" class="form-control" id="lastName" placeholder="" value="" >  
      </div>
      <div class="col-12">
        <label for="email" class="form-label">Email <span class="text-muted">(Facultatif)</span></label>
        <input type="email" class="form-control" id="email" placeholder="nom@baddel.tn">
      </div>
      <div class="col-md-5">
        <label for="pays" class="form-label">Pays</label>
        <select class="form-select" id="pays" >
          <option value="">Choisir...</option>
          <option>Tunisia</option> <!--En JS-->
        </select>
      </div>
      <div class="col-md-4">
        <label for="ville" class="form-label">Ville</label>
        <select class="form-select" id="ville" >
          <option value="">Choisir...</option>
          <option>Manouba</option>
        </select>
      </div>
      <div class="col-md-3">
        <label for="zip" class="form-label">Code Zip</label>
        <input type="text" class="form-control" id="zip" placeholder="6010" >
      </div>
    </div>
  <hr>
  <!--Détails de l'article -->
  <div class="row g-3">
    <h5 class="mb-3"><i class="bi bi-box-seam" style="font-size: 2rem; color: #FC9100;"></i>&nbsp; Détails de l'article</h5>
    <br>  
    <div class="mb-3">
      <label for="nomarticle" class="form-label">Nom de l'article à échanger</label>
      <input type="text" name="nom_article" class="form-control" id="nomarticle" placeholder="Tapis roulant électrique">
      <div class="invalid-feedback">
        Le nom de l'article est obligatoire.
      </div>
    </div>
    <div class="mb-3">
      <label for="categorie" class="form-label">Catégorie </label>
      <select id="categorie" name="categorie" class="form-select">
        <option value="" selected >Choisissez une catégorie</option>
        <option value="Véhicules">Véhicules</option>
        <option value="Électroménager">Électroménager</option>
        <option value="Sport & Fitness">Sport & Fitness</option>
        <option value="Meubles">Meubles</option>
        <option value="Vêtements">Vêtements</option>
        <option value="Jeux & Loisirs">Jeux & Loisirs</option>
        <option value="Autre">Autre</option> 
      </select>
    </div>
    <div class="mb-4">
      <label for="artechange" class="form-label">Echange avec </label>
      <input id="artechange" name="article_echange" type="text" class="form-control" placeholder="Bicyclette">
    </div>
    <!-- Champ principal : Photo principale -->
    <div class="mb-4">
      <label class="form-label">Photo principale de l'article</label>
      <div class="dropzone">
        <i class="bi bi-cloud-arrow-down"></i>
        <p class="mt-3" >Glissez-déposez votre photo ici ou cliquez pour importer</p>
        <input id="imageprinc" name="imageprinc" type="file" class="form-control mt-2" accept="image/*" style="opacity: 0; position: absolute; top: 0; left: 0; width: 100%; height: 100%; cursor: pointer;">
      </div>
    </div>
    <!-- Champ : Photos de description -->
    <div class="mb-4">
      <label for="imagesupp" class="form-label">Importer jusqu'à 5 photos supplémentaires<span class="text-muted">(Facultatif)</span></label>
      <input id="imagesupp" name="imagesupp[]" type="file" class="form-control" accept="image/*" multiple onchange="limiteImages(this)">
      <small class="form-text text-muted">Formats acceptés : JPG, PNG. Maximum : 5 images.</small>
    </div>
    <div class="d-flex justify-content-between">  
    <div class="col-md-5">
        <label for="etat" class="form-label">État</label>
        <input type="text" name="etat" class="form-control" id="etat" placeholder="Neuf , peu utilisé , 2 fois utilisé ..." >
    </div>
    <div class="col-md-5">
        <label for="couleur" class="form-label">Couleur</label>
        <input type="text" name="couleur" class="form-control" id="couleur" placeholder="Rouge" >
    </div>
    </div>
    <label for="description" class="form-label">Description </label>
    <div class="form-floating">
      <textarea name="descrip" class="form-control" placeholder="Captivez votre client par une description précise et détaillée ..." id="description" style="height: 100px"></textarea>
    </div>
  <!-- Section : Prix estimé -->
  <div class="mb-4 text-center d-flex justify-content-left align-items-center gap-4">
    <label for="prixestime" class="form-label " >Prix estimé (DT)</label>
    <input type="range" name="prix_estime" class="form-range custom-range" style="width: 40%;" min="10" max="10000" step="10" id="prixestime" value="10" oninput="prixOutput.value = prixestime.value" >
    <output id="prixOutput">10</output> DT
    <div class="invalid-feedback" ></div>
  </div>  
  <!-- Section : Localisation -->
  <div class="mb-4 ">
    <label for="loc" class="form-label" >Localisation</label>
    <input id="loc" name="localisation" type="text" class="form-control" placeholder="Lafayette">
  </div>
  <div class="d-flex justify-content-center align-items-center" style="gap: 10px;">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
      <a href="accueil.php" class="btn btn-success" style="background-color: #3F7CAF; flex: 1;">
      <i class="bi bi-arrow-left me-2"></i> Retour</a>
      <button id="submitB" type="submit" class="btn btn-success" style="background-color: #004792; flex: 2;">
      <i class="bi bi-send"></i> Publier l’annonce
      </button>
    </div>
</div>
</div>  
  </div>
  </div>
  <script src="../js/creationEchange.js" defer></script>

</form>
<?php  include('footer.php'); ?>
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
</html>

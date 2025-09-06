<?php
session_start();
include('connexion.php');

// Récupérer l'ID de l'annonce depuis l'URL
$id_annonce = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_annonce <= 0) {
    die("ID d'annonce invalide.");
}

// Récupérer les données de l'annonce + ID client 
try {
  $stmt = $bdd->prepare("SELECT a.*, c.id_client 
                          FROM client c
                          JOIN annonce a ON c.id_client = a.id_client
                          WHERE a.id_annonce= ?");
    $stmt->execute([$id_annonce]);
    $annonce = $stmt->fetch(PDO::FETCH_ASSOC);
    
    
    if (!$annonce) {
        $_SESSION['error'] = "Annonce introuvable";
        header("Location: ../html/profil.php");
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur de base de données";
    header("Location: ../html/profil.php");
    exit;
}

// Traitement du formulaire de modification
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Récupération et nettoyage des données
        $nom_article = htmlspecialchars($_POST['nom_article']);
        $categorie = htmlspecialchars($_POST['categorie']);
        $article_echange = htmlspecialchars($_POST['article_echange']);
        $etat = htmlspecialchars($_POST['etat']);
        $couleur = htmlspecialchars($_POST['couleur']);
        $descrip = htmlspecialchars($_POST['descrip']);
        $prix_estime = floatval($_POST['prix_estime']);
        $localisation = htmlspecialchars($_POST['localisation']);

        // Mise à jour dans la base
        $stmt = $bdd->prepare("UPDATE annonce SET 
                             nom_article = ?,
                             categorie = ?,
                             article_echange = ?,
                             etat = ?,
                             couleur = ?,
                             descrip = ?,
                             prix_estime = ?,
                             localisation = ?
                             WHERE id_annonce = ?");
        
        $stmt->execute([$nom_article, $categorie, $article_echange, $etat, $couleur, 
                       $descrip, $prix_estime, $localisation, $id_annonce]);
        
        $_SESSION['success'] = "Annonce mise à jour avec succès";
        header("Location: ../html/profil.php?id=".$annonce['id_client']);
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur lors de la mise à jour: ".$e->getMessage();
        header("Location: modificationEch.php?id=".$id_annonce);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <!-- Meta tags et liens CSS comme dans votre fichier original -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, minimum-scale=1.0">
  <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style">
  <meta charset="UTF-8">
  <title>Modifier une annonce d'échange</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../css/creationEchange.css">
  <link rel="stylesheet" href="../assets/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <?php include('../html/headernoctg.php'); ?>

  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1 class="hero-title animate__animated animate__fadeInUp">
            Modifier votre <span class="highlight">annonce d'échange</span>
          </h1>
        </div>
      </div>
    </div>
  </section>

  <div class="breadcrumb">
    <i class="fas fa-home icon-home"></i>
    <a href="../html/utilisateur.php">Accueil</a>
    <span class="separator">›</span>
    <span>Modifier votre annonce</span>
  </div>

  <!-- Messages d'erreur/succès -->
  <?php if (isset($_SESSION['error'])): ?>
    <div class="container mt-3">
      <div class="alert alert-danger alert-dismissible fade show">
        <?= htmlspecialchars($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
    <?php unset($_SESSION['error']); ?>
  <?php endif; ?>

  <?php if (isset($_SESSION['success'])): ?>
    <div class="container mt-3">
      <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
    <?php unset($_SESSION['success']); ?>
  <?php endif; ?>

  <!-- Formulaire de modification -->
  <form id="formModification" method="post" enctype="multipart/form-data">
      <div class="row justify-content-center"> <!-- Ajout de cette ligne pour centrer -->
        <div class="col-lg-8"> 
          <div class="form-container shadow rounded">
            <div class="mb-4 text-center d-flex justify-content-center align-items-left gap-4">
              <h2 class="section-title">Modifier votre annonce</h2>
            </div>

        <!-- Détails de l'article -->
            <div class="row g-3">
          <h5 class="mb-3"><i class="bi bi-box-seam" style="font-size: 2rem; color: #FC9100;"></i>&nbsp; Détails de l'article</h5>
          <br>  
          <div class="mb-3">
            <label for="nomarticle" class="form-label">Nom de l'article à échanger</label>
            <input type="text" name="nom_article" class="form-control" id="nomarticle" 
                   value="<?= htmlspecialchars($annonce['nom_article'] ?? '') ?>"  required>
          </div>

          <div class="mb-3">
            <label for="categorie" class="form-label">Catégorie</label>
            <select id="categorie" name="categorie" class="form-select" required>
              <option value="">Choisissez une catégorie</option>
              <option value="Véhicules" <?= ($annonce['categorie'] == 'Véhicules') ? 'selected' : '' ?>>Véhicules</option>
              <option value="Électroménager" <?= ($annonce['categorie'] == 'Électroménager') ? 'selected' : '' ?>>Électroménager</option>
              <option value="Sport & Fitness" <?= ($annonce['categorie'] == 'Sport & Fitness') ? 'selected' : '' ?>>Sport & Fitness</option>
              <option value="Meubles" <?= ($annonce['categorie'] == 'Meubles') ? 'selected' : '' ?>>Meubles</option>
              <option value="Vêtements" <?= ($annonce['categorie'] == 'Vêtements') ? 'selected' : '' ?>>Vêtements</option>
              <option value="Jeux & Loisirs" <?= ($annonce['categorie'] == 'Jeux & Loisirs') ? 'selected' : '' ?>>Jeux & Loisirs</option>
              <option value="Autre" <?= ($annonce['categorie'] == 'Autre') ? 'selected' : '' ?>>Autre</option> 
            </select>
          </div>

          <div class="mb-4">
            <label for="artechange" class="form-label">Échange avec</label>
            <input id="artechange" name="article_echange" type="text" class="form-control" 
                   value="<?= htmlspecialchars($annonce['article_echange'] ?? '') ?>" required>
          </div>

          <!-- Photos (vous devrez ajouter la logique pour afficher les images existantes) -->
          <div class="mb-4">
            <label for="imagesupp" class="form-label">Photos de l'article</label>
            <!-- Afficher les images existantes ici -->
            <input id="imagesupp" name="imagesupp[]" type="file" class="form-control" accept="image/*" multiple>
          </div>

          <div class="d-flex justify-content-between">
            <div class="col-md-5">
              <label for="etat" class="form-label">État</label>
              <input type="text" name="etat" class="form-control" id="etat" 
                     value="<?= htmlspecialchars($annonce['etat'] ?? '') ?>">
            </div>
            <div class="col-md-5">
              <label for="couleur" class="form-label">Couleur</label>
              <input type="text" name="couleur" class="form-control" id="couleur" 
                     value="<?= htmlspecialchars($annonce['couleur'] ?? '') ?>">
            </div>
          </div>

          <label for="description" class="form-label">Description</label>
          <div class="form-floating">
            <textarea name="descrip" class="form-control" id="description" style="height: 100px"><?= htmlspecialchars($annonce['descrip'] ?? '') ?></textarea>
          </div>

          <!-- Prix estimé -->
          <div class="mb-4 text-center d-flex justify-content-left align-items-center gap-4">
            <label for="prixestime" class="form-label">Prix estimé (DT)</label>
            <input type="range" name="prix_estime" class="form-range custom-range" style="width: 40%;" 
                   min="10" max="10000" step="10" id="prixestime" 
                   value="<?= htmlspecialchars($annonce['prix_estime'] ?? 10) ?>" 
                   oninput="prixOutput.value = prixestime.value">
            <output id="prixOutput"><?= htmlspecialchars($annonce['prix_estime'] ?? 10) ?></output> DT
          </div>  

          <!-- Localisation -->
          <div class="mb-4">
            <label for="loc" class="form-label">Localisation</label>
            <input id="loc" name="localisation" type="text" class="form-control" 
                   value="<?= htmlspecialchars($annonce['localisation'] ?? '') ?>">
          </div>
        </div>

        <div class="d-flex justify-content-center align-items-center" style="gap: 10px;">
          <a href="profil.php" class="btn btn-success" style="background-color: #3F7CAF; flex: 1;">
            <i class="bi bi-arrow-left me-2"></i> Retour
          </a>
          <button type="submit"  class="btn btn-success" style="background-color: #004792; flex: 2;">
            <i class="bi bi-save me-2"></i> Enregistrer les modifications
          </button>
         </div>
        </div>
      </div>
  </form>

  <?php include('../html/footer.php'); ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Initialiser la valeur du prix au chargement
    document.addEventListener('DOMContentLoaded', function() {
      document.getElementById('prixOutput').value = <?= htmlspecialchars($annonce['prix_estime'] ?? 10) ?>;
    });
  </script>
</body>
</html>
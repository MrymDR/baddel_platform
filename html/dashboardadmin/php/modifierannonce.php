<?php
include("connexion.php");

// Récupération des données pour pré-remplir le formulaire
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $bdd->prepare("SELECT * FROM annonce WHERE id_annonce = ?");
    $stmt->execute([$id]);
    $annonce = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Traitement de la modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_annonce = $_POST['id'];
    $nom_article = $_POST['nom_article'];
    $categorie = $_POST['categorie'];
    $etat = $_POST['etat'];
    $couleur = $_POST['couleur'];
    $article_echange = $_POST['article_echange'];
    $prix_estime = $_POST['prix_estime'];
    $localisation = $_POST['localisation'];
    $statut = $_POST['statut'];
    $descrip = $_POST['descrip'];

    $stmt = $bdd->prepare("UPDATE annonce SET nom_article=?, categorie=?, etat=?, couleur=?, article_echange=?, prix_estime=?, localisation=?, statut=?, descrip=? WHERE id_annonce=?");
    $stmt->execute([$nom_article, $categorie, $etat, $couleur, $article_echange, $prix_estime, $localisation, $statut, $descrip, $id_annonce]);

    header("Location: propoAdmin.php");
    exit();
}
?>

<!-- Formulaire HTML -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'annonce de <?= $annonce['nom_article'] ?></title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow rounded-4">
        <div class="card-body">
          <h2 class="card-title text-center text-primary mb-4">Modifier l'annonce de <?= $annonce['nom_article'] ?></h2>

          <form method="post" action="">
            <input type="hidden" name="id" value="<?= $annonce['id_annonce'] ?>">

            <div class="mb-3">
              <label class="form-label">Nom article</label>
              <input type="text" name="nom_article" class="form-control" value="<?= $annonce['nom_article'] ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Catégorie</label>
              <input type="text" name="categorie" class="form-control" value="<?= $annonce['categorie'] ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">État</label>
              <input type="text" name="etat" class="form-control" value="<?= $annonce['etat'] ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Couleur</label>
              <input type="text" name="couleur" class="form-control" value="<?= $annonce['couleur'] ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Article voulu</label>
              <input type="text" name="article_echange" class="form-control" value="<?= $annonce['article_echange'] ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Prix estimé</label>
              <input type="number" step="0.01" name="prix_estime" class="form-control" value="<?= $annonce['prix_estime'] ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Localisation</label>
              <input type="text" name="localisation" class="form-control" value="<?= $annonce['localisation'] ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Statut</label>
              <select name="statut" class="form-select">
                <option value="active" <?= $annonce['statut'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $annonce['statut'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="descrip" class="form-control" rows="3"><?= $annonce['descrip'] ?></textarea>
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-primary">Modifier</button>
              <a href="gererannonce.php" class="btn btn-secondary">Annuler</a>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>


</body>
</html>

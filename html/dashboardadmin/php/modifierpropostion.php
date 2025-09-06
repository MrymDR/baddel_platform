<?php 
include("connexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $bdd->prepare("SELECT * FROM proposition WHERE id_client = ?");
    $stmt->execute([$id]);
    $prop = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article = $_POST['article'];
    $prix = $_POST['prix'];
    $message = $_POST['message'];
    $loc = $_POST['loc'];

    $stmt = $bdd->prepare("UPDATE proposition SET p_article = ?, p_prix = ?, p_msg = ?, p_loc = ? WHERE id_p = ?");
    $stmt->execute([$article, $prix, $message, $loc, $_POST['id']]);

    header("Location: gererproposition.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier annonce</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow rounded-4">
        <div class="card-body">
          <h2 class="card-title text-center mb-4 text-primary">
            Modifier la proposition de <?= htmlspecialchars($prop['p_article']) ?>
          </h2>
          <form method="POST" action="#">
            <input type="hidden" name="id" value="<?= htmlspecialchars($prop['id_p']) ?>">

            <div class="mb-3">
              <label for="article" class="form-label">Article</label>
              <input type="text" class="form-control" id="article" name="article" value="<?= htmlspecialchars($prop['p_article']) ?>" required>
            </div>

            <div class="mb-3">
              <label for="prix" class="form-label">Prix</label>
              <input type="number" class="form-control" id="prix" name="prix" value="<?= htmlspecialchars($prop['p_prix']) ?>">
            </div>

            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" name="message" rows="3"><?= htmlspecialchars($prop['p_msg']) ?></textarea>
            </div>

            <div class="mb-4">
              <label for="loc" class="form-label">Localisation</label>
              <input type="text" class="form-control" id="loc" name="loc" value="<?= htmlspecialchars($prop['p_loc']) ?>">
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Modifier</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>


</body>
</html>

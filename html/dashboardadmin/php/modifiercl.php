<?php 
include("connexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $bdd->prepare("SELECT * FROM client WHERE id_client = ?");
    $stmt->execute([$id]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $mdp = $_POST['mdp'];
    $telephone = $_POST['telephone'];
    $nbre_points = $_POST['nbre_points'];

    // Mot de passe non modifié ici – sauf si tu veux l’ajouter
    $stmt = $bdd->prepare("UPDATE client SET nom = ?, prenom = ?, email = ?, telephone = ?, nbre_pts = ?,mdp = ? WHERE id_client = ?");
    $stmt->execute([$nom, $prenom, $email, $telephone, $nbre_points,$mdp, $id]);

    header("Location: utilisateurAdmin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier un client</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow rounded-4">
          <div class="card-body">
            <h2 class="card-title text-center mb-4 text-primary">Modifier le client</h2>
            <form method="POST" action="">
              <input type="hidden" name="id" value="<?= htmlspecialchars($client['id_client']) ?>">

              <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($client['nom']) ?>" required>
              </div>

              <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($client['prenom']) ?>" required>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($client['email']) ?>" required>
              </div>
            <div class="mb-3">
                <label for="mdp" class="form-label">Changer le mot de passe</label>
                <input type="password" class="form-control" id="mdp" name="mdp" value="<?= htmlspecialchars($client['mdp']) ?>" required>
              </div>

              <div class="mb-3">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="text" class="form-control" id="telephone" name="telephone" value="<?= htmlspecialchars($client['telephone']) ?>">
              </div>

              <div class="mb-4">
                <label for="nbre_points" class="form-label">Nombre de points</label>
                <input type="number" class="form-control" id="nbre_points" name="nbre_points" value="<?= htmlspecialchars($client['nbre_points']) ?>">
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

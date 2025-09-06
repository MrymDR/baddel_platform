<?php 
include("connexion.php");
$rep=$bdd->query('SELECT * FROM client');
$user=$rep->fetchAll(); ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>administrateur</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">    <style>

<style>
  @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css");

</style>
</head>
<div class="text-center my-4">
  <h2 class="d-inline-block px-4 py-2 rounded">
    Liste des clients
  </h2>
</div>   <div class="text-center my-4">
  <a href="ajoutcl.php" 
     class="btn btn-sm py-2 px-4" 
     style="background-color: #004792; color: white; border-radius: 8px; transition: background-color 0.3s ease;">
    <i class="bi bi-megaphone-fill me-2"></i> Ajouter un client
  </a>
</div>

<!-- Animation au hover (ajoute ce CSS quelque part) -->
<style>
.btn:hover {
  background-color: #002f5c !important; /* Bleu plus profond au hover */
}
</style>


<table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Nom</th>
      <th scope="col">Prénom</th>
      <th scope="col">Adresse email</th>
      <th scope="col">Mot de passe</th>
      <th scope="col">Télephone</th>
      <th scope="col">Opérations</th>
      

    </tr>
  </thead>
  <tbody class="table-group-divider">
  <?php foreach($user as $cl): ?>
    <tr>
      <th scope="row"><?=$cl['id_client']?></th>
      <td><?=$cl['nom']?></td>
      <td><?=$cl['prenom']?></td>
      <td><?=$cl['email']?></td>
      <td><?=$cl['mdp']?></td>
      <td><?=$cl['telephone']?></td>
      <td>
  <div class="d-flex flex-column gap-2" style="width: max-content;">
  <!-- Bouton Modifier en bleu foncé -->
  <a href="modifiercl.php?id=<?=$cl['id_client']?>" 
      onclick="return confirmermodification();" 
     class="btn btn-sm text-white"
     style="background-color: #004792; border-color: #003051;">
    <i class="bi bi-pencil-fill me-1"></i>Modifier
  </a>
  
  <!-- Bouton Supprimer en orange vif -->
  <a href="supprimercl.php?id=<?=$cl['id_client']?>" 
     onclick="return confirmerSuppression();"
     class="btn btn-sm text-white"
     style="background-color: #FC9100; border-color: #FFB116;">
    <i class="bi bi-trash3-fill me-1"></i>Supprimer
  </a>
  </div>
      </td>
    </tr>
  <?php  endforeach ;?>
  </tbody>
</table>
<script>
  function confirmerSuppression() {
    return confirm("Es-tu sûr de vouloir supprimer ce client ?");
  }
  function confirmermodification() {
    return confirm("Es-tu sûr de vouloir modifier les informations de ce client ?");
  }

</script>

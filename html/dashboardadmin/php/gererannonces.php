<?php 
include("connexion.php");
$rep=$bdd->query('SELECT * FROM annonce');
$user=$rep->fetchAll(); ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>administrateur</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">   
</head>

<style>
  @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css");

</style>
<div class="text-center my-4">
  <h2 class="d-inline-block px-4 py-2 rounded">
    Liste des annonces
  </h2>
</div>



<table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Article à échnager</th>
      <th scope="col">Catégorie</th>
      <th scope="col">Article voulu</th>
      <th scope="col">Etat</th>
      <th scope="col">Couleur</th>
      <th scope="col">Description</th>
      <th scope="col">Localisation</th>
      <th scope="col">Date de création</th>
      <th scope="col">Statut</th>
    </tr>
  </thead>
  <tbody class="table-group-divider">
  <?php foreach($user as $cl): ?>
    <tr>
      <th scope="row"><?=$cl['id_annonce']?></th>
      <td><?=$cl['nom_article']?></td>
      <td><?=$cl['categorie']?></td>
      <td><?=$cl['article_echange']?></td>
      <td><?=$cl['etat']?></td>
      <td><?=$cl['couleur']?></td>
      <td><?=$cl['descrip']?></td>
      <td><?=$cl['localisation']?></td>
      <td><?=$cl['date_creation']?></td>
      <td><?=$cl['statut']?></td>


      <td>
      <div class="d-flex flex-column gap-2" style="width: max-content;">
  <!-- Bouton Modifier en bleu foncé -->
  <a href="modifierannonce.php?id=<?=$cl['id_annonce']?>" 
     onclick="return confirmermodification();" 
     class="btn btn-sm text-white"
     style="background-color: #004792; border-color: #003051;">
    <i class="bi bi-pencil-fill me-1"></i>Modifier
  </a>
  
  <!-- Bouton Supprimer en orange vif -->
  <a href="supprimerannonce.php?id=<?=$cl['id_annonce']?>" 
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
    return confirm("Es-tu sûr de vouloir supprimer cette annonce ?");
  }
  function confirmermodification() {
    return confirm("Es-tu sûr de vouloir modifier cette annonce ?");
  }

</script>

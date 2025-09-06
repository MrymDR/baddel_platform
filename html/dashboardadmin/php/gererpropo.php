<?php 
include("connexion.php");
$rep=$bdd->query('SELECT * FROM proposition');
$user=$rep->fetchAll(); ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des propositions</title>
    <link rel="stylesheet" href="boostrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="dashboard.css">
    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css");
  .btn:hover {
  background-color: #002f5c !important; /* Bleu plus profond au hover */
}
      .execute-btn {
            background-color:rgb(0, 134, 45);
            width:100%;
        }
        
        .execute-btn:hover {
            background-color: #0b7dda;
        }
        
        input[type="text"] {
            padding: 6px;
            width: 90%;
        }
        button {
            padding: 8px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        
        button:hover {
            background-color: #45a049;
        }
</style>
</head>
<div class="text-center my-4">
  <h2 class="d-inline-block px-4 py-2 rounded">
    Liste des propositions
  </h2>
</div><form method="post" >
<table class="table" id="dataTable">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Nom de l'article proposé</th>
      <th scope="col">Prix </th>
      <th scope="col">Message</th>
      <th scope="col">Localisation</th>
      <th scope="col">Date proposition</th>
      <th scope="col">Statut</th>
      <th scope="col">Opérations</th>

    </tr>
  </thead>
  <tbody class="table-group-divider">
  <?php foreach($user as $cl): ?>
    <tr>
      <th scope="row"><?=$cl['id_p']?></th>
      <td><?=$cl['p_article']?></td>
      <td><?=$cl['p_prix']?></td>
      <td><?=$cl['p_msg']?></td>
      <td><?=$cl['p_loc']?></td>
      <td><?=$cl['date_proposition']?></td>
      <td><?=$cl['statut']?></td>
      <td>
            <div class="d-flex flex-column gap-2" style="width: max-content;">
            <!-- Bouton Modifier en bleu foncé -->
            <a href="modifierpropostion.php?id=<?=$cl['id_client']?>" 
                onclick="return confirmermodification();" 
                class="btn btn-sm text-white"
                style="background-color: #004792; border-color: #003051;">
                <i class="bi bi-pencil-fill me-1"></i>Modifier
            </a>
            
            <!-- Bouton Supprimer en orange vif -->
            <a href="supprimerpropostion.php?id=<?=$cl['id_client']?>" 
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
          return confirm("Es-tu sûr de vouloir supprimer cette proposition ?");
        }
        function confirmermodification() {
          return confirm("Es-tu sûr de vouloir modifier cette proposition ?");
        }

    </script>

<?php 
include("../php/connexion.php");
$rep=$bdd->query('SELECT * FROM client');
$user=$rep->fetchAll();

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>administrateur</title>
    <link rel="stylesheet" href="boostrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/signup.css">
<style>
  @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css");
</style>
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="s../css/ignup.css">
    <script src="../js/test.js"></script>

</head>
<body>
<?php include('headerno.php'); ?>
    
    
   <div id="titreliste"><h2>liste des clients</h2></div>
  <div>
  <a href="ajoutclient.php" class="btn btn-primary"><i class="bi bi-person-fill-add"> Ajouter client</i></a>
  </div>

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
        <a href="formmodifier.php?id=<?=$cl['id_client']?>"  onclick="return confirmermodification();" class="btn btn-success"><i class="bi bi-pencil-fill"> Modifier</i></a>
        <a href="supprimer.php?id=<?=$cl['id_client']?>" onclick="return confirmerSuppression();" class="btn btn-danger"><i class="bi bi-trash3-fill"></i>Supprimer</a>
      
      </td>


    </tr>
  <?php  endforeach ;?>
  </tbody>
</table>
<?php include('footer.php'); ?>

</script>
</body>
</html>
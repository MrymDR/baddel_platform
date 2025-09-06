<?php 
include('../php/connexion.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: signup.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir l'offre qui vous convient !</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/utilisateur.css">

    <style>

.pricing-title {
    text-align: center;
    color: #1e293b;
    font-size: 2.5rem;
    margin-bottom: 2rem;
    position: relative;
    padding: 50px;
  }
  
  .pricing-title:after {
    content: "";
    display: block;
    width: 80px;
    height: 4px;
    background: linear-gradient(to right,rgb(255, 234, 3),rgb(189, 90, 3));
    margin: 0.5rem auto 0;
    border-radius: 2px;
  }
    .pricing-container {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .plan {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      width: 250px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      margin-bottom: 40px;
    
    }

    .plan:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .plan h2 {
      font-size: 24px;
      color: #1e88e5;
    }

    .price {
      font-size: 32px;
      color: #333;
      margin: 15px 0;
    }

    .points {
      font-size: 18px;
      color: #555;
    }

  
</style>
</head>
<body>
<?php include('headeruser.php'); ?>

  <h1 class="pricing-title">Nos Plans de Points</h1>
  <div class="pricing-container">
    <div class="plan">
      <h2>50 Points</h2>
      <div class="price"><a href="https://knct.me/AfeImV45H">5 DT</a></div>
      <div class="points">Idéal pour tester la plateforme</div>
      <button class="btn">Acheter</button>
    </div>
    <div class="plan">
      <h2>100 Points</h2>
      <div class="price"><a href="https://knct.me/lr1c_-8nr">10 DT</a></div>
      <div class="points">Parfait pour les utilisateurs réguliers</div>
      <button class="btn">Acheter</button>
    </div>
    <div class="plan">
      <h2>300 Points</h2>
      <div class="price"><a href="https://knct.me/a1F59r0MV">25 DT</a></div>
      <div class="points">Le meilleur rapport qualité/prix</div>
      <button class="btn">Acheter</button>
    </div>
  </div>
<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/utilisateur.js"></script>
</body>
</html>
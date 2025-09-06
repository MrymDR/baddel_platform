<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Intégrations API - BADDEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<link href="dashboard.css" rel="stylesheet">
  </head>
  <style>
        .api-logo {
            height: 80px;
            object-fit: contain;
            margin-bottom: 15px;
        }
    </style>
  <body>
    <div class="container-fluid">
      <div class="row">
      <?php include('sidebarAdmin.php');?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
          <?php include('coverup.php'); ?>
    <div class="container py-5">
    <h1 class="text-center mb-5 ">Les APIs utilisées dans BADDEL</h1>

    <div class="row justify-content-center">
        <!-- Brevo API -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <div class="card-body text-center">
                    <img src="https://www.hiboost.fr/app/uploads/2022/01/logo-brevo.png" alt="Brevo Logo" class="api-logo">
                    <h4 class="card-title t"> Brevo API</h4>
                    <p class="card-text">
                        BADDEL utilise <strong>Brevo API</strong> pour envoyer des emails automatiques : notifications d'échange, rappels, ou encore campagnes marketing.
                        C’est un outil puissant pour maintenir une communication fluide avec notre communauté.
                    </p>
                </div>
            </div>
        </div>

        <!-- Konnect Integration -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <div class="card-body text-center">
                    <img src="https://www.allojustice.tn/client/images/konnect.png" alt="Konnect Logo" class="api-logo">
                    <h4 class="card-title "> Konnect Integration</h4>
                    <p class="card-text">
                        <strong>Konnect</strong> est la plateforme qui nous permet d’intégrer rapidement des services externes à BADDEL, qu’il s’agisse de paiement, d’authentification ou de gestion utilisateur.
                        Elle assure la scalabilité de notre projet.
                    </p>
                </div>
            </div>
        </div>
    </div>
    </div>

</div>
</main>
      </div>
    </div>
    <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js" integrity="sha384-zNy6FEbO50N+Cg5wap8IKA4M/ZnLJgzc6w2NqACZaK0u0FXfOWRRJOnQtpZun8ha" crossorigin="anonymous"></script>
    <script src="dashboard.js"></script>
</body>
</html>

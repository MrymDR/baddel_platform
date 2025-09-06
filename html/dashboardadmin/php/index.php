<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>Administrateurs BADDEL</title>
    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/dashboard/">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Icônes Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Style personnalisé -->
    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
      
      .main-content {
        padding: 20px;
      }
      
      .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        transition: all 0.3s ease;
      }
  
      .btn-hover-effect:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        opacity: 0.9;
        transition: all 0.3s ease;
      }
      
      /* Couleurs spécifiques */
      .bg-baddel-primary {
        background-color: #003051;
      }
      
      .bg-baddel-secondary {
        background-color: #f48320;
      }
    </style>
    
    <!-- Fichier CSS supplémentaire -->
    <link href="dashboard.css" rel="stylesheet">
  </head>
  
  <body>
    

    <div class="container-fluid">
      <div class="row">
        <?php include('sidebarAdmin.php'); ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
          <?php include('coverup.php'); ?>
          <?php include('dashtest.php'); ?>
        </main>
      </div>
    </div>

    <!-- Scripts JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
    <script src="dashboard.js"></script>
    
    <script>
      // Vérification que les styles sont chargés
      document.addEventListener('DOMContentLoaded', function() {
        console.log('Document chargé');
        if (window.getComputedStyle(document.querySelector('.card')).transition === 'all 0.3s ease') {
          console.log('Styles CSS personnalisés chargés');
        } else {
          console.warn('Les styles CSS personnalisés ne semblent pas chargés');
        }
      });
    </script>
  </body>
</html>
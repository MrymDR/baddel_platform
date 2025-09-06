<?php
session_start();
include('../php/connexion.php');

// Vérification des droits admin
/*if (!isset($_SESSION['est_admin']) || $_SESSION['est_admin'] != 1) {
    header("Location: ../html/login.php");
    exit;
}*/

// Récupération des statistiques
try {
    // Comptes utilisateurs
    $stmt_users = $bdd->query("SELECT COUNT(*) FROM client");
    $total_users = $stmt_users->fetchColumn();
    
    $stmt_active_users = $bdd->query("SELECT COUNT(*) FROM client "); //WHERE derniere_connexion > DATE_SUB(NOW(), INTERVAL 30 DAY)
    $active_users = $stmt_active_users->fetchColumn();
    
    // Annonces
    $stmt_annonces = $bdd->query("SELECT COUNT(*) FROM annonce");
    $total_annonces = $stmt_annonces->fetchColumn();
    
    $stmt_new_annonces = $bdd->query("SELECT COUNT(*) FROM annonce WHERE date_creation > DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $new_annonces = $stmt_new_annonces->fetchColumn();
    
    // Propositions
    $stmt_propositions = $bdd->query("SELECT COUNT(*) FROM proposition");
    $total_propositions = $stmt_propositions->fetchColumn();
    
    // Échanges complétés
   /* $stmt_echanges = $bdd->query("SELECT COUNT(*) FROM echange WHERE statut = 'complété'");
    $echanges_completes = $stmt_echanges->fetchColumn();*/
    
    // Dernières annonces
    $stmt_last_annonces = $bdd->prepare("
        SELECT a.*, c.nom, c.prenom 
        FROM annonce a
        JOIN client c ON a.id_client = c.id_client
        ORDER BY date_creation DESC 
        LIMIT 5
    ");
    $stmt_last_annonces->execute();
    $last_annonces = $stmt_last_annonces->fetchAll(PDO::FETCH_ASSOC);
    
    // Derniers utilisateurs
    $stmt_last_users = $bdd->prepare("
        SELECT id_client, nom, prenom, email, date_connexion
        FROM client
        ORDER BY date_connexion DESC 
        LIMIT 5
    ");
    $stmt_last_users->execute();
    $last_users = $stmt_last_users->fetchAll(PDO::FETCH_ASSOC);
    
    // Statistiques par catégorie
    $stmt_categories = $bdd->query("
        SELECT categorie, COUNT(*) as count 
        FROM annonce 
        GROUP BY categorie 
        ORDER BY count DESC
    ");
    $categories_stats = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Erreur de base de données: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3F7CAF;
            --primary-light: #6BA1D1;
            --primary-dark: #004792;
            --accent: #FFB116;
            --accent-light: #FFD166;
            --accent-dark: #FC9100;
        }
        
        body {
            background-color: #f8f9fa;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card .card-body {
            padding: 1.5rem;
        }
        
        .stat-card .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }
        
        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
        }
        
        .stat-card .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .table-responsive {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1rem;
            margin-bottom: 2rem;
        }
        
        .chart-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <?php include('admin_navbar.php'); ?>
    
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-tachometer-alt me-2"></i> Dashboard Administrateur</h1>
                    <p class="mb-0">Vue d'ensemble de la plateforme</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="badge bg-light text-dark">
                        <i class="fas fa-calendar-alt me-1"></i> <?= date('d/m/Y H:i') ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
        <!-- Cartes de statistiques -->
        <div class="row">
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-icon text-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="stat-value"><?= $total_users ?></h3>
                        <p class="stat-label">Utilisateurs</p>
                        <div class="text-success">
                            <i class="fas fa-chart-line me-1"></i>
                            <?= round(($active_users/$total_users)*100) ?>% actifs
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-icon text-warning">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h3 class="stat-value"><?= $total_annonces ?></h3>
                        <p class="stat-label">Annonces</p>
                        <div class="text-info">
                            <i class="fas fa-plus-circle me-1"></i>
                            +<?= $new_annonces ?> cette semaine
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-icon text-success">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3 class="stat-value"><?= $total_propositions ?></h3>
                        <p class="stat-label">Propositions</p>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Dernières annonces et utilisateurs -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="table-responsive">
                    <h5><i class="fas fa-bullhorn me-2"></i> Dernières annonces</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th>Catégorie</th>
                                <th>Propriétaire</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($last_annonces as $annonce): ?>
                            <tr>
                                <td><?= htmlspecialchars($annonce['nom_article']) ?></td>
                                <td><?= htmlspecialchars($annonce['categorie']) ?></td>
                                <td><?= htmlspecialchars($annonce['prenom'] . ' ' . htmlspecialchars($annonce['nom']) )?></td>
                                <td><?= date('d/m/Y', strtotime($annonce['date_creation'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="admin_annonces.php" class="btn btn-sm btn-outline-primary">
                        Voir toutes les annonces <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="table-responsive">
                    <h5><i class="fas fa-user-plus me-2"></i> Derniers inscrits</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Inscription</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($last_users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['prenom'] . ' ' . htmlspecialchars($user['nom'])) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= date('d/m/Y', strtotime($user['date_inscription'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="admin_users.php" class="btn btn-sm btn-outline-primary">
                        Voir tous les utilisateurs <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Statistiques par catégorie -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="chart-container">
                    <h5><i class="fas fa-chart-pie me-2"></i> Annonces par catégorie</h5>
                    <canvas id="categoriesChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Graphique des catégories
        const categoriesData = {
            labels: [<?php foreach($categories_stats as $cat): ?>'<?= $cat['categorie'] ?>', <?php endforeach; ?>],
            datasets: [{
                data: [<?php foreach($categories_stats as $cat): ?><?= $cat['count'] ?>, <?php endforeach; ?>],
                backgroundColor: [
                    '#3F7CAF', '#6BA1D1', '#FFB116', '#FFD166', '#FC9100', 
                    '#28a745', '#17a2b8', '#6c757d', '#343a40', '#007bff'
                ]
            }]
        };
        
        const ctx = document.getElementById('categoriesChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: categoriesData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                    }
                }
            }
        });
    </script>
</body>
</html>
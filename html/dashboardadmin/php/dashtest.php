<?php
include('connexion.php');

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
    
    $stmt_annonces_att= $bdd->query("SELECT COUNT(*) FROM annonce WHERE statut='en attente'");
    $total_annonces_att = $stmt_annonces_att->fetchColumn();

    // Propositions
    $stmt_propositions = $bdd->query("SELECT COUNT(*) FROM proposition");
    $total_propositions = $stmt_propositions->fetchColumn();
    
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
<body>
    
    <div class="container">
        <div class="row">
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card stat-card border-0 shadow-sm h-100" style="border-radius: 12px; transition: all 0.3s ease;">
                        <div class="card-body text-center p-4">
                            <div class="stat-icon mb-3" style="color: #FFB116;">
                                <i class="bi bi-people-fill" style="font-size: 2rem;"></i>
                            </div>
                            <h3 class="stat-value fw-bold mb-1" style="color: #004792;"><?= $total_users ?></h3>
                            <p class="stat-label text-muted mb-3">Utilisateurs</p>
                            <div class="d-flex justify-content-center align-items-center" style="color: #3F7CAF;">
                                <i class="bi bi-graph-up-arrow me-2"></i>
                            <span><?= round(($active_users/$total_users)*100) ?>% actifs</span>
                    </div>
                </div>
            </div>
     </div>
    
    <!-- Carte Annonces -->
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm h-100" style="border-radius: 12px; transition: all 0.3s ease;">
            <div class="card-body text-center p-4">
                <div class="stat-icon mb-3" style="color: #FC9100;">
                    <i class="bi bi-megaphone-fill" style="font-size: 2rem;"></i>
                </div>
                <h3 class="stat-value fw-bold mb-1" style="color: #004792;"><?= $total_annonces ?></h3>
                <p class="stat-label text-muted mb-3">Annonces</p>
                <div class="d-flex justify-content-center align-items-center" style="color: #3F7CAF;">
                    <i class="bi bi-plus-circle-fill me-2"></i>
                    <span>+<?= $new_annonces ?> cette semaine</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Carte Propositions -->
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm h-100" style="border-radius: 12px; transition: all 0.3s ease;">
            <div class="card-body text-center p-4">
                <div class="stat-icon mb-3" style="color: #FFB116;">
                    <i class="bi bi-hand-thumbs-up-fill" style="font-size: 2rem;"></i>
                </div>
                <h3 class="stat-value fw-bold mb-1" style="color: #004792;"><?= $total_propositions ?></h3>
                <p class="stat-label text-muted">Propositions</p>
            </div>
        </div>
    </div>
    
    <!-- Carte Annonces en attente -->
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm h-100" style="border-radius: 12px; transition: all 0.3s ease;">
            <div class="card-body text-center p-4">
                <div class="stat-icon mb-3" style="color: #FC9100;">
                    <i class="bi bi-hourglass-split" style="font-size: 2rem;"></i>
                </div>
                <h3 class="stat-value fw-bold mb-1" style="color: #004792;"><?= $total_annonces_att ?></h3>
                <p class="stat-label text-muted">Annonces en attente</p>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    .stat-icon i {
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover .stat-icon i {
        transform: scale(1.1);
    }
</style>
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
                    <a href="annonceAdmin.php" class="btn btn-sm btn-outline-primary">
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
                                <td><?= date('d/m/Y', strtotime($user['date_connexion'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="utilisateurAdmin.php" class="btn btn-sm btn-outline-primary">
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
                    <div class="d-flex justify-content-center">
                        <div class="chart-container" style="position: relative; height: 800px; width:80%">
                            <canvas id="categoriesChart"></canvas>
                        </div>
                    </div>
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

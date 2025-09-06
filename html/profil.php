<?php 
include('../php/connexion.php');
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signup.php");
    exit();
}

$reqUser = $bdd->prepare("SELECT * FROM client WHERE id_client = ?");
$reqUser->execute([$_SESSION['user_id']]);
$user = $reqUser->fetch();

if (!$user) {
    // Utilisateur non trouvé (peut-être supprimé de la base)
    session_destroy();
    header("Location: signup.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Échange Articles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --primary: #3F7CAF;
            --primary-light: #6BA1D1;
            --primary-dark: #004792;
            --accent: #FFB116;
            --accent-light: #FFD166;
            --accent-dark: #FC9100;
            --text-dark: #2D3748;
            --text-light: #718096;
            --bg-light: #F8FAFC;
        }
        
        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--text-dark);
        }
        .breadcrumb {
            font-family: Arial, sans-serif;
            font-size: 14px;
            background-color: #ffffff;
            padding: 10px 20px;
            border-radius: 5px;
            display: flex;
            margin: 30px;
            align-items: center;
            gap: 5px;
            color: #4a4a4a;
        }

        .breadcrumb a {
            text-decoration: none;
            color: #3f7caf;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb .separator {
            color: #999;
            margin: 0 5px;
        }

        .breadcrumb .icon-home {
            font-size: 16px;
            margin-right: 5px;
        }
                .profile-container {
                    max-width: 1200px;
                    margin: 2rem auto;
                    padding: 0 1rem;
                }
                
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .profile-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark), var(--primary-light));
            background-size: 200% 200%;
            animation: gradientBG 8s ease infinite;
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 2.5rem 1rem;
            position: relative;
            overflow: hidden;
        }
        
        .profile-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--accent);
        }
        
        .profile-icon {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 3.5rem;
            color: var(--primary);
            border: 5px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .profile-icon:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }
        .user-info-container {
            display:block;
            justify-content:center;
        }
        .user-info-item {
            display: block;
            padding: 0%;
            justify-content:center;
            margin-bottom: 0.5rem;
        }
        
        
        .section-title {
            color: var(--primary-dark);
            position: relative;
            padding-left: 1rem;
            margin: 2rem 0 1.5rem;
            font-weight: 600;
        }
        
        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--accent);
            border-radius: 4px;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            margin-bottom: 1.5rem;
            background: white;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background-color: var(--primary);
            color: white;
            font-weight: 500;
            padding: 1rem 1.5rem;
            border-bottom: none;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .card-footer {
            background-color: rgba(0, 0, 0, 0.03);
            border-top: none;
            padding: 1rem 1.5rem;
        }
        
        .info-label {
            font-weight: 600;
            color: var(--primary-dark);
            margin-right: 0.5rem;
        }
        
        .info-value {
            color: var(--text-light);
        }
        
        .status-pending {
            color: var(--accent-dark);
            font-weight: 600;
            background: rgba(255, 177, 22, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.85rem;
        }
        
        .status-accepted {
            color: var(--primary);
            font-weight: 600;
            background: rgba(63, 124, 175, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.85rem;
        }
        
        .status-rejected {
            color: #dc3545;
            font-weight: 600;
            background: rgba(220, 53, 69, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.85rem;
        }
        
        .btn-primary {
            background-color: var(--accent-dark);
            border-color: var(--accent-dark);
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background-color: var(--accent);
            border-color: var(--accent);
            transform: translateY(-2px);
        }
        
        .btn-outline-danger {
            transition: all 0.3s;
        }
        
        .btn-outline-danger:hover {
            transform: translateY(-2px);
        }
        
        .animate-delay-1 {
            animation-delay: 0.1s;
        }
        
        .animate-delay-2 {
            animation-delay: 0.2s;
        }
        
        .view-icon {
            transition: all 0.3s;
        }
       
        .view-icon:hover {
            transform: scale(1.2);
            color: var(--accent-dark) !important;
        }
        
        @media (max-width: 768px) {
            .profile-icon {
                width: 90px;
                height: 90px;
                font-size: 2.5rem;
            }
        }
        /* Style pour la popup de modification de profil */
    .profile-modal {
        display: none;
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.5);
    }
    
    .profile-modal-content {
        background-color: #fefefe;
        margin: 10% auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        width: 90%;
        max-width: 500px;
        transform: scale(0.95);
        opacity: 0;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
    }
    
    .profile-modal.show .profile-modal-content {
        transform: scale(1);
        opacity: 1;
    }
    
    .profile-modal-header {
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 15px;
        margin-bottom: 20px;
        position: relative;
    }
    
    .profile-modal-title {
        color: var(--primary-dark);
        font-weight: 600;
        margin: 0;
    }
    
    .profile-modal-close {
        position: absolute;
        right: 0;
        top: 0;
        color: var(--text-light);
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.2s;
    }
    
    .profile-modal-close:hover {
        color: var(--primary);
    }
    
    .profile-form-group {
        margin-bottom: 20px;
    }
    
    .profile-form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--primary-dark);
    }
    
    .profile-form-control {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 16px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    
    .profile-form-control:focus {
        border-color: var(--primary-light);
        box-shadow: 0 0 0 3px rgba(63, 124, 175, 0.1);
        outline: none;
    }
    
    .profile-btn-primary {
        background-color: var(--accent-dark);
        border-color: var(--accent-dark);
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
        width: 100%;
    }
    
    .profile-btn-primary:hover {
        background-color: var(--accent);
        transform: translateY(-2px);
    }
    </style>
</head>
<body>
    <?php include('headeruser.php'); ?>
    
    <div class="container profile-container">
        <!-- Msgs de confirmation de mises à jour profil -->
                <?php if (isset($_SESSION['error_prof'])): ?>
                <div class="alert alert-danger"><?= $_SESSION['error_prof']; 
                unset($_SESSION['error_prof']); ?></div>
                    <?php endif; ?>
                <?php if (isset($_SESSION['success_prof'])): ?>
                    <div class="alert alert-success"><?= $_SESSION['success_prof']; 
                    unset($_SESSION['success_prof']); ?></div>
                 <?php endif; ?>
                 <?php
                if (isset($_SESSION['alert'])) {
                    echo '<div class="alert alert-' . $_SESSION['alert']['type'] . ' alert-dismissible fade show" role="alert">
                            ' . $_SESSION['alert']['message'] . '
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
                    unset($_SESSION['alert']); // Supprimer l'alerte après affichage
                }
                ?>
        <!-- Profile Header -->
        <div class="card profile-card mb-4 animate__animated animate__fadeIn">
            <div class="profile-header text-center">
                <div class="profile-icon animate__animated animate__bounceIn">
                    <i class="fas fa-user"></i>
                </div>
                <h2 class="mb-3 animate__animated animate__fadeInUp"><?= $user['nom']?> <?= $user['prenom']?></h2>
                
                <div class="user-info-container mx-auto" style="max-width: 500px;">
                    <div class="user-info-item animate__animated animate__fadeInLeft animate-delay-1">
                        <span><?= $user['email']?></span>
                    </div>
                    <div class="user-info-item animate__animated animate__fadeInLeft animate-delay-3">
                        <span><?= $user['nbre_pts']?> points</span>
                    </div>
                </div>
                
                <div class="mt-4 animate__animated animate__fadeInUp animate-delay-4">
                <a href="#" id="openProfileModal" class="btn btn-light btn-sm">
                    <i class="fas fa-edit me-2" style="color:#FC9100;"></i>Modifier profil
                </a>
                    <a href="pricing tab.php" class="btn btn-light btn-sm">
                        <i class="fas fa-wallet" style="color:#FC9100;"></i>  Acheter des points
                    </a>
                </div>
            </div>
            <div class="breadcrumb">
                <i class="fas fa-home icon-home"></i>
                <a href="utilisateur.php" >Accueil</a>
                <span class="separator">›</span>
                <span>Bienvenue <?= $user['prenom']?> </span>
            </div>
            <div class="card-body">
                <?php
                $iddc = $_SESSION['user_id']; // id du client : on doit le recuperer de l'url de utilisateur.php
                try {
                    // extraire tous les propositions et annonces du client d'id lfouleni 
                    $req = $bdd->prepare("SELECT 
                                       *
                                        FROM proposition p
                                        JOIN annonce a ON p.id_annonce = a.id_annonce
                                        WHERE p.id_client = ? 
                                        ORDER BY p.date_proposition DESC"); //jointure des tables proposition et annonce 
                    
                    $req->execute([$iddc]);
                    $propositions = $req->fetchAll(PDO::FETCH_ASSOC);
                    // extraire tous annonces du client d'id lfouleni 
                    $cre = $bdd->prepare("SELECT * FROM annonce WHERE id_client = ? ORDER BY date_creation DESC");
                    $cre->execute([$iddc]);
                    $annonces = $cre->fetchAll(PDO::FETCH_ASSOC);

                } catch (PDOException $e) {
                    echo '<div class="alert alert-danger animate__animated animate__shakeX">Erreur de base de données : ' . htmlspecialchars($e->getMessage()) . '</div>';
                    $propositions = [];
                    $annonces = [];
                }
                

                ?>
                <!--Confirmation des mises à jour--->
                <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                 <?php endif; ?>
                <!-- Mes Propositions -->
                <h3 class="section-title animate__animated animate__fadeIn"><i class="fas fa-exchange-alt me-2"></i>Mes Propositions</h3>
                 <!--Vérifications d'existence des propositions/annnonces--->
                <?php if (empty($propositions)): ?>
                    <div class="alert alert-warning animate__animated animate__fadeIn">
                        Vous n'avez fait aucune proposition pour le moment.
                    </div>
                <?php else: ?>
                    
                    <div class="row">
                        <?php foreach ($propositions as $proposition): ?>
                            <div class="col-md-6 mb-4 animate__animated animate__fadeInUp">
                                <div class="card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <span>Proposition pour - <?= htmlspecialchars($proposition['nom_article'] ?? '') ?> -</span>
                                        <span class="status-<?= strtolower($proposition['statut'] ) ?>">
                                         <?= htmlspecialchars($proposition['statut'] ?? 'En attente' ) ?>
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text mb-3">
                                            <span class="info-label"><i class="fas fa-handshake me-2"></i>Article proposé:</span>
                                            <span class="info-value"><?= htmlspecialchars($proposition['p_article'] ?? '') ?></span>
                                        </p>
                                        <p class="card-text mb-3">
                                            <span class="info-label"><i class="fas fa-money-bill-wave me-2"></i>Prix estimé:</span>
                                            <span class="info-value"><?= htmlspecialchars($proposition['p_prix'] ?? '0') ?> DT</span>
                                        </p>
                                        <p class="card-text mb-3">
                                            <span class="info-label"><i class="fas fa-arrow-right me-2"></i>Contre:</span>
                                            <span class="info-value"><?= htmlspecialchars($proposition['nom_article'] ?? '') ?></span>
                                        </p>
                                        <p class="card-text">
                                            <span class="info-label"><i class="far fa-calendar me-2"></i>Proposé le:</span>
                                            <span class="info-value"><?= date('d/m/Y H:i', strtotime($proposition['date_proposition'] ?? 'now')) ?></span>
                                        </p>
                                    </div>
                                    <div class="card-footer bg-transparent d-flex justify-content-between">
                                        <a href="../php/modificationPropo.php?id=<?= htmlspecialchars($proposition['id_p']) ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit me-1"></i>Modifier
                                        </a>
                                        <a href="../php/suppressionPropo.php?cancel_prop=<?= $proposition['id_p'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette proposition ?')">
                                            <i class="fas fa-times me-1"></i>Annuler
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <!-- Mes Annonces -->
                <h3 class="section-title mt-5 animate__animated animate__fadeIn"><i class="fas fa-bullhorn me-2"></i>Mes Annonces</h3>
                
                <?php if (empty($annonces)): ?>
                    <div class="alert alert-warning animate__animated animate__fadeIn">
                        Vous n'avez créé aucune annonce pour le moment.
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($annonces as $annonce):
                            $reqqq=$bdd->prepare("SELECT * FROM annonce a, proposition p
                            where a.id_annonce=p.id_annonce
                            and p.id_annonce=?") ;
                            $reqqq->execute([$annonce['id_annonce']]);
                            $propo=$reqqq->fetchAll(PDO::FETCH_ASSOC);
                            $nbre=count($propo);//nombre de propositions
                            
                            ?>
                            
                            <div class="col-md-6 mb-4 animate__animated animate__fadeInUp">
                                <div class="card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <span>Annonce - <?= htmlspecialchars($annonce['nom_article'] ?? '') ?> -</span>
                                        <a href="produit.php?id=<?= htmlspecialchars($annonce['id_annonce'] ?? '') ?>" class="text-warning view-icon" title="Voir l'annonce">
                                            <i class="fas fa-eye" style="color: #FFA500; font-size: 1.2rem;"></i>
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text mb-3">
                                            <span class="info-label"><i class="fas fa-info-circle me-2"></i>Description:</span>
                                            <span class="info-value" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.4; max-height: 4.2em;">
                                            <?= htmlspecialchars($annonce['descrip']) ?>
                                             </span> 
                                             </p>
                                        <p class="card-text mb-3">
                                            <span class="info-label"><i class="fas fa-tag me-2"></i>Catégorie:</span>
                                            <span class="info-value"><?= htmlspecialchars($annonce['categorie'] ?? '') ?></span>
                                        </p>
                                        <p class="card-text mb-3">
                                            <span class="info-label"><i class="far fa-calendar-alt me-2"></i>Créée le:</span>
                                            <span class="info-value"><?= date('d/m/Y', strtotime($annonce['date_creation'] ?? 'now')) ?></span>
                                        </p>
                                        <p class="card-text">
                                            <span class="info-label"><i class="fas fa-circle me-2"></i>Statut:</span>
                                            <span class="info-value"><?= htmlspecialchars($annonce['statut'] ?? 'Active') ?></span>
                                        </p>
                                    </div>
                                    <div class="card-footer bg-transparent d-flex justify-content-between">
                                        <?php if (isset($annonce['id_annonce'])):?>
                                        <a href="../php/modificationEch.php?id=<?= $annonce['id_annonce'] ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit me-1"></i>Modifier
                                        </a>
                                        <a href="voirPropositions.php?id=<?= $annonce['id_annonce'] ?>" class="btn btn-warning btn-sm">
                                            <?= $nbre ?> propositions 
                                        </a>
                                        <a href="../php/suppressionEch.php?cancel_ech=<?= $annonce['id_annonce'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette annonce ?')">
                                            <i class="fas fa-trash me-1"></i>Supprimer
                                        </a>
                                        <?php endif; ?>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="text-center mt-4 animate__animated animate__fadeInUp">
                    <a href="creationEchange.php" class="btn px-4 py-2" style="background-color: #FFA500; border-color: #FFA500; color: white;">
                        <i class="fas fa-plus me-2"></i>Créer une nouvelle annonce
                    </a>
                </div>
            </div>
        </div>
    </div>

<!-- Modal de modification de profil -->
<div id="profileModal" class="profile-modal">
    <div class="profile-modal-content">
        <div class="profile-modal-header">
            <h3 class="section-title"><i class="fas fa-user-edit me-2"></i>Modifier le profil</h3>
            <span class="profile-modal-close">&times;</span>
        </div>
        <form action="../php/modificationProf.php" method="POST">  <!-- Chemin fixe et simple -->
            <!-- Champ Prénom -->
            <div class="profile-form-group">
                <label for="prenom" class="profile-form-label">Prénom</label>
                <input type="text" class="profile-form-control" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
            </div>

            <!-- Champ Nom -->
            <div class="profile-form-group">
                <label for="nom" class="profile-form-label">Nom</label>
                <input type="text" class="profile-form-control" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
            </div>

            <!-- Champ Email -->
            <div class="profile-form-group">
                <label for="email" class="profile-form-label">Email</label>
                <input type="email" class="profile-form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <!-- Champ Téléphone -->
            <div class="profile-form-group">
                <label for="telephone" class="profile-form-label">Téléphone</label>
                <input type="tel" class="profile-form-control" name="telephone" value="<?= htmlspecialchars($user['telephone']) ?>">
            </div>

            <button type="submit" class="profile-btn-primary">
                <i class="fas fa-save me-2"></i> Enregistrer les modifications
            </button>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById("profileModal");
    const btn = document.getElementById("openProfileModal");
    const span = document.querySelector(".profile-modal-close");
    const profileForm = document.getElementById("profileForm");

    // Ouvrir la popup avec animation
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        modal.style.display = "block";
        // Active l'animation après un léger délai
        setTimeout(() => {
            modal.classList.add("show");
        }, 10);
    });

    // Fonction pour fermer la modal
    function closeModal() {
        modal.classList.remove("show");
        setTimeout(() => {
            modal.style.display = "none";
        }, 300); // Correspond à la durée de la transition
    }

    // Fermer la popup quand on clique sur la croix
    span.addEventListener('click', closeModal);

    // Fermer la popup quand on clique en dehors
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    // Gérer la soumission du formulaire
    profileForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Pour l'exemple, on simule une sauvegarde réussie
        setTimeout(() => {
            alert("Profil mis à jour avec succès!");
            closeModal();
        }, 500);
    });

    // Animation au scroll (votre code existant)
    const animateElements = document.querySelectorAll('.animate__animated');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add(entry.target.dataset.animate);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    
    animateElements.forEach(el => {
        observer.observe(el);
    });
});
        // Animation au scroll
        document.addEventListener('DOMContentLoaded', function() {
            const animateElements = document.querySelectorAll('.animate__animated');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add(entry.target.dataset.animate);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            
            animateElements.forEach(el => {
                observer.observe(el);
            });
        });
    </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
<?php include('footer.php'); ?>
</html>
<?php 
include('../php/connexion.php');

?>
<style>
          body.sidebar-collapsed {
            margin-left: 80px;
          }
          
          .sidebar {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            height: 100vh;
            position: fixed;
            width: 240px;
            left: 0;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 2000;
          }
          .sidebar-text {
              text-decoration:none;
              color: black ;
          }
          
          .user-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            color: white;
            font-size: 2rem;
            transition: all 0.3s;
          }
          
          .sidebar.collapsed .user-avatar {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
          }
          
          .wallet-card, .points-card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            margin: 0 15px 15px;
          }
          
          .profile-actions {
            background: white;
            padding: 15px;
            margin-top: 20px;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
            display: none; /* Caché par défaut */
          }
          
          
          .sidebar.collapsed .profile-actions {
            display: block !important;
            position: absolute;
            bottom: 0;
            width: 100%;
            box-shadow: 0 -2px 5px rgba(0,0,0,0.05);
          }
          
          .badge-level {
            background: linear-gradient(135deg, #FC9100 0%, #FFB116 100%);
            color: var(--dark-color);
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 20px;
          }
          
          /* Progress bar style */
          .progress {
            height: 8px;
            border-radius: 4px;
          }
          
          .progress-bar {
            background: linear-gradient(90deg, var(--secondary-color), var(--primary-color));
          }
          
          /* Contribution levels */
          .contribution-level {
            display: flex;
            justify-content: space-between;
            margin: 20px 15px 0;
            padding: 0;
          }
          
          .level {
            text-align: center;
            position: relative;
            flex: 1;
          }
          
          .level.disabled {
            opacity: 0.5;
            pointer-events: none;
          }
          
          .level-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 5px;
            background: #e9ecef;
            color: #6c757d;
            transition: all 0.3s;
          }
          
          .level.active .level-icon {
            background: var(--primary-color);
            color: white;
            transform: scale(1.1);
          }
          
          .level-name {
            font-size: 0.7rem;
            color: #6c757d;
          }
          
          .level.active .level-name {
            color: var(--primary-color);
            font-weight: bold;
          }*/
          
          /* Toggle button */
          .toggle-sidebar {
            position: absolute;
            right: -40px;
            top: 20px;
            background: white;
            border: 1px solid #dee2e6;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1001;
            transition: all 0.3s;
          }
          
          .toggle-sidebar:hover {
            background: #f8f9fa;
            transform: scale(1.05);
          }
          
          /* Tooltip styles */
          .tooltip-inner {
            background-color: var(--primary-color);
            padding: 5px 10px;
            border-radius: 4px;
            z-index: 3000;
            top: 0;
          }
          
          .bs-tooltip-auto[data-popper-placement^=top] .tooltip-arrow::before,
          .bs-tooltip-top .tooltip-arrow::before {
            border-top-color: var(--primary-color);
          }
          .profile-menu a:hover {
            background-color: rgba(0, 71, 146, 0.1);
            transform: translateX(5px);
          }
          
          .profile-menu a i {
            width: 24px;
            text-align: center;
            transition: all 0.3s;
          }
          
          .profile-menu a:hover i {
            color: var(--secondary-color);
            transform: scale(1.2);
          }
           
          
          /* Responsive adjustments */
          @media (max-width: 768px) {
            body {
              margin-left: 0;
            }
            
            .sidebar {
              transform: translateX(-100%);
            }
            
            .sidebar.show {
              transform: translateX(0);
            }
            
            .toggle-sidebar {
              right: -50px;
            }
          }
          .sidebar.collapsed .sidebar-text {
            display: none;
          }
          .sidebar.collapsed {
            width: 80px; /* Largeur réduite */
          }
          
          .sidebar.collapsed .sidebar-text,
          .sidebar.collapsed .points-card,
          .sidebar.collapsed .contribution-level {
            display: none !important;
          }
          
          .sidebar.collapsed .profile-menu span {
            display: none;
          }
          
          .sidebar.collapsed .toggle-sidebar i {
            transform: rotate(180deg);
          }
        </style>
  <?php 
     $req=$bdd->prepare("SELECT * from client where id_client=?");
    $req->execute([$_SESSION['user_id']]);
    $user=$req->fetch();
    
  ?>
    <!-- Sidebar -->
    <div class="sidebar d-md-block collapsed" id="sidebar">
        <div class="toggle-sidebar" onclick="toggleSidebar()">
          <i class="bi bi-chevron-left"></i>
        </div>
        <div class="text-center mb-4 pt-3">
        <a href="profil.php?id=<?= $_SESSION['user_id']?>" class="text-decoration-none"> <!--id du clienttttt !!!--->
          <div class="user-avatar">
            <i class="fa-solid fa-circle-user"></i>
          </div>
          <h5 class="mt-2 sidebar-text"><?= $user['prenom']?> <?= $user['nom']?></h5>
        </a>
        </div>
        
        
        <div class="points-card p-3 bg-white rounded">
          <h6 class="text-muted mb-2 sidebar-text">Mes Points</h6>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="badge badge-level" id="userPoints"><?= $user['nbre_pts']?></span>
            <small class="text-muted sidebar-text" id="userLevel">Niveau</small>
          </div>
          
          <div class="progress-container sidebar-text">
            <div class="d-flex justify-content-between small mb-1">
              <span>Progression</span>
              <div id="user-info" data-points="<?= (int)$user['nbre_pts'] ?>"></div>
            </div>
            <div class="progress">
              <div class="progress-bar" id="levelProgress" role="progressbar" ></div>
            </div>
          </div>
        </div>
        
        <div class="px-3 mb-4 sidebar-text">
          <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center">
            <i class="bi bi-plus-circle me-2"></i>
            <a href="creationEchange.php" style="color: white;text-decoration: none;">
            <span class="sidebar-text">Créer un échange</span>
        </a>
          </button>
        </div>
        
        <!-- Contribution Levels -->
        <div class="contribution-level">
          <div class="level" data-level="bronze" data-points="500" data-bs-toggle="tooltip" title="Niveau Bronze - 500 points">
            <div class="level-icon">
              <i class="bi bi-award-fill"></i>
            </div>
            <div class="level-name ">Bronze</div>
          </div>
          <div class="level" data-level="silver" data-points="1000" data-bs-toggle="tooltip" title="Niveau Silver - 1000 points">
            <div class="level-icon">
              <i class="bi bi-award-fill"></i>
            </div>
            <div class="level-name ">Silver</div>
          </div>
          <div class="level" data-level="gold" data-points="1500" data-bs-toggle="tooltip" title="Niveau Gold - 1500 points">
            <div class="level-icon">
              <i class="bi bi-award-fill"></i>
            </div>
            <div class="level-name ">Gold</div>
          </div>
          <div class="level" data-level="platinum" data-points="2000" data-bs-toggle="tooltip" title="Niveau Platinum - 2000 points">
            <div class="level-icon">
              <i class="bi bi-award-fill"></i>
            </div>
            <div class="level-name ">Platinum</div>
          </div>
        </div>
        
        <!-- Profile Actions (visible en mode réduit) -->
        <div class="profile-menu mt-4">
          <a href="profil.php" class="d-flex align-items-center padding-10 text-decoration-none text-dark p-2 rounded">
            <i class="bi bi-person me-2"></i>
            <span class="sidebar-text">Profil</span>
          </a>
          <a href="#" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded">
            <i class="bi bi-gear me-2"></i>
            <span class="sidebar-text">Paramètres</span>
          </a>
          <a href="logout.php" class="d-flex align-items-center text-decoration-none text-dark p-2 rounded">
            <i class="bi bi-box-arrow-right me-2"></i>
            <span class="sidebar-text">Déconnexion</span>
          </a>
        </div>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <body>

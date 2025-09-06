<div class="d-flex justify-content-between align-items-center p-4 mb-4" 
     style="background: #004080; color: white; border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);">
  <div class="d-flex align-items-center">
    <i class="bi bi-house-door-fill me-3" style="font-size: 2rem;"></i>
    <h1 class="h2 mb-0">Bienvenue dans votre espace administrateur</h1>
  </div>
</div>

<!-- Contenu principal -->
<div class="row g-4">
  <div class="col-md-8">
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
      <div class="card-body p-4">
        <h5 class="card-title mb-4" style="color: #004080;">
          <i class="bi bi-speedometer2 me-2"></i> Tableau de bord
        </h5>
        <p class="text-muted mb-4">
          Gérez toutes les fonctionnalités : statistiques, utilisateurs, paramètres.
        </p>
        <div class="d-flex align-items-center">
          <span class="badge bg-success me-3 py-2 px-3" style="border-radius: 20px; font-size: 0.85rem;">
            <i class="bi bi-check-circle me-1"></i> Connecté
          </span>
          <small class="text-muted">
            <i class="bi bi-clock-history me-1"></i> Dernière connexion : 15/06/2023 à 14:30
          </small>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
      <div class="card-body p-4 d-flex flex-column">
        <h5 class="card-title mb-4" style="color: #004080;">
          <i class="bi bi-lightning-charge-fill me-2"></i> Actions rapides
        </h5>
        <div class="d-grid gap-3 mt-auto">
          <a href="utilisateurAdmin.php" class="btn btn-primary btn-sm py-2 px-3" 
             style="background-color: #004080; border-radius: 8px; border: none;">
            <i class="bi bi-people-fill me-2"></i> Gérer les utilisateurs
          </a>
          <button class="btn btn-outline-primary btn-sm py-2 px-3" 
                  style="border-color: #004080; color: #004080; border-radius: 8px;">
            <i class="bi bi-graph-up me-2"></i> Voir les statistiques
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Animations légères -->
<style>
.card:hover {
  transform: translateY(-3px);
  transition: transform 0.3s ease;
}
.btn:hover {
  opacity: 0.9;
}
</style>

      //sidebar fazeet
      const LEVELS = [
        { name: 'Bronze', points: 500, color: '#cd7f32' },
        { name: 'Silver', points: 1000, color: '#c0c0c0' },
        { name: 'Gold', points: 1500, color: '#ffd700' },
        { name: 'Platinum', points: 2000, color: '#e5e4e2' }
      ];
      
        // Points de l'utilisateur 
        let userPoints = parseInt(document.getElementById('user-info').dataset.points);
        document.addEventListener('DOMContentLoaded', function() {
        // Activer les tooltips Bootstrap
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        // Mettre à jour l'affichage des points et niveaux
        updateUserLevel(userPoints);
        });
        // Fonction pour mettre à jour le niveau de l'utilisateur
        function updateUserLevel(points) {
        // Trouver le niveau actuel
        let currentLevel = LEVELS[0]; // Bronze par défaut
        let nextLevel = LEVELS[1];
        let progress = 0;
        
        for (let i = LEVELS.length - 1; i >= 0; i--) {
          if (points >= LEVELS[i].points) {
            currentLevel = LEVELS[i];
            nextLevel = i < LEVELS.length - 1 ? LEVELS[i + 1] : null;
            break;
          }
        }
        
        // Calculer la progression vers le prochain niveau
        if (nextLevel) {
          progress = ((points - currentLevel.points) / (nextLevel.points - currentLevel.points)) * 100;
        } else {
          progress = 100; // Niveau maximum atteint
        }
        
        // Mettre à jour l'interface
        document.getElementById('userPoints').textContent = `${points} pts`;
        document.getElementById('userLevel').textContent = `Niveau ${currentLevel.name}`;
        document.getElementById('progressText').textContent = nextLevel ? `${points}/${nextLevel.points} pts` : 'Niveau maximum atteint';
        document.getElementById('levelProgress').style.width = `${progress}%`;
        
        // Mettre à jour les indicateurs de niveau
        document.querySelectorAll('.level').forEach(levelEl => {
          const levelPoints = parseInt(levelEl.dataset.points);
          levelEl.classList.remove('active', 'disabled');
          if (levelPoints <= currentLevel.points) {
            levelEl.classList.add('active');
          } else if (levelPoints > points) {
            levelEl.classList.add('disabled');
          }
        });
      }
// Toggle sidebar
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const toggleIcon = document.querySelector('.toggle-sidebar i');
    const pointsSection = document.querySelector('.points-card');
    const levelsSection = document.querySelector('.contribution-level');
    const icones=document.querySelectorAll('.profile-menu i');
    sidebar.classList.toggle('collapsed');
    if (sidebar.classList.contains('collapsed')) {
    toggleIcon.classList.remove('bi-chevron-left');
    toggleIcon.classList.add('bi-chevron-right');
    // Animation de disparition
    if (pointsSection) {
      pointsSection.style.transition = 'opacity 0.5s, height 0.3s';
      pointsSection.style.opacity = '0';
      pointsSection.style.height = '0';
      pointsSection.style.margin = '0';
      pointsSection.style.padding = '0';
      pointsSection.style.overflow = 'hidden';
    }
    if (levelsSection) {
      levelsSection.style.transition = 'opacity 0.5s, height 0.3s';
      levelsSection.style.opacity = '0';
      levelsSection.style.height = '0';
      levelsSection.style.margin = '0';
      levelsSection.style.padding = '5%';
      levelsSection.style.overflow = 'hidden';
    }
    icones.forEach(icone => {
    icone.style.fontSize = '1.5rem';
    icone.style.padding = '12px';
    icone.style.marginRight = '15px';
    icone.style.transition = 'all 0.3s ease';
    
    icone.parentElement.addEventListener('mouseenter', () => {
    icone.style.transform = 'scale(1.1)';
    });
    icone.parentElement.addEventListener('mouseleave', () => {
    icone.style.transform = 'scale(1)';
    });
    });
    } else {
    toggleIcon.classList.remove('bi-chevron-right');
    toggleIcon.classList.add('bi-chevron-left');
    
    // Animation d'apparition
    if (pointsSection) {
      pointsSection.style.display = 'block';
      pointsSection.style.opacity = '1';
      pointsSection.style.height = 'auto';
      pointsSection.style.margin = '0 15px 15px';
      pointsSection.style.padding = '15px';
    }
    if (levelsSection) {
      levelsSection.style.display = 'flex';
      levelsSection.style.opacity = '1';
      levelsSection.style.height = 'auto';
      levelsSection.style.margin = '20px 15px 0';
    }
    icones.forEach(icone => {
    icone.style.fontSize = '24px';
    icone.style.padding = '6px';
    icone.style.marginRight = '6px';
    icone.style.transition = 'all 0.3s ease';
    
    icone.parentElement.addEventListener('mouseenter', () => {
    icone.style.transform = 'scale(1.1)';
    });
    icone.parentElement.addEventListener('mouseleave', () => {
    icone.style.transform = 'scale(1)';
    });
    });
    }
    }    

// Activer le carousel avec intervalle
var myCarousel = document.querySelector('#mainCarousel');
var carousel = new bootstrap.Carousel(myCarousel, {
    interval: 5000,
    pause: 'hover'
});

// Détection de la compatibilité vidéo
document.addEventListener('DOMContentLoaded', function() {
    var video = document.getElementById('bg-video');
    if (typeof video.play === 'function') {
        video.play().catch(error => {
            console.log("La lecture automatique a été bloquée:", error);
            video.muted = true;
            video.play();
        });
    }
});
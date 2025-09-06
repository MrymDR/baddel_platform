//fonction pour controler le nombre de photos importés
function limiteImages(n){
  if(n.files.length > 5){
      alert("Vous ne pouvez importer que 5 fichiers !");
      n.value="";
  }
}

function closePopup() {
  popup.style.display = 'none';
  document.body.style.overflow = 'auto';
}

//Les controles de saisie 
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("formcreation");
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    let isValid = true;
    //afficher un message d'erreur
    const showError = (input, message) => {
      input.classList.add("is-invalid");
      let feedback = input.nextElementSibling;
      if (!feedback || !feedback.classList.contains("invalid-feedback")) {
        feedback = document.createElement("div");
        feedback.className = "invalid-feedback";
        input.parentNode.appendChild(feedback);
      }
      feedback.innerText = message; 
    };
    //effacer un message d'erreur
    const clearError = (input) => {
      input.classList.remove("is-invalid");
      let feedback = input.nextElementSibling;
      if (feedback && feedback.classList.contains("invalid-feedback")) {
        feedback.innerText = "";
      }
    };
    //nom
    const nom = document.getElementById("firstName");
    if (nom.value.trim() === "") {
      showError(nom, "Le champ nom est obligatoire.");
      isValid = false;
    } else {
      clearError(nom);
    }

    // Prénom
    const prenom = document.getElementById("lastName");
    if (prenom.value.trim() === "") {
      showError(prenom, "Le champ prénom est obligatoire.");
      isValid = false;
    } else {
      clearError(prenom);
    }

    // Email
    const email = document.getElementById("email");
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email.value && !emailPattern.test(email.value)) {
      showError(email, "Veuillez entrer un email valide.");
      isValid = false;
    } else {
      clearError(email);
    }

    // Pays
    const pays = document.getElementById("pays");
    if (pays.value === "") {
      showError(pays, "Veuillez sélectionner un pays.");
      isValid = false;
    } else {
      clearError(pays);
    }

    // Ville
    const ville = document.getElementById("ville");
    if (ville.value === "") {
      showError(ville, "Veuillez sélectionner une ville.");
      isValid = false;
    } else {
      clearError(ville);
    }

    // Code postal
    const zip = document.getElementById("zip");
    if (!/^\d{4,6}$/.test(zip.value)) {
      showError(zip, "Veuillez entrer un code postal valide (4 à 6 chiffres).");
      isValid = false;
    } else {
      clearError(zip);
    }
  
    // Details de l'article 
    // nom article
    const nomarticle = document.getElementById("nomarticle");
    if (nomarticle.value === "") {
      showError(nomarticle, "Veuillez sélectionner un nom d'aricle valide.");
      isValid = false;
    } else {
      clearError(nomarticle);
    }
    // photo principal
    const imageprinc = document.getElementById("imageprinc");
    if (imageprinc.value === "") {
      showError(imageprinc, "Veuillez sélectionner une photo de l'article à échanger.");
      isValid = false;
    } else {
      clearError(imageprinc);
    }
    //categorie
    const categorie = document.getElementById("categorie");
    if (categorie.value === "") {
      showError(categorie, "Veuillez sélectionner la catégorie de l'article.");
      isValid = false;
    } else {
      clearError(categorie);
    }
    //etat
    const etat = document.getElementById("etat");
    if (etat.value.trim() === "") {
      showError(etat, "Le champ état est obligatoire.");
      isValid = false;
    } else {
      clearError(etat);
    }
    //couleur
    const c = document.getElementById("couleur");
    if (c.value.trim() === "") {
      showError(c, "Le champ couleur est obligatoire.");
      isValid = false;
    } else {
      clearError(c);
    }
    //echange avec 
    const artechange = document.getElementById("artechange");
    if (artechange.value === "") {
      showError(artechange, "Veuillez sélectionner l'article que vous voulez l'échanger avec'.");
      isValid = false;
    } else {
      clearError(artechange);
    }
    //prix estimé
    const prix = document.getElementById("prixestime");
    const v=parseInt(prix.value);
    if (isNaN(v)|| v < 10) {
      showError(prix, "Veuillez sélectionner un prix estimé supérieur ou égal à 10 DT.");
      isValid = false;
    } else {
      clearError(prix);
    }
    //Localisation
    const loc = document.getElementById("loc");
    if (loc.value === "") {
      showError(loc, "Veuillez sélectionner la localisation de l'article.");
      isValid = false;
    } else {
      clearError(loc);
    }
    
    if (isValid) {
      const submitBtn = document.getElementById("submitB");
      const contenuSoum = submitBtn.innerHTML; // Sauvegarde du contenu original
      
      // Désactive le bouton et affiche le spinner
      submitBtn.disabled = true;
      submitBtn.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2"></span>
        Envoi en cours...
      `;
      
      // Soumission après 2 secondes (simulation)
      setTimeout(() => {
        form.submit();
        
        // Optionnel: Réactiver le bouton si la soumission échoue
        setTimeout(() => {
          submitBtn.disabled = false;
          submitBtn.innerHTML = contenuSoum;
        }, 5000); // Annulation après 5s ²si pas de soumission
      }, 2000);
    } else {
      alert("Veuillez renseigner les champs invalides ou manquants en rouge.");
    }
  
  });

  // Gestion du popup
  const previewBtn = document.getElementById('previewBtn');
  const popup = document.getElementById('popup');
  
  if (previewBtn && popup) {
      previewBtn.addEventListener('click', function() {
      popup.style.display = 'flex';
      document.body.style.overflow = 'hidden';
    });
    // Fermer avec le bouton ×
    document.querySelector('.close-popup').addEventListener('click', closePopup);
    
    // Fermer en cliquant à l'extérieur
    popup.addEventListener('click', function(e) {
      if (e.target === popup) {
        closePopup();
      }
    });
  }

  // Gestion du toggle 
  const toggleContainer = document.getElementById('descriptionToggle');
  if (toggleContainer) {
    const toggleHeader = toggleContainer.querySelector('.toggle-header');
    toggleHeader.addEventListener('click', function() {
      toggleContainer.classList.toggle('active');
    });
  }
  // Récupération des éléments
const prixEstime = document.getElementById('prixestime');
const prixOutput = document.getElementById('prixOutput');
const prixPreview = document.querySelector('#prixpreview');
const description = document.getElementById('description');
const localisation = document.getElementById('loc');

// Fonction de mise à jour améliorée
function updatePrev() {
    // Texte simple
    document.getElementById('nompreview').textContent = 
        document.getElementById('nomarticle').value || "[Votre article d'échange]";
    
    document.getElementById('catpreview').textContent = 
        document.getElementById('categorie').value || "[Catégorie]";
    
    document.getElementById('artpreview').textContent = 
        document.getElementById('artechange').value || "[Article à échanger]";
    
    // Description (textarea)
    document.getElementById('despreview').textContent = 
        description.value || "Ajoutez ici une description complète...";
    
    // Localisation (input text)
    document.getElementById('locpreview').textContent = 
        localisation.value || "[Localisation]";
    
    // Prix (range)
    const prixValue = parseInt(prixEstime.value).toLocaleString();
    prixPreview.textContent = prixValue;
    prixOutput.value = prixValue;
}

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', function() {
    updatePrev(); // Met à jour avec les valeurs par défaut
    
    // Écouteurs spécifiques pour chaque champ problématique
    description.addEventListener('input', updatePrev);
    localisation.addEventListener('input', updatePrev);
    prixEstime.addEventListener('input', updatePrev);
    
    // Écouteur général pour les autres champs
    document.getElementById('formcreation').addEventListener('input', function(e) {
        if (e.target.id !== 'description' && 
            e.target.id !== 'loc' && 
            e.target.id !== 'prixestime') {
            updatePrev();
        }
    });
    
    document.getElementById('formcreation').addEventListener('change', function(e) {
        if (e.target.tagName === 'SELECT') {
            updatePrev();
        }
    });
});
    // Gestion de l'image principale
const imageInput = document.getElementById('imageprinc');

imageInput.addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(event) {
            // Sélectionner le premier élément de la galerie
            const galleryItem1 = document.querySelector('.gallery__item--6');
            
            // Créer une nouvelle image
            const imgElement = document.createElement('img');
            imgElement.src = event.target.result;
            imgElement.classList.add('gallery-img');
            imgElement.style.width = '100%';
            imgElement.style.height = '100%';
            imgElement.style.objectFit = 'cover';
            
            // Remplacer le contenu de l'élément de galerie
            galleryItem1.innerHTML = '';
            galleryItem1.appendChild(imgElement);
        }
        
        reader.readAsDataURL(e.target.files[0]);
    }
});

// Gestion des images supplémentaires
const suppImageInput = document.getElementById('imagesupp');
const galleryItems = [
    '.gallery__item--2', 
    '.gallery__item--3', 
    '.gallery__item--4', 
    '.gallery__item--5', 
    '.gallery__item--1'
];

suppImageInput.addEventListener('change', function(e) {
    if (e.target.files) {
        // Réinitialiser toutes les images supplémentaires
        galleryItems.forEach(item => {
            const element = document.querySelector(item);
            element.innerHTML = '<i class="gallery__icon fas fa-image"></i>';
        });
        
        // Afficher les nouvelles images (maximum 5)
        const files = Array.from(e.target.files).slice(0, 5);
        
        files.forEach((file, index) => {
            const reader = new FileReader();
            
            reader.onload = function(event) {
                const galleryItem = document.querySelector(galleryItems[index]);
                
                // Créer une nouvelle image
                const imgElement = document.createElement( 'img');
                imgElement.src = event.target.result;
                imgElement.classList.add('gallery-img');
                imgElement.style.width = '100%';
                imgElement.style.height = '100%';
                imgElement.style.objectFit = 'cover';
                
                // Remplacer le contenu de l'élément de galerie
                galleryItem.innerHTML = '';
                galleryItem.appendChild(imgElement);
            }
            
            reader.readAsDataURL(file);
        });
    }
});

  });


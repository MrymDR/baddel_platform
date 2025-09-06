function calculerMontantRestant() {
  // 1. Récupérer le prix de l'article à échanger
  const prixEchangeElement = document.getElementById('prixestime2');
  const prixEchange = parseFloat(prixEchangeElement.textContent) || 0;
  
  // 2. Récupérer le prix proposé
  const prixPropose = parseFloat(document.getElementById('prixPropose').value) || 0;
  
  // 3. Calculer et afficher le montant restant
  const montantRestant = prixEchange - prixPropose;
  document.getElementById('montantRestant').value = montantRestant.toFixed(2);
  
  // 4. Option: coloration
  const champ = document.getElementById('montantRestant');
  champ.style.color = montantRestant < 0 ? 'red' : 'green';
}
function limiteImages(n){
    if(n.files.length > 4){
        alert("Vous ne pouvez importer que 3 images !");
        n.value="";
    }
  }

//controles de saisie 
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("formEchange");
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
      
      const clearError = (input) => {
        input.classList.remove("is-invalid");
        let feedback = input.nextElementSibling;
        if (feedback && feedback.classList.contains("invalid-feedback")) {
          feedback.innerText = "";
        }
      };
    //nom article
      const nom = document.getElementById("articlePropose");
      if (nom.value.trim() === "") {
        showError(nom, "Le champ nom de l'article proposé est obligatoire.");
        isValid = false;
      } else {
        clearError(nom);
      }
  
      // prix
      const prix = document.getElementById("prixPropose");
      if (prix.value.trim() === "") {
        showError(prix, "Le prix de votre article est obligatoire.");
        isValid = false;
      } else {
        clearError(prix);
      }
  
      // message
      const message = document.getElementById("message");
      if (message.value.length<20 || message.value==="") {
        showError(message, "Veuillez entrer un message de plus de 20 caractères.");
        isValid = false;
      } else {
        clearError(message);
      }
  
      // Localisation
      const loc = document.getElementById("loc");
      if (loc.value === "") {
        showError(loc, "Veuillez sélectionner votre adresse ou région.");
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
          Envoi en cours de votre proposition...
        `;
        
        // Soumission après 2 secondes (simulation)
        setTimeout(() => {
          form.submit();
          
          // Optionnel: Réactiver le bouton si la soumission échoue
          setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = contenuSoum;
          }, 5000); // Annulation après 5s si pas de soumission
        }, 2000);
      } else {
        alert("Veuillez renseigner les champs invalides ou manquants en rouge.");
      }
    
    })  
})
//section droite de propositionEchange.html !!

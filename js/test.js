function validerMotDePasse() {
    mdp = document.getElementById('passs').value;
    cmdp = document.getElementById('conpasss').value;
   
   if (mdp!= cmdp) {
       alert("Les mots de passe ne correspondent pas!");
       return false;
   }
   return true;
}

function confirmerSuppression() {
   return confirm("Êtes-vous sûr de vouloir supprimer cet élément ?");
}
function confirmermodification() {
   return confirm("Êtes-vous sûr de vouloir modifier cet élément ?");
}

// pour la carousel : voici notre code js

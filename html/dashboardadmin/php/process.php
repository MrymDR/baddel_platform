<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si on soumet une seule ligne
    if (isset($_POST['execute_row'])) {
        $rowId = $_POST['execute_row'];
        $ligne = $_POST['lignes'][$rowId];
        
        // Traitement des données
        $champ1 = htmlspecialchars($ligne['champ1']);
        $champ2 = htmlspecialchars($ligne['champ2']);
        $champ3 = htmlspecialchars($ligne['champ3']);
        $champ4 = htmlspecialchars($ligne['champ4']);
        
        echo "<h2>Ligne exécutée :</h2>";
        echo "<p>Champ 1: $champ1</p>";
        echo "<p>Champ 2: $champ2</p>";
        echo "<p>Champ 3: $champ3</p>";
        echo "<p>Champ 4: $champ4</p>";
        
        // Ici vous pouvez traiter la ligne comme vous le souhaitez
        // Par exemple enregistrer en base de données
    }
    // Si on soumet toutes les lignes
    elseif (isset($_POST['submit_all'])) {
        if (!empty($_POST['lignes'])) {
            echo "<h2>Toutes les lignes soumises :</h2>";
            
            foreach ($_POST['lignes'] as $index => $ligne) {
                $champ1 = htmlspecialchars($ligne['champ1']);
                $champ2 = htmlspecialchars($ligne['champ2']);
                $champ3 = htmlspecialchars($ligne['champ3']);
                $champ4 = htmlspecialchars($ligne['champ4']);
                
                echo "<h3>Ligne $index :</h3>";
                echo "<p>Champ 1: $champ1</p>";
                echo "<p>Champ 2: $champ2</p>";
                echo "<p>Champ 3: $champ3</p>";
                echo "<p>Champ 4: $champ4</p>";
                
                // Traitement de chaque ligne
            }
        } else {
            echo "<p>Aucune ligne à traiter</p>";
        }
    }
} else {
    echo "<p>Merci de soumettre le formulaire</p>";
}
?>
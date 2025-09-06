<?php require_once 'connexion.php';?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Votre head existant -->
    <style>
        /* Ajoutez ces styles à votre CSS existant */
        
        .main-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }
        
        .filters-column {
            flex: 0 0 300px; /* Augmenté de 250px à 300px */
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 20px;
            align-self: flex-start;
            height: auto;
            overflow-y: auto;
            font-size: 0.7rem; /* Réduction de la taille du texte */
        }

        /* Ajustements supplémentaires pour les éléments enfants */
        .filter-section h4 {
            font-size: 1rem; /* Taille réduite pour les titres */
            margin-bottom: 8px;
        }

        .filter-section {
            margin-bottom: 15px;
            padding-bottom: 10px;
        }

        .radio-option span,
        .sort-select,
        .location-filter input,
        .distance-option select,
        .price-values span,
        .selected-price label {
            font-size: 0.85
        }
        .content-column {
            flex: 1;
            min-width: 300px;
        }
        
        @media (max-width: 992px) {
            .filters-column {
                position: static;
                width: 100%;
                flex: 0 0 100%;
                margin-bottom: 20px;
            }
        }
        
        /* Styles pour les filtres (copiés depuis la réponse précédente) */
        .filter-section {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .filter-section h4 {
            margin-bottom: 10px;
            color: #333;
        }
        
        .price-range {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
                    .filter-title {
            font-size: 24px;
            font-weight: 700;
            color: #0a2e5c; /* bleu profond */
            background:  #0052cc;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 1px 1px 2px rgba(10, 46, 92, 0.4);
            /*font-family: 'Georgia', serif;*/
            letter-spacing: 1px;    
            margin-bottom: 15px;
            display: inline-block;
            padding-bottom: 5px;
            }

    </style>
</head>
<body>
    
   
    <div class="main-container">
        <!-- Colonne des filtres -->
         <form method="post" name="formfiltre" action="../php/filtre.php"?>
            <div class="filters-column">
            <!-- Filtre par tri -->
            <div class="filter-section">
                <h4>Trier par</h4>
                <select class="sort-select" name="sort">
                    <option  value="recent">Plus récent</option>
                    <option value="price_asc">Prix croissant</option>
                    <option value="price_desc">Prix décroissant</option>
                    <option value="popular">Plus populaire</option>
                </select>
            </div>
            <!-- Filtre par prix -->
            <div class="filter-section">
                <h4>Prix</h4>
                <div class="price-range">
                    <input type="range" id="priceRange" min="0" max="10000" step="100" value="5000" class="slider">
                    <div class="price-values">
                        <span id="minPrice">0 DT</span>
                        <span id="maxPrice" >10000 DT</span>
                    </div>
                    <div class="selected-price">
                        <label for="selectedPrice">Prix maximum :</label>
                        <input type="number" name="maxPrice" id="selectedPrice" value="5000" min="0" max="10000">
                        <span>DT</span>
                    </div>
                </div>
            </div>

            <!-- Filtre par catégories -->
            <div class="filter-section">
                <h4>Catégories</h4>
                <div class="category-options">
                    <?php
                    // Récupérer les catégories depuis la base de données
                    $reqCategories = $bdd->query("SELECT DISTINCT categorie FROM annonce");
                    $categories = $reqCategories->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    
                    <label class="radio-option">
                        <input type="radio" name="category" value="all" checked>
                        <span>Toutes catégories</span>
                    </label>
                    
                    <?php foreach ($categories as $cat): ?>
                    <label class="radio-option">
                        <input type="radio" name="category" value="<?= htmlspecialchars($cat['categorie']) ?>">
                        <span><?= htmlspecialchars($cat['categorie']) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="filter-section">
                <h4>Couleur</h4>
                <div class="color-palette">
                    <?php
                    // Récupérer les couleurs depuis la base de données
                    $reqColors = $bdd->query("SELECT DISTINCT couleur FROM annonce WHERE couleur IS NOT NULL");
                    $colors = $reqColors->fetchAll(PDO::FETCH_ASSOC);
                    
                    // Tableau de correspondance couleur => code hex
                    $colorCodes = [
                        'Marron' => '#432e02',
                        'Vert' => '#00FF00',
                        'Bleu' => '#0000FF',
                        'Noir' => '#000000',
                        'Blanc' => '#FFFFFF',
                        'Jaune' => '#FFFF00',
                        'Gris' => '#808080'
                    ];
                    
                    foreach ($colors as $index => $color): 
                        $colorName = trim($color['couleur']);
                        if (!empty($colorName) && isset($colorCodes[$colorName])): 
                            $colorHex = $colorCodes[$colorName];
                            $inputId = "color_" . $index;
                        ?>
                        <input type="radio" 
                            name="color" 
                            value="<?= htmlspecialchars(strtolower($colorName)) ?>" 
                            id="<?= $inputId ?>" 
                            style="display: none;">
                        
                        <label for="<?= $inputId ?>" class="color-option"
                            style="background-color: <?= $colorHex ?>;
                            <?= $colorName === 'Blanc' ? 'border: 1px solid #ccc;' : '' ?>">
                        </label>
                    <?php endif; 
                endforeach; ?>
                </div>
            </div>
            <!-- Filtre par localisation -->
            <div class="filter-section">
                <h4>Localisation</h4>
                <div class="location-filter">
                    <input type="text" name="location" placeholder="Saisir une ville" id="locationInput">
                </div>
            </div>
            <!-- Filtre par état -->
            <div class="filter-section">
                <h4>État</h4>
                <div class="condition-options">
                    <label class="radio-option">
                        <input type="radio" name="condition" value="all" checked>
                        <span>Tous état</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="condition" value="new">
                        <span>Neuf</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="condition" value="used">
                        <span>Peu utilisé</span>
                    </label>
                </div>
            </div>

            <div class="filter-actions">
                <button type="submit" class="apply-filters btn btn-primary">Appliquer</button>
                <button class="reset-filters btn btn-secondary">Réinitialiser</button>
            </div>
            </form>
        </div>
        
        <!-- Colonne du contenu principal -->
        <div class="content-column">
            <div class="container">
                <div class="row justify-content-center">
                     <?php include('produits.php');?>
                </div>
            </div>
        </div>
    </div>


    <script>
    // Script pour les filtres
    document.addEventListener('DOMContentLoaded', function() {
        // Synchroniser le range et l'input prix
        const priceRange = document.getElementById('priceRange');
        const selectedPrice = document.getElementById('selectedPrice');
        
        priceRange.addEventListener('input', function() {
            selectedPrice.value = this.value;
        });
        
        selectedPrice.addEventListener('input', function() {
            if (this.value > 10000) this.value = 10000;
            if (this.value < 0) this.value = 0;
            priceRange.value = this.value;
        });
        
        // Appliquer les filtres
        document.querySelector('.apply-filters').addEventListener('click', function() {
            const filters = {
                maxPrice: selectedPrice.value,
                category: document.querySelector('input[name="category"]:checked').value,
                sort: document.querySelector('.sort-select').value,
                location: document.getElementById('locationInput').value,
                distance: document.getElementById('distanceSelect').value,
                color: document.querySelector('.color-option.selected')?.dataset.color || '',
                condition: document.querySelector('input[name="condition"]:checked').value
            };
            
            // Ici vous pouvez envoyer les filtres via AJAX ou recharger la page avec les paramètres
            console.log('Filtres appliqués:', filters);
            alert('Filtres appliqués - Cette fonctionnalité nécessite une implémentation backend');
        });
        
        // Réinitialiser les filtres
        document.querySelector('.reset-filters').addEventListener('click', function() {
            priceRange.value = 5000;
            selectedPrice.value = 5000;
            document.querySelector('input[name="category"][value="all"]').checked = true;
            document.querySelector('.sort-select').value = 'recent';
            document.getElementById('locationInput').value = '';
            document.getElementById('distanceSelect').value = '10';
            document.querySelectorAll('.color-option').forEach(btn => {
                btn.classList.remove('selected');
            });
            document.querySelector('input[name="condition"][value="all"]').checked = true;
        });
        
        // Sélection des couleurs
        document.querySelectorAll('.color-option').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('.color-option').forEach(btn => {
                    btn.classList.remove('selected');
                });
                this.classList.add('selected');
            });
        });
    });
    </script>

<style>
.filters-container {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.filter-section {
  margin-bottom: 20px;
  padding-bottom: 15px;
  border-bottom: 1px solid #eee;
}

.filter-section h4 {
  margin-bottom: 10px;
  color: #333;
}

.price-range {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.price-values {
  display: flex;
  justify-content: space-between;
}

.slider {
  width: 100%;
}

.selected-price {
  display: flex;
  align-items: center;
  gap: 5px;
}

.selected-price input {
  width: 80px;
  padding: 5px;
}

.radio-option {
  display: flex;
  align-items: center;
  margin-bottom: 8px;
  cursor: pointer;
}

.radio-option input {
  margin-right: 8px;
}

.sort-select, .location-filter input, .distance-option select {
  width: 100%;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.location-filter {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.distance-option {
  display: flex;
  align-items: center;
  gap: 10px;
}

.color-palette {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.color-option {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  cursor: pointer;
  border: 2px solid transparent;
}

.color-option:hover, .color-option.selected {
  border-color: #333;
}

.filter-actions {
  display: flex;
  gap: 10px;
  margin-top: 20px;
}

.filter-actions button {
  padding: 10px 15px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.apply-filters {
  background-color: #f68b1e;
  color: white;
}

.reset-filters {
  background-color: #e9ecef;
}
</style>
</body>
</html>
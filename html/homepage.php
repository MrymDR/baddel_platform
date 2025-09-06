<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le printemps des promos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            color: #333;
            background-color: #f5f5f5;
        }
        
        .promo-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .header {
            grid-column: 1 / -1;
            text-align: center;
            margin-bottom: 10px;
        }
        
        h1 {
            font-size: 28px;
            margin-bottom: 5px;
            color: #d82c2c;
        }
        
        .app-exclusive {
            font-size: 16px;
            color: #666;
            font-style: italic;
        }
        
        .main-offer {
            grid-column: 1 / -1;
            background-color: #fff;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .main-offer h2 {
            font-size: 24px;
            color: #d82c2c;
            margin: 0 0 10px 0;
        }
        
        .main-offer p {
            font-size: 18px;
            margin: 0;
            font-weight: bold;
        }
        
        .flash-sale {
            grid-column: 1 / -1;
            text-align: center;
            font-size: 22px;
            color: #d82c2c;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .flash-description {
            grid-column: 1 / -1;
            text-align: center;
            font-size: 16px;
            color: #666;
            margin-bottom: 20px;
        }
        
        .offer-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .offer-card h3 {
            font-size: 18px;
            margin: 0 0 10px 0;
            color: #d82c2c;
        }
        
        .offer-card .price {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
            color: #000;
        }
        
        .offer-card .description {
            font-size: 16px;
            color: #666;
        }
        
        .discount-offer {
            background-color: #fff;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: #d82c2c;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .offer-description {
            background-color: #fff;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            font-size: 16px;
            color: #666;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .footer {
            grid-column: 1 / -1;
            text-align: center;
            font-size: 16px;
            color: #666;
            margin-top: 30px;
        }
        
        /* Pour les éléments qui doivent prendre toute la largeur */
        .full-width {
            grid-column: 1 / -1;
        }
    </style>
</head>
<body>
    <div class="promo-grid">
        <div class="header">
            <h1>Le printemps des promos</h1>
            <div class="app-exclusive">@ Exclusivité Appli</div>
        </div>
        
        <div class="main-offer">
            <h2>15€ offerts</h2>
            <p>dès 200€ d'achat</p>
        </div>
        
        <div class="flash-sale">VENTE FLASH</div>
        <div class="flash-description">Prix exclusifs rafraîchissement.</div>
        
        <!-- Première ligne de 2 cartes -->
        <div class="offer-card">
            <h3>L'offre spéciale</h3>
            <div class="price">195 €</div>
            <div class="description">Tondeuse thermique<br>42cm - 45L</div>
        </div>
        
        <div class="discount-offer">Jusqu'à -50%</div>
        
        <!-- Deuxième ligne de 2 cartes -->
        <div class="offer-description">Sélection literie et matelas</div>
        
        <div class="discount-offer">Jusqu'à -12%</div>
        
        <!-- Troisième ligne de 2 cartes -->
        <div class="offer-description full-width">Mobilier et salle de bain</div>
        
        <div class="footer">Pannonisé</div>
    </div>

    <script>
        // JavaScript optionnel pour des interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Ajouter des effets au survol par exemple
            const cards = document.querySelectorAll('.offer-card, .discount-offer');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.transition = 'transform 0.2s ease';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
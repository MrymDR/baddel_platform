<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partenaires BADDEL</title>
    <style>
        .partenaires-section {
            padding: 40px 0;
            background-color: #f8f9fa;
            text-align: center;
        }
        
        .partenaires-title {
            font-size: 28px;
            margin-bottom: 30px;
            color: #333;
        }
        
        .partenaires-carousel {
            width: 100%;
            margin: 0 auto;
            overflow: hidden;
            position: relative;
        }
        
        .partenaires-container {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }
        
        .partenaire-logo {
            min-width: 100px;
            height: 120px;
            margin: 0 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .partenaire-logo img {
            max-width: 100%;
            max-height: 100%;
            filter: grayscale(100%);
            transition: filter 0.3s;
        }
        
        .partenaire-logo img:hover {
            filter: grayscale(0%);
        }
    </style>
</head>
<body>
    <section class="partenaires-section">
        <h3>Les marques que vour pourriez trouvez sur BADDEL</h3>
        <div class="partenaires-carousel">
            <div class="partenaires-container" id="partenairesContainer">
                <!-- Les logos des partenaires seront ajoutés ici par JavaScript -->
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Liste des partenaires (remplacez par vos propres logos)
            const partenaires = [
                { name: "Partenaire 1", logo: "https://lucid.communiti.corsica/img/back/back-l-oreal.png" },
                { name: "Partenaire 2", logo: "https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/LG_logo_%282014%29.svg/1200px-LG_logo_%282014%29.svg.png" },
                { name: "Partenaire 3", logo: "https://upload.wikimedia.org/wikipedia/commons/thumb/7/76/Louis_Vuitton_logo_and_wordmark.svg/840px-Louis_Vuitton_logo_and_wordmark.svg.png" },
                { name: "Partenaire 4", logo: "https://logo-marque.com/wp-content/uploads/2021/03/Kia-Logo.png" },
                { name: "Partenaire 5", logo: "https://upload.wikimedia.org/wikipedia/commons/thumb/0/0c/New_Beko_logo.svg/1200px-New_Beko_logo.svg.png" },
                { name: "Partenaire 6", logo: "https://upload.wikimedia.org/wikipedia/commons/thumb/4/48/Dell_Logo.svg/1200px-Dell_Logo.svg.png" },
                { name: "Partenaire 7", logo: "https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Samsung_Logo.svg/2560px-Samsung_Logo.svg.png" },
                { name: "Partenaire 8", logo: "https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg" }


            ];

            const container = document.getElementById('partenairesContainer');
            
            // Dupliquer les partenaires pour un défilement infini
            const partenairesDoubles = [...partenaires, ...partenaires];
            
            // Ajouter les logos dans le container
            partenairesDoubles.forEach(partenaire => {
                const logoDiv = document.createElement('div');
                logoDiv.className = 'partenaire-logo';
                logoDiv.innerHTML = `<img src="${partenaire.logo}" alt="${partenaire.name}">`;
                container.appendChild(logoDiv);
            });

            // Configuration du carrousel
            let currentPosition = 0;
            const itemWidth = 240; // Largeur d'un item (200px + 20px margin de chaque côté)
            const totalItems = partenaires.length;
            const speed = 1; // Vitesse de défilement (en pixels)
            
            function animate() {
                currentPosition -= speed;
                
                // Si on a atteint la fin de la première série de logos, on revient au début
                if (currentPosition <= -itemWidth * totalItems) {
                    currentPosition = 0;
                }
                
                container.style.transform = `translateX(${currentPosition}px)`;
                requestAnimationFrame(animate);
            }
            
            // Démarrer l'animation
            animate();
        });
    </script>
</body>
</html>
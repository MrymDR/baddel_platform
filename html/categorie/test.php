<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Catégories</title>
    <style>
        .categories-section {
            padding: 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 40px;
            font-weight: 700;
            color: #333;
        }
        
        .category-card {
            height: 200px;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(255, 102, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-size: cover;
            background-position: center;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(255, 102, 0, 0.4);
        }
        
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.15);
            z-index: 1;
        }
        
        .category-overlay {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 20px;
        }
        
        /* Style pour les 5 cartes par ligne */
        .row-5-cols .col-custom {
            flex: 0 0 20%;
            max-width: 20%;
            padding: 0 10px;
        }
        
        @media (max-width: 992px) {
            .row-5-cols .col-custom {
                flex: 0 0 33.3333%;
                max-width: 33.3333%;
            }
        }
        
        @media (max-width: 768px) {
            .row-5-cols .col-custom {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }
        
        .category-letter {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 10px;
            background-color: rgba(255, 102, 0, 0.8);
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        
        .category-title {
            font-size: 1.2rem;
            font-weight: 600;
            text-align: center;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }
        
        .cuisine-card { background-image:url('categorie/3.jpg'); }
        .auto-card { background-image: url('categorie/5.jpg'); }
        .telephone-card { background-image: url('categorie/3.jpg'); }
        .electronique-card { background-image: url('categorie/4.jpg'); }
        .gaming-card { background-image: url('categorie/2.jpg'); }
        .outillage-card { background-image: url('categorie/9.jpg'); }
        .randonnee-card { background-image: url('categorie/6.jpg'); }
        .informatique-card { background-image: url('categorie/7.jpg'); }
        .sport-card { background-image: url('categorie/1.jpg'); }
    </style>
</head>
<body>
    <section class="categories-section">
        <div class="container">
            <h2 >Nos catégories</h2>
            
            <!-- Première ligne avec 4 cartes -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card cuisine-card">
                        <div class="category-overlay">
                            <span class="category-letter">C</span>
                            <h3 class="category-title">Cuisine </h3>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card auto-card">
                        <div class="category-overlay">
                            <span class="category-letter">A</span>
                            <h3 class="category-title">Automobile et Véhicules</h3>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card telephone-card">
                        <div class="category-overlay">
                            <span class="category-letter">T</span>
                            <h3 class="category-title">Technologie et appareils</h3>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card electronique-card">
                        <div class="category-overlay">
                            <span class="category-letter">E</span>
                            <h3 class="category-title">Électronique</h3>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Deuxième ligne avec 5 cartes -->
            <div class="row row-5-cols">
                <div class="col-custom mb-4">
                    <div class="category-card gaming-card">
                        <div class="category-overlay">
                            <span class="category-letter">G</span>
                            <h3 class="category-title">Gaming</h3>
                        </div>
                    </div>
                </div>
                
                <div class="col-custom mb-4">
                    <div class="category-card outillage-card">
                        <div class="category-overlay">
                            <span class="category-letter">O</span>
                            <h3 class="category-title">Outillage</h3>
                        </div>
                    </div>
                </div>
                
                <div class="col-custom mb-4">
                    <div class="category-card randonnee-card">
                        <div class="category-overlay">
                            <span class="category-letter">R</span>
                            <h3 class="category-title">Rangements et accessoires</h3>
                        </div>
                    </div>
                </div>
                
                <div class="col-custom mb-4">
                    <div class="category-card informatique-card">
                        <div class="category-overlay">
                            <span class="category-letter">I</span>
                            <h3 class="category-title">Immobiliers</h3>
                        </div>
                    </div>
                </div>
                
                <div class="col-custom mb-4">
                    <div class="category-card sport-card">
                        <div class="category-overlay">
                            <span class="category-letter">S</span>
                            <h3 class="category-title">Sport et bien-etre</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>commission</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/signup.css">
</head>
<style>
        body {
            margin: 0;
            padding: 0;
            color: white;
            font-family: Arial, sans-serif;
        }
        
        #video-background {
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            width: 100%;
            height: auto;
            z-index: -1;
            object-fit: cover;
        }
        
        .content {
            position: relative;
            z-index: 1;
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.5);
        }
    </style>
<body>
 <video autoplay muted loop id="video-background">
        <source src="../assets/images/2.mp4" type="video/mp4">
        Votre navigateur ne supporte pas les vidéos HTML5.
    </video>   
<!-- Logo -->
    <header class="main-header">
        <div class="container">
            <div class="row align-items-center">
    <div class="col-md-2 text-center text-md-start">
        <a href="#">
            <img src="../assets/images/BADDEL (1) (2).png" alt="Baddel" class="logo">
        </a>
    </div>
</div>
</div>


  <section class="comm">
    <div class="comm-container">
        <div class="comm-header">
            <h3>Votre commission :</h3>
            <div class="comm-icon">
                <img src="../assets/images/fléche.png" alt="Icône commission" class="pulse">
            </div>
        </div>
        
        <div class="comm-amount animate-float">
            <h1>5 DT</h1>
        </div>
        
        <div class="comm-buttons">
            <a href="https://knct.me/AfeImV45H" type="submit" class="btn-points ripple">Payer maintenant</a>
        </div>
        
        <div class="comm-info">
            <p class="info-tooltip">ℹ️ <span class="tooltip-text">Vous pouvez payer avec vos points fidélité ou par carte bancaire</span></p>
        </div>
    </div>
</section>

<style>
    .comm {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        max-width: 650px;
        padding: 3rem 2rem;
        margin: 2rem auto;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .comm-container {
        text-align: center;
    }
    
    .comm-header {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        margin-bottom: 1.5rem;
    }
    
    .comm-header h3 {
        color: #4a5568;
        font-size: 1.5rem;
        margin: 0;
    }
    
    .comm-icon img {
        width: 40px;
        height: 40px;
        transition: transform 0.3s ease;
    }
    
    .comm-icon img:hover {
        transform: rotate(15deg);
    }
    
    .comm-amount {
        background: white;
        padding: 1.5rem;
        border-radius: 10px;
        margin: 1.5rem 0;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .comm-amount h1 {
        color: #2d3748;
        font-size: 3rem;
        margin: 0;
        font-weight: 700;
    }
    
    .comm-details {
        margin-top: 0.5rem;
        color: #718096;
        font-size: 0.9rem;
    }
    
    .deadline {
        color: #e53e3e;
        font-weight: 600;
    }
    
    .comm-buttons {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: 2rem;
    }
    
    .comm-buttons button {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-pay {
        background-color: #4299e1;
        color: white;
    }
    
    .btn-pay:hover {
        background-color: #e2e8f0;
        color: #2d3748;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(66, 153, 225, 0.4);
    }
    
    .btn-points {
        background-color:darkorange ;
        color:white;
    }
    
    .btn-points:hover {
        background-color: #e2e8f0;
        color: #2d3748;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .comm-info {
        margin-top: 1.5rem;
        position: relative;
    }
    
    .info-tooltip {
        cursor: pointer;
        display: inline-block;
    }
    
    .tooltip-text {
        visibility: hidden;
        width: 200px;
        background-color: #2d3748;
        color: #fff;
        text-align: center;
        border-radius: 6px;
        padding: 8px;
        position: absolute;
        z-index: 1;
        bottom: 125%;
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: opacity 0.3s;
        font-size: 0.8rem;
    }
    
    .info-tooltip:hover .tooltip-text {
        visibility: visible;
        opacity: 1;
    }
    
    /* Animations */
    .pulse {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    
    .ripple {
        position: relative;
        overflow: hidden;
    }
    
    .ripple:after {
        content: "";
        display: block;
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        pointer-events: none;
        background-image: radial-gradient(circle, #fff 10%, transparent 10.01%);
        background-repeat: no-repeat;
        background-position: 50%;
        transform: scale(10, 10);
        opacity: 0;
        transition: transform .5s, opacity 1s;
    }
    
    .ripple:active:after {
        transform: scale(0, 0);
        opacity: 0.3;
        transition: 0s;
    }
</style>

</body>
<footer style="background-color: white; text-align: center; padding: 20px;color:grey; ">
  <p>&copy; Tous droits réservés pour BADDEL 2025</p>
</footer>
</html>
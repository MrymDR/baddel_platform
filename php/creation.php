<?php
session_start();
include('connexion.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../html/signup.php");
    exit();
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST)&& !empty($_POST)){
        $nom=$_POST["nom_article"];
        $ctg=$_POST["categorie"];
        $artech=$_POST["article_echange"];
        $prix=$_POST["prix_estime"];
        $loc=$_POST["localisation"];
        $desc=$_POST["descrip"];
        $col=$_POST["couleur"];
        $stmt = $bdd->prepare("INSERT INTO annonce (id_client,nom_article, categorie, article_echange, prix_estime, localisation, descrip,couleur) 
                               VALUES (?,?, ?, ?, ?, ?, ?,?)");
        $stmt->execute([$_SESSION['user_id'],$nom, $ctg, $artech, $prix, $loc, $desc,$col]); // plus securisee que de mettre les variables directement 
        $id_annonce=$bdd->lastInsertId(); //car l'id est auto increment

        //récuperation des images à faire plus tard 
        if (isset($_FILES['imageprinc']) && $_FILES['imageprinc']['error'] === 0) {
            $imagePrincipale = file_get_contents($_FILES['imageprinc']['tmp_name']);
            $stmt = $bdd->prepare("INSERT INTO images (id_annonce, image) VALUES (?, ?)");
            $stmt->bindParam(1, $id_annonce);//injecter $annonce_id en premier(1)
            $stmt->bindParam(2, $imagePrincipale, PDO::PARAM_LOB);//pour dire que cette var vontient un BLOB non une chaine de car
            $stmt->execute();
        }

        if (isset($_FILES['imagesupp'])) {
            $n = count($_FILES['imagesupp']['name']); //nbre d'images
            for ($i = 0; $i < $n; $i++) {
            if ($_FILES['imagesupp']['error'][$i] === 0 && is_uploaded_file($_FILES['imagesupp']['tmp_name'][$i])) {//s'il ya aucune erreur entre !
            $imgsupp = file_get_contents($_FILES['imagesupp']['tmp_name'][$i]);
            $stmt = $bdd->prepare("INSERT INTO images (id_annonce, image) VALUES (?, ?)");
            $stmt->bindParam(1, $id_annonce);
            $stmt->bindParam(2, $imgsupp, PDO::PARAM_LOB);
            $stmt->execute();
        }
        }
        }

        $_SESSION['annonce_cree']=true;
        header("Location: ../html/utilisateur.php");
        exit;
    }
    else{
        $_SESSION['form_erreur']=true;
        echo "verifier les champs !";
        header("Location: ../html/creationEchange.php");
        exit;
    }

}else {
    $_SESSION['form_erreur']=true;
    echo "verifier la méthode d'envoi !";
    header("Location: ../html/creationEchange.php");
    exit;
}


?>

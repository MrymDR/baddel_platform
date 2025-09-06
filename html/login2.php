<?php
session_start();
include('connoracle.php'); // connexion Oracle via PDO

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: signup.php?error=method");
    exit();
}

// Récupération des données
$nom = $_POST['nom'] ?? null;
$prenom = $_POST['prenom'] ?? null;
$email = $_POST['mail'] ?? null;
$mdp = $_POST['pass'] ?? null;
$confirme = $_POST['conpass'] ?? null;
$tel = $_POST['tel'] ?? null;

// Vérification des champs
if (empty($nom) || empty($prenom) || empty($email) || empty($mdp) || empty($confirme) || empty($tel)) {
    header("Location: signup.php?error=empty");
    exit();
}

// Vérification que les mots de passe correspondent
if ($mdp !== $confirme) {
    header("Location: signup.php?error=mdp");
    exit();
}

// Hash du mot de passe 
$mdp_hashed = password_hash($mdp, PASSWORD_DEFAULT);

try {
    $req = $conn->prepare("
        INSERT INTO client_pfa (id_client, nom, prenom, email, mdp, telephone)
        VALUES (seq_client_id.NEXTVAL, :nom, :prenom, :email, :mdp, :tel)
    ");

    $req->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':mdp' => $mdp_hashed,
        ':tel' => $tel
    ]);

    $_SESSION['user_id'] = $conn->lastInsertId(); // Peut ne pas marcher avec Oracle
    $_SESSION['email'] = $email;

    header("Location: utilisateur.php?inscription=ok");
    exit();
} catch (PDOException $e) {
    header("Location: signup.php?error=db&msg=" . urlencode($e->getMessage()));
    exit();
}
?>

<?php
try {
    $conn = new PDO("oci:dbname=//localhost:1521/XE;charset=AL32UTF8", "scott", "tiger");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à Oracle via PDO : " . $e->getMessage());
}
?>

<?php
session_destroy();
unset($_SESSION['user_id']);
header('Location: accueil.php');
exit();
?>
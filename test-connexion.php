<?php
// 1.d : si la connexion échoue, config.php arrête le script avant la suite
require "includes/config.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Test de connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Test de connexion</h1>
    <p>Connexion réussie</p>
    <p><a href="liste.php">Voir les demandes</a></p>
</body>
</html>

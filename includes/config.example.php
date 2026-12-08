<?php
$host = "localhost";
$port = 3306;
$dbname = "BD_Hotel";
$user = "VOTRE_UTILISATEUR";
$password = "VOTRE_MOT_DE_PASSE";
$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
try {
$pdo = new PDO($dsn, $user, $password, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
} catch (PDOException $e) {
die("Erreur de connexion : " . $e->getMessage());
}
?>
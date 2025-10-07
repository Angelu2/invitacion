<?php
$host = "localhost";
$user = "root"; // o tu usuario
$pass = "";     // tu contraseña si la tienes
$db   = "invitacion";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}
?>

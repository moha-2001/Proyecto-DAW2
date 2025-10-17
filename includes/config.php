<?php
// includes/config.php
session_start();

$host = 'localhost';
$dbname = 'autofacturar';
$username = 'root'; 
$password = 'Moha2001.';      

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
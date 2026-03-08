<?php
// db.php
$host = 'localhost';
$db   = 'rebrandgamedb';
$user = 'ezphera';
$pass = 'ezphera2024@#TECH';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Aquí podrías loguear el error y no mostrarlo al usuario
    die(json_encode(['error' => 'Error al conectar a la base de datos']));
}
?>

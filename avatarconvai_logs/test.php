<?php
class DBConfig {
    public const DB_NAME = 'rebrandgamedb';
    public const DB_USER = 'ezphera';
    public const DB_PASSWORD = 'ezphera2024@#TECH'; 
    public const DB_HOST = '143.198.14.161';
    public const DB_CHARSET = 'utf8mb4';
}

try {
    $dsn = 'mysql:host=' . DBConfig::DB_HOST . ';dbname=' . DBConfig::DB_NAME . ';charset=' . DBConfig::DB_CHARSET;
    $pdo = new PDO($dsn, DBConfig::DB_USER, DBConfig::DB_PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "✅ Conexión exitosa";
} catch (PDOException $e) {
    echo "❌ Error de conexión: " . $e->getMessage();
}

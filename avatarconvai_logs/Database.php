<?php
require_once 'config.php'; 
class Database {
    private $pdo;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        $dsn = 'mysql:host=' . DBConfig::DB_HOST . ';dbname=' . DBConfig::DB_NAME . ';charset=' . DBConfig::DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, DBConfig::DB_USER, DBConfig::DB_PASSWORD, $options);
           // echo "Connection successful!";
        } catch (PDOException $e) {
           // echo "Connection failed: " . $e->getMessage();
        }
    }

    public function getPDO() {
        return $this->pdo;
    }
}

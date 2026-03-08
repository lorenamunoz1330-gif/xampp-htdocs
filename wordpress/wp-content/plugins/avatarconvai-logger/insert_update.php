<?php
// Permitir CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");

// Incluye tu conexión
require_once 'Database.php';

class DataHandler {
    private $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getPDO();
    }

    public function insertData($json) {
        try {
            // Prepara el insert (ajusta columnas según tu tabla)
            $stmt = $this->pdo->prepare("
                INSERT INTO avatarconvai_logs (json_data, created_at) 
                VALUES (:json_data, NOW())
            ");
            
            $stmt->execute([
                ':json_data' => $json
            ]);

            return "✅ Grupo insertado exitosamente.";
        } catch (PDOException $e) {
            return "❌ Error en la operación: " . $e->getMessage();
        }
    }
}

// Procesar solo si es POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $handler = new DataHandler();

    // Recibir crudo desde Unity (application/json)
    $rawData = file_get_contents("php://input");
    $decoded = json_decode($rawData, true);

    if ($decoded !== null) {
        // Guardamos el JSON original como string
        echo $handler->insertData($rawData);
    } else {
        echo "❌ Error: No se recibió un JSON válido. Recibido: " . $rawData;
    }
}

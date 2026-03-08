<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json; charset=UTF-8");

require_once 'Database.php';

class DataHandler {
    private $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getPDO();
    }

    public function insertData($json, $decoded) {
        try {
           /* $requiredFields = ['empresa', 'telefono', 'email'];
            $hasValidField = false;

            foreach ($requiredFields as $field) {
                if (!empty($decoded[$field]) && trim($decoded[$field]) !== "-" && trim($decoded[$field]) !== "") {
                    $hasValidField = true;
                    break;
                }
            }

            if (!$hasValidField) {
                return ["status" => "skip", "message" => "⚠️ Registro ignorado: faltan datos clave."];
            }*/

           /* $stmtCheck = $this->pdo->prepare("
                SELECT COUNT(*) FROM avatarconvai_logs 
                WHERE JSON_EXTRACT(json_data, '$.nombre_completo') = :nombre
                  AND (JSON_EXTRACT(json_data, '$.email') = :email OR JSON_EXTRACT(json_data, '$.telefono') = :telefono)
            ");
            $stmtCheck->execute([
                ':nombre' => $decoded['nombre_completo'] ?? '',
                ':email' => $decoded['email'] ?? '',
                ':telefono' => $decoded['telefono'] ?? ''
            ]);

            if ($stmtCheck->fetchColumn() > 0) {
                return ["status" => "skip", "message" => "Registro duplicado. No se insertó."];
            }
            */

            
           date_default_timezone_set('America/Bogota'); 
            $fechaActual = date('Y-m-d H:i:s');

            $stmt = $this->pdo->prepare("
                INSERT INTO avatarconvai_logs (json_data, created_at) 
                VALUES (:json_data, :created_at)
            ");
            $stmt->execute([
                ':json_data' => $json,
                ':created_at' => $fechaActual
            ]);

            $stmt->execute([
                ':json_data' => $json
            ]);

            return ["status" => "success", "message" => "Datos insertados correctamente."];
        } catch (PDOException $e) {
            return ["status" => "error", "message" => "Error en la operación: " . $e->getMessage()];
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $handler = new DataHandler();

    $rawData = file_get_contents("php://input");
    if (!empty($rawData)) {
        $decoded = json_decode($rawData, true);

        if ($decoded !== null) {
            if (isset($decoded['error']) && $decoded['error'] === 'NO_JSON') {
                echo json_encode([
                    "status" => "skip",
                    "message" => "Registro ignorado porque contiene error NO_JSON."
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $requiredFields = ['empresa', 'telefono', 'email','comentario_cualitativo'];
            $hasValidField = false;
            foreach ($requiredFields as $field) {
                if (trim($decoded[$field]) == "-") {
                    $hasValidField = true;
                    break;
                }
            }

            if ($hasValidField) {
                return ["status" => "skip", "message" => "Registro ignorado: no hay datos validos '-' "];
            }else{
                echo json_encode($handler->insertData($rawData, $decoded), JSON_UNESCAPED_UNICODE);
            }           
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "JSON inválido"
            ], JSON_UNESCAPED_UNICODE);
        }
    } else {
        echo json_encode([
            "status" => "error", 
            "message" => "No se recibió ningún dato"
        ], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
}

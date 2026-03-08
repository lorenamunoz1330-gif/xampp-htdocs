<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once 'Database.php';

class DataHandler {
    private $pdo;
    private $googleScriptUrl = "https://script.google.com/macros/s/AKfycbzwP0oEK62QLseNBVsQGx0Qtic19ZiTdgF7jjVDuxVyYw2j97-N5mNtnSq8cPwYI_NJUw/exec";

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getPDO();
    }

    public function insertData($data) {
        if ($this->pdo === null) {
            return ['status' => 'error', 'message' => 'No hay conexión a la base de datos'];
        }

        try {
            // Datos recibidos
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $usage_count     = (int) ($data['usage_count'] ?? 0);
            $clic_start      = (int) ($data['clic_start'] ?? 0);
            $clic_retry      = (int) ($data['clic_retry'] ?? 0);
            $clic_download   = (int) ($data['clic_download'] ?? 0);
            $clic_take_photo = (int) ($data['clic_take_photo'] ?? 0);

            // Zona horaria
            date_default_timezone_set('America/Bogota');
            $fechaActual = date('Y-m-d H:i:s');
            $fechaHoy = date('Y-m-d'); // Solo la fecha (sin hora)

            $this->pdo->beginTransaction();
            $inicioDia = date('Y-m-d 00:00:00');
            $finDia = date('Y-m-d 23:59:59');

            $checkStmt = $this->pdo->prepare("
                SELECT id 
                FROM data_acv_app
                WHERE ip = :ip
                AND created_ad >= :inicioDia
                AND created_ad < :finDia
            ");
            $checkStmt->execute([
                ':ip' => $ip,
                ':inicioDia' => $inicioDia,
                ':finDia' => $finDia
            ]);


            $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                // 🔁 Actualizar valores (sin tocar la fecha original)
                $updateStmt = $this->pdo->prepare("
                    UPDATE data_acv_app 
                    SET usage_count = usage_count + :usage_count,
                        clic_start = clic_start + :clic_start,
                        clic_retry = clic_retry + :clic_retry,
                        clic_download = clic_download + :clic_download,
                        clic_take_photo = clic_take_photo + :clic_take_photo
                    WHERE id = :id
                ");
                $updateStmt->execute([
                    ':usage_count' => $usage_count,
                    ':clic_start' => $clic_start,
                    ':clic_retry' => $clic_retry,
                    ':clic_download' => $clic_download,
                    ':clic_take_photo' => $clic_take_photo,
                    ':id' => $existing['id']
                ]);

                $this->pdo->commit();

                $this->sendToGoogleSheet([
                    'ip' => $ip,
                    'usage_count' => $usage_count,
                    'clic_start' => $clic_start,
                    'clic_retry' => $clic_retry,
                    'clic_download' => $clic_download,
                    'clic_take_photo' => $clic_take_photo,
                    'action' => 'update'
                ]);


                return ['status' => 'success', 'message' => 'Datos actualizados correctamente'];

            } else {
                if ($clic_start > 0 && $usage_count === 0) {
                    $usage_count = 1;
                }
                if ($clic_download > 0) {
                    $usage_count = 1;
                    $clic_start = 1;
                    $clic_take_photo = 1;
                }
                $insertStmt = $this->pdo->prepare("
                    INSERT INTO data_acv_app 
                        (ip, usage_count, clic_start, clic_retry, clic_download, clic_take_photo, created_ad)
                    VALUES 
                        (:ip, :usage_count, :clic_start, :clic_retry, :clic_download, :clic_take_photo, :fechaActual)
                ");
                $insertStmt->execute([
                    ':ip' => $ip,
                    ':usage_count' => $usage_count,
                    ':clic_start' => $clic_start,
                    ':clic_retry' => $clic_retry,
                    ':clic_download' => $clic_download,
                    ':clic_take_photo' => $clic_take_photo,
                    ':fechaActual' => $fechaActual
                ]);

                $this->pdo->commit();

               $this->sendToGoogleSheet([
                'ip' => $ip,
                'usage_count' => $usage_count,
                'clic_start' => $clic_start,
                'clic_retry' => $clic_retry,
                'clic_download' => $clic_download,
                'clic_take_photo' => $clic_take_photo,
                'fecha' => $fechaActual,  
                'action' => 'insert'
            ]);



                return ['status' => 'success', 'message' => 'Datos guardados correctamente'];
            }

        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            return ['status' => 'error', 'message' => 'Error al procesar: ' . $e->getMessage()];
        }
    }

    // 🔗 Envía los datos también al Google Sheets (vía tu script)
    private function sendToGoogleSheet($params) {
        $query = http_build_query($params);
        $url = $this->googleScriptUrl . '?' . $query;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 2);
        curl_exec($ch);
        curl_close($ch);
    }

    // 📄 Obtener todos los datos
    public function getData() {
        if ($this->pdo === null) {
            return ['status' => 'error', 'message' => 'No hay conexión a la base de datos'];
        }

        try {
            $stmt = $this->pdo->prepare("SELECT * FROM data_acv_app ORDER BY created_ad DESC");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return ['status' => 'success', 'data' => $data];
        } catch (PDOException $e) {
            return ['status' => 'error', 'message' => 'Error al obtener datos: ' . $e->getMessage()];
        }
    }
}

// 📩 Peticiones entrantes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawData = file_get_contents("php://input");
    $decoded = json_decode($rawData, true);

    if ($decoded) {
        $handler = new DataHandler();
        $response = $handler->insertData($decoded);
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(["status" => "error", "message" => "JSON inválido"], JSON_UNESCAPED_UNICODE);
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $handler = new DataHandler();
    $response = $handler->getData();
    echo json_encode($response, JSON_UNESCAPED_UNICODE);

} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
}
?>

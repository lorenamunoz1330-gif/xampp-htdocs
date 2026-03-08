<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept");
header('Content-Type: application/json; charset=utf-8');

require_once 'Database.php';

class DataHandler {
    private $pdo;
    private $logFile = __DIR__ . '/debug_sql.txt';

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getPDO();
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    }

    private function log($msg) {
        file_put_contents($this->logFile, date("Y-m-d H:i:s") . " => " . $msg . PHP_EOL, FILE_APPEND);
    }

    public function upsertJsonData(string $applicationNumber, array $fields) {
        try {
            date_default_timezone_set('America/Bogota');
            $fecha = date('Y-m-d H:i:s');

            $stmt = $this->pdo->prepare("SELECT id, json_data FROM avatarconvai_logs WHERE application_number = :num LIMIT 1");
            $stmt->execute([':num' => $applicationNumber]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            $clean = [];
            foreach ($fields as $k => $v) {
                if ($v === null) continue;
                $clean[$k] = is_string($v) ? trim($v) : $v;
            }

            if ($existing) {
                $jsonData = json_decode($existing['json_data'], true) ?? [];
                $added = [];
                $ignored = [];

                foreach ($clean as $key => $value) {
                    if (!isset($jsonData[$key]) || empty($jsonData[$key])) {
                        $jsonData[$key] = $value;
                        $added[] = $key;
                    } else {
                        $ignored[] = $key;
                    }
                }

                $jsonData['updated_at'] = $fecha;

                $upd = $this->pdo->prepare("UPDATE avatarconvai_logs SET json_data = :json_data WHERE application_number = :num");
                $upd->execute([
                    ':json_data' => json_encode($jsonData, JSON_UNESCAPED_UNICODE),
                    ':num' => $applicationNumber
                ]);

                $this->log("UPDATE {$applicationNumber} - Added: " . implode(',', $added) . " | Ignored: " . implode(',', $ignored));

                return [
                    "status" => "updated",
                    "added_fields" => $added,
                    "ignored_fields" => $ignored,
                    "application_number" => $applicationNumber
                ];
            } else {
                $jsonData = array_merge(['created_at' => $fecha], $clean);

                $ins = $this->pdo->prepare("INSERT INTO avatarconvai_logs (application_number, json_data, created_at) VALUES (:num, :json_data, :created_at)");
                $ins->execute([
                    ':num' => $applicationNumber,
                    ':json_data' => json_encode($jsonData, JSON_UNESCAPED_UNICODE),
                    ':created_at' => $fecha
                ]);

                $this->log("INSERT {$applicationNumber} - Created fields: " . implode(',', array_keys($clean)));

                return [
                    "status" => "created",
                    "fields" => array_keys($clean),
                    "application_number" => $applicationNumber
                ];
            }
        } catch (PDOException $e) {
            $this->log("ERROR upsertJsonData: " . $e->getMessage());
            return ["status" => "error", "message" => $e->getMessage()];
        }
    }

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawInput = file_get_contents("php://input");
    if ($rawInput) {
        $json = json_decode($rawInput, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $_POST = array_merge($_POST, $json);
        }
    }

    file_put_contents(__DIR__ . "/debug_post.txt", date("Y-m-d H:i:s") . " => " . print_r($_POST, true) . PHP_EOL, FILE_APPEND);

    $applicationNumber = $_POST['application_number'] ?? null;

    if (!$applicationNumber) {
        echo json_encode(["status" => "error", "message" => "Falta application_number"]);
        exit;
    }

    $payload = $_POST;
    unset($payload['application_number']);

    $handler = new DataHandler();
    $result = $handler->upsertJsonData($applicationNumber, $payload);

    echo json_encode($result, JSON_UNESCAPED_UNICODE);
}
?>

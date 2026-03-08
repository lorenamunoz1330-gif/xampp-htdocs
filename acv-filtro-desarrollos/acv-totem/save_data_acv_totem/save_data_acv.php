<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

class DataHandler {
    private $googleScriptUrl = "https://script.google.com/macros/s/AKfycbzB9IzRYH3HW4EmLccGJyKx1k4ujaHJxptywLvG3Ua-_epLKIdBgqm37qkiq4TlsihqvQ/exec";

    public function insertData($data) {
        try {
            date_default_timezone_set('America/Bogota');
            $fechaActual = date('Y-m-d H:i:s');

            $session_id = $data['session_id'] ?? uniqid('sess_');
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'Sin IP';

            $data['session_id'] = $session_id;
            $data['ip'] = $ip;
            $data['fecha'] = $fechaActual;

            $response = $this->sendToGoogleSheet($data);

            return [
                'status' => 'success',
                'message' => 'Datos enviados a Google Sheets correctamente',
                'session_id' => $session_id,
                'google_response' => $response
            ];

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al enviar: ' . $e->getMessage()];
        }
    }

    private function sendToGoogleSheet($params) {
        $ch = curl_init($this->googleScriptUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
    }
}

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

} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido"], JSON_UNESCAPED_UNICODE);
}
?>

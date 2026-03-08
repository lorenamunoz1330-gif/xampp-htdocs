<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'Database.php';

try {
    $db = new Database();
    $pdo = $db->getPDO();

    $stmt = $pdo->query("SELECT id, json_data, created_at FROM avatarconvai_logs ORDER BY id DESC LIMIT 10");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Decodificar json_data
    $result = [];
    foreach ($rows as $row) {
        $decoded = json_decode($row['json_data'], true);
        $result[] = [
            "id" => $row["id"],
            "created_at" => $row["created_at"],
            "data" => $decoded
        ];
    }

    echo json_encode(["status" => "success", "logs" => $result], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}

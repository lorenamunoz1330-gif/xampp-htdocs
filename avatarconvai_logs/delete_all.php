<?php
require_once 'Database.php';
header("Content-Type: application/json; charset=UTF-8");

$db = new Database();
$pdo = $db->getPDO();

if (!$pdo) {
    echo json_encode(["status" => "error", "message" => "❌ No se pudo conectar a la BD"]);
    exit;
}

if (isset($_POST['password'])) {
    $password = $_POST['password'];

    if ($password !== "1234") {
        echo json_encode(["status" => "error", "message" => "❌ Contraseña incorrecta"]);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM avatarconvai_logs");
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "✅ Todos los registros fueron eliminados"]);
    } else {
        echo json_encode(["status" => "error", "message" => "❌ Error al eliminar los registros"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "❌ No se recibió contraseña"]);
}

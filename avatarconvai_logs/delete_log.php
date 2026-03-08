<?php
require_once 'Database.php';

$db = new Database();
$pdo = $db->getPDO();

if (!$pdo) {
    echo json_encode(["status" => "error", "message" => "❌ No hay conexión con la BD"]);
    exit;
}

if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    $stmt = $pdo->prepare("DELETE FROM avatarconvai_logs WHERE id = ?");
    if ($stmt->execute([$id])) {
        echo json_encode(["status" => "success", "message" => "✅ Registro eliminado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "❌ Error al eliminar"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "❌ No se recibió ID"]);
}

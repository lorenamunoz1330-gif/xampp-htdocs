<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require 'db.php';

$dataRaw = file_get_contents("php://input");
$data = json_decode($dataRaw, true);

if ($data === null || empty($data['mail'])) {
    echo json_encode([
        'error' => 'Correo requerido'
    ]);
    exit;
}

$mail = strtolower(trim($data['mail']));

try {
    $stmt = $pdo->prepare("
        SELECT user_name
        FROM juegos_scoresV3
        WHERE user_mail = :mail
        LIMIT 1
    ");
    $stmt->execute(['mail' => $mail]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'exists' => $user ? true : false,
        'user_name'   => $user ? $user['user_name'] : null
    ]);

} catch (Exception $e) {
    echo json_encode([
        'error' => 'Error de base de datos'
    ]);
}
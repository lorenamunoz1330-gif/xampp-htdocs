<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require 'db.php';

$dataRaw = file_get_contents("php://input");
$data = json_decode($dataRaw, true);

if ($data === null || empty($data['mail'])) {
    echo json_encode(['error' => 'Correo requerido']);
    exit;
}

$mail = strtolower(trim($data['mail']));
$user_name = trim($data['user_name'] ?? '');

try {
    $stmt = $pdo->prepare("
        SELECT user_name
        FROM juegos_scoresV3
        WHERE user_mail = :mail
        LIMIT 1
    ");
    $stmt->execute(['mail' => $mail]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo json_encode([
            'success' => true,
            'user_name' => $user['user_name'],
            'is_new' => false
        ]);
        exit;
    }

    if ($user_name === '') {
        echo json_encode([
            'error' => 'Nombre requerido para nuevo usuario'
        ]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'user_name' => $user_name,
        'is_new' => true
    ]);

} catch (Exception $e) {
    echo json_encode([
        'error' => 'Error de base de datos'
    ]);
}
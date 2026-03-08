<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require 'db.php'; 

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$data_raw = file_get_contents("php://input");
$data = json_decode($data_raw, true);

if ($data === null) {
    echo json_encode(['error' => 'JSON inválido o vacío', 'raw' => $data_raw]);
    exit;
}

if (empty($data['mail']) || empty($data['game_name']) || !isset($data['score'])) {
    echo json_encode(['error' => 'Datos incompletos', 'data' => $data]);
    exit;
}

$user_id = isset($data['user_id']) ? $data['user_id'] : 0;
$user_name = isset($data['user_name']) ? $data['user_name'] : '';
$pais = isset($data['pais']) ? $data['pais'] : 'N';

$serie = $data['game_name'];
$game_name = $data['game_name'];
$mail = $data['mail'];
$score = $data['score'];
$tiempo = date('Y-m-d H:i:s');

try {
    $stmtCheck = $pdo->prepare("SELECT * FROM juegos_scoresV3 WHERE user_mail = ? AND serie = ? LIMIT 1");
    $stmtCheck->execute([$mail, $serie]);
    $alreadyPlayed = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if ($alreadyPlayed) {
        echo json_encode(['error' => 'You already played this riddle, we invite you to participate in the other games']);
        exit;
    }
    $stmtCheckMail = $pdo->prepare("
        SELECT user_name 
        FROM juegos_scoresV3 
        WHERE user_mail = ?
        LIMIT 1
    ");
    $stmtCheckMail->execute([$mail]);
    $existingUser = $stmtCheckMail->fetch(PDO::FETCH_ASSOC);

    if ($existingUser) {
        $user_name = $existingUser['user_name'];
    }
    $stmt = $pdo->prepare("
        INSERT INTO juegos_scoresV3 
        (user_id, played_day, serie, game_name, user_name, user_score, user_mail, pais)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $user_id,
        $tiempo,
        $serie,
        $game_name,
        $user_name,
        $score,
        $mail,
        $pais
    ]);

    echo json_encode(['message' => '¡Puntaje guardado correctamente!']);

} catch (Exception $e) {
    echo json_encode(['error' => 'Error de base de datos: ' . $e->getMessage()]);
}

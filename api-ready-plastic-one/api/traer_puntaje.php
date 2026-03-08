<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['mail'])) {
    echo json_encode(['error' => 'Mail requerido']);
    exit;
}

$mail = $data['mail'];

try {

    $stmt = $pdo->query("SELECT active_day FROM game_settings LIMIT 1");
    $dayRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $activeDay = (int)$dayRow['active_day'];

    $stmt = $pdo->prepare("
        SELECT game_name, MAX(user_score) as score
        FROM juegos_scoresV3
        WHERE user_mail = ?
        GROUP BY game_name
    ");
    $stmt->execute([$mail]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response = [
        'puntaje1' => -1, 'puntaje2' => -1, 'puntaje3' => -1, 'puntaje4' => -1,
        'puntaje5' => -1, 'puntaje6' => -1, 'puntaje7' => -1, 'puntaje8' => -1,
        'puntaje9' => -1, 'puntaje10' => -1,
        'day' => $activeDay   
    ];

    $map = [
        'utopia1' => 'puntaje1',
        'utopia2' => 'puntaje2',
        'moneyHeist1' => 'puntaje3',
        'moneyHeist2' => 'puntaje4',
        'squidGame1' => 'puntaje5',
        'squidGame2' => 'puntaje6',
        'suits1' => 'puntaje7',
        'suits2' => 'puntaje8',
        'gameThrones1' => 'puntaje9',
        'gameThrones2' => 'puntaje10'
    ];

    foreach ($rows as $row) {
        if (isset($map[$row['game_name']])) {
            $response[$map[$row['game_name']]] = (float)$row['score'];
        }
    }

    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode(['error' => 'Error en DB: ' . $e->getMessage()]);
}

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require 'db.php';

$isAdmin = !empty($_SESSION['admin']);

$series = [
    'utopia1','utopia2',
    'moneyHeist1','moneyHeist2',
    'squidGame1','squidGame2',
    'suits1','suits2'
];

try {

    // 🔹 Top 10 reales (ya excluyendo ocultos)
    $stmt = $pdo->prepare("
        SELECT 
            LOWER(user_mail) AS user_mail,
            MAX(user_name) AS user_name,
            SUM(user_score) AS total
        FROM juegos_scoresV3
        WHERE LOWER(user_name) NOT IN ('jhonny test','lorena test','diana test')
        GROUP BY LOWER(user_mail)
        ORDER BY total DESC
        LIMIT 10
    ");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 🔹 Traer todos los scores normalizados
    $stmt2 = $pdo->prepare("
        SELECT 
            LOWER(user_mail) AS user_mail, 
            serie, 
            user_score
        FROM juegos_scoresV3
    ");
    $stmt2->execute();
    $scoresRaw = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $scoresMap = [];

    foreach ($scoresRaw as $row) {
        $mail = trim($row['user_mail']);
        $serie = trim($row['serie']);
        $scoresMap[$mail . $serie] = (int)$row['user_score'];
    }

    $result = [];

    foreach ($users as $u) {

        $mail = trim($u['user_mail']);

        $row = [
            'user_name' => $u['user_name'],
            'user_mail' => $mail,
            'total'     => (int)$u['total'],
            'series'    => []
        ];

        foreach ($series as $s) {
            $key = $mail . $s;
            $row['series'][] = $scoresMap[$key] ?? null;
        }

        $result[] = $row;
    }

    echo json_encode([
        'success' => true,
        'admin'   => $isAdmin,
        'data'    => $result
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
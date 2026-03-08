<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
header('Content-Type: application/json');

if (empty($_SESSION['admin'])) {
    echo json_encode([
        'success' => false,
        'message' => 'No autorizado'
    ]);
    exit;
}

require 'db.php';

$series = [
    'utopia1','utopia2',
    'moneyHeist1','moneyHeist2',
    'squidGame1','squidGame2',
    'suits1','suits2'
];

$ocultos = ['jhonny test', 'lorena test', 'diana test'];

try {

    // 🔹 Normalizamos correo en el GROUP BY
    $stmt = $pdo->prepare("
        SELECT LOWER(user_mail) AS user_mail, 
               MAX(user_name) AS user_name,
               SUM(user_score) AS total
        FROM juegos_scoresV3
        GROUP BY LOWER(user_mail)
        ORDER BY total DESC
    ");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt2 = $pdo->prepare("
        SELECT LOWER(user_mail) AS user_mail, serie, user_score
        FROM juegos_scoresV3
    ");
    $stmt2->execute();
    $scoresRaw = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $scoresMap = [];
    foreach ($scoresRaw as $row) {
        $key = $row['user_mail'] . $row['serie'];
        $scoresMap[$key] = (int)$row['user_score'];
    }

    $result = [];

    foreach ($users as $u) {

        if (in_array(strtolower($u['user_name']), $ocultos)) {
            continue;
        }

        $row = [
            'user_name' => $u['user_name'],
            'user_mail' => $u['user_mail'],
            'total' => (int)$u['total'],
            'series' => []
        ];

        foreach ($series as $s) {
            $key = $u['user_mail'] . $s;
            $row['series'][] = $scoresMap[$key] ?? null;
        }

        $result[] = $row;
    }

    echo json_encode([
        'success' => true,
        'data' => $result
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
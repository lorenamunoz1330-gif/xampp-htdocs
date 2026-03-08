<?php
session_set_cookie_params([
    'httponly' => true,
    'secure'   => false,    
    'samesite' => 'Strict'
]);

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['tries'])) {
    $_SESSION['tries'] = 0;
}

if ($_SESSION['tries'] >= 5) {
    echo json_encode([
        'success' => false,
        'message' => 'Demasiados intentos'
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$ADMIN_USER = "admin";

$ADMIN_PASS_HASH = '$2y$10$mrZlq0obZmrBUdj/Cw4jguMQcg.xtjr2gGt0/7qy.yD9emXXsAhYi';

if (
    isset($data['user'], $data['pass']) &&
    $data['user'] === $ADMIN_USER &&
    password_verify($data['pass'], $ADMIN_PASS_HASH)
) {
    session_regenerate_id(true); 
    $_SESSION['admin'] = true;
    $_SESSION['tries'] = 0;

    echo json_encode(['success' => true]);
    exit;
}

$_SESSION['tries']++;
echo json_encode(['success' => false]);

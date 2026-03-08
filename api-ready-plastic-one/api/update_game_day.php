<?php
header('Content-Type: application/json');
require 'db.php';

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!isset($data['day'])) {
  echo json_encode(['error' => 'Día requerido']);
  exit;
}

$day = (int)$data['day'];

if ($day < 1 || $day > 3) {
  echo json_encode(['error' => 'Día inválido']);
  exit;
}

$stmt = $pdo->prepare("UPDATE game_settings SET active_day = ?");
$stmt->execute([$day]);

echo json_encode([
  'message' => 'Día actualizado correctamente',
  'day' => $day
]);

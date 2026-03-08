<?php
header('Content-Type: application/json');
require 'db.php';

$stmt = $pdo->query("SELECT active_day FROM game_settings LIMIT 1");
$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
  'day' => (int)$row['active_day']
]);

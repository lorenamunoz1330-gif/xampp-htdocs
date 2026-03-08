<?php
session_start();
header('Content-Type: application/json');

echo json_encode([
  'auth' => isset($_SESSION['admin']) && $_SESSION['admin'] === true
]);

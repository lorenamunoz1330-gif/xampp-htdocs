<?php
$targetDir = __DIR__ . "/../uploads/";
$publicBaseUrl = "https://rebrandgame.com/collagefsf/uploads/";

$files = glob($targetDir . "*.png");
$result = [];

foreach ($files as $f) {
    $base = basename($f);
    $result[] = $publicBaseUrl . $base;
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode($result);
?>

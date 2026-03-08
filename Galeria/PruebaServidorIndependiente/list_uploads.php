<?php
$targetDir = __DIR__ . "/uploads/";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=utf-8");

// Verificar que la carpeta existe
if (!is_dir($targetDir)) {
    http_response_code(404);
    echo json_encode(["error" => "Directorio no encontrado"]);
    exit;
}

// Obtener todos los .png
$files = glob($targetDir . "*.png");

// Ordenar alfabéticamente (0001.png, 0002.png, etc.)
sort($files);

// Extraer solo los nombres
$fileNames = array_map("basename", $files);

// Devolver en JSON
echo json_encode($fileNames);

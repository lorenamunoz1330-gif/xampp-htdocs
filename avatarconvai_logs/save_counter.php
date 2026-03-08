<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept");
header("Content-Type: application/json");

// Si es preflight (OPTIONS), termina aquí
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data["interactionCounter"])) {
    $counter = intval($data["interactionCounter"]);
    $file = __DIR__ . "/contador.txt";

    if (file_put_contents($file, $counter) !== false) {
        echo json_encode([
            "status" => "success",
            "message" => "Contador guardado correctamente",
            "interactionCounter" => $counter,
            "saved_path" => $file
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "No se pudo guardar el contador"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Falta el valor 'interactionCounter'"
    ]);
}
?>

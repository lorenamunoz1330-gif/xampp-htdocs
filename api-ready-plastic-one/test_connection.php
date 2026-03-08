<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include 'api/db.php'; 

try {
    $stmt = $pdo->query("SELECT NOW() as fecha_actual");
    $result = $stmt->fetch();

    echo json_encode([
        'status' => 'ok',
        'mensaje' => 'Conexión exitosa a la base de datos',
        'fecha_servidor' => $result['fecha_actual']
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'mensaje' => 'Error al conectar a la base de datos',
        'detalle' => $e->getMessage()
    ]);
}
?>

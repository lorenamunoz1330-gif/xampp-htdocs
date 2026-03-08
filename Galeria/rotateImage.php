<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (empty($_POST['image'])) {
    echo json_encode(["error" => "Ruta no enviada"]);
    exit;
}

$imagePath = basename($_POST['image']);
$imagePath = 'uploads/' . $imagePath;

$rotation = intval($_POST['rotation'] ?? 0);

$imagePath = str_replace(
    ['https://rebrandgame.com/collagefsf', 'https://rebrandgame.com/collagefsf'],
    '',
    $imagePath
);
$imagePath = strtok($imagePath, '?');

$realPath = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($imagePath, '/');

if (!file_exists($realPath)) {
    echo json_encode(["error" => "Archivo no encontrado", "path" => $realPath]);
    exit;
}

// Detectar tipo
$ext = strtolower(pathinfo($realPath, PATHINFO_EXTENSION));
switch ($ext) {
    case 'jpg':
    case 'jpeg':
        $img = imagecreatefromjpeg($realPath);
        break;
    case 'png':
        $img = imagecreatefrompng($realPath);
        imagealphablending($img, false);
        imagesavealpha($img, true);
        break;
    default:
        echo json_encode(["error" => "Formato no soportado"]);
        exit;
}

$angle = -$rotation; // Corrige el sentido de rotación

$rotated = imagerotate($img, $angle, imageColorAllocateAlpha($img, 0, 0, 0, 127));

if ($ext === 'png') {
    imagesavealpha($rotated, true);
    imagepng($rotated, $realPath, 9);
} else {
    imagejpeg($rotated, $realPath, 90);
}

imagedestroy($img);
imagedestroy($rotated);

echo json_encode([
    "ok" => true,
    "path" => "https://rebrandgame.com/collagefsf/" . ltrim($imagePath, '/')
]);
?>

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);



// Directorio físico donde se guardan los archivos
$targetDir = __DIR__ . "/uploads/";

// Detectar URL base del servidor automáticamente
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host     = $_SERVER['HTTP_HOST'];

// Detectar carpeta donde está el archivo PHP
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';

// URL pública final a uploads/
$publicBaseUrl = $protocol . $host . $scriptDir . "uploads/";


header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=utf-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(204);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(["error" => "Método no permitido"]);
  exit;
}


if (!is_dir($targetDir)) {
  mkdir($targetDir, 0755, true);
}


if (!isset($_FILES['file'])) {
  http_response_code(400);
  echo json_encode(["error" => "No se recibió ningún archivo"]);
  exit;
}

$tmp  = $_FILES['file']['tmp_name'];
$size = $_FILES['file']['size'];

if ($size <= 0) {
  http_response_code(400);
  echo json_encode(["error" => "Archivo vacío"]);
  exit;
}

$mime = mime_content_type($tmp);
if ($mime !== 'image/png') {
  http_response_code(400);
  echo json_encode(["error" => "Solo se permiten archivos PNG"]);
  exit;
}


$clientName = null;

// Nombre que envía Unity
if (!empty($_FILES['file']['name'])) {
  $clientName = basename($_FILES['file']['name']);
}

if ($clientName !== null) {
  if (!str_ends_with(strtolower($clientName), '.png')) {
    $clientName .= '.png';
  }
  if (!preg_match('/^[A-Za-z0-9_\-]+\.png$/', $clientName)) {
    $clientName = null;
  }
}

// Nombre forzado por Unity (identified photo)
if (!empty($_POST['filename'])) {
  $postedName = basename($_POST['filename']);
  if (!str_ends_with(strtolower($postedName), '.png')) {
    $postedName .= '.png';
  }
  if (preg_match('/^[A-Za-z0-9_\-]+\.png$/', $postedName)) {
    $clientName = $postedName;
  }
}

// Nombres que NO se deben aceptar directo
$invalidGenerics = [
  'temp.png','unnamed.png','auto.png','temp_upload.png',
  'auto.upload.png','invalid name','temp.upload','file.png'
];
if ($clientName !== null && in_array(strtolower($clientName), $invalidGenerics)) {
  $clientName = null;
}


if ($clientName === null) {
  $files = glob($targetDir . "*.png");
  $maxNum = 0;
  foreach ($files as $f) {
    $base = basename($f, ".png");
    if (ctype_digit($base)) {
      $n = intval($base);
      if ($n > $maxNum) $maxNum = $n;
    }
  }
  $next = $maxNum + 1;
  $clientName = str_pad((string)$next, 4, "0", STR_PAD_LEFT) . ".png";
}

$dest = $targetDir . $clientName;

if (file_exists($dest)) {
  @unlink($dest);
}


if (!move_uploaded_file($tmp, $dest)) {
  http_response_code(500);
  echo json_encode(["error" => "Error al guardar el archivo"]);
  exit;
}

@chmod($dest, 0644);


echo json_encode([
  "name"   => $clientName,
  "url"    => $publicBaseUrl . $clientName,
  "status" => "ok"
]);

?>

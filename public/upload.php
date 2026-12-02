<?php
// Permite peticiones desde la aplicación React del Panel Admin (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Manejo de petición pre-flight OPTIONS de CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Validar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "error" => "Método no permitido. Debe ser POST."]);
    exit();
}

// Validar que se haya enviado una imagen
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(["success" => false, "error" => "No se recibió ninguna imagen o ocurrió un error al transferir."]);
    exit();
}

$file = $_FILES['image'];

// Carpeta de destino (se guardará dentro de public_html/1A_assets/Carta.Digital/)
$targetDir = __DIR__ . '/Carta.Digital/';

// Crear la carpeta automáticamente si no existe
if (!file_exists($targetDir)) {
    if (!mkdir($targetDir, 0755, true)) {
        echo json_encode(["success" => false, "error" => "No se pudo crear la carpeta de destino en el servidor."]);
        exit();
    }
}

// Validar extensión
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

if (!in_array($ext, $allowedExts)) {
    echo json_encode(["success" => false, "error" => "Formato de archivo no permitido. Solo se permiten imágenes."]);
    exit();
}

// Función helper para limpiar el título y convertirlo en slug 
function slugify($text) {
    if (empty($text)) return 'promo';
    $unwanted = array('Š'=>'S', 'š'=>'s', 'Ž'=>'Z', 'ž'=>'z', 'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A', 'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E',
                      'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O', 'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U',
                      'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 'Þ'=>'B', 'ß'=>'Ss', 'à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a', 'æ'=>'a', 'ç'=>'c',
                      'è'=>'e', 'é'=>'e', 'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 'î'=>'i', 'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o', 'ô'=>'o', 'õ'=>'o',
                      'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ü'=>'u', 'ý'=>'y', 'þ'=>'b', 'ÿ'=>'y');
    $text = strtr($text, $unwanted);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
    $text = trim($text, '-');
    return empty($text) ? 'promo' : $text;
}

// Obtener título o usar 'promo' si no se envió
$titleInput = isset($_POST['title']) ? $_POST['title'] : '';
$slug = slugify($titleInput);

// Generar nombre de archivo amigable usando el título + timestamp para evitar colisiones
$filename = $slug . '_' . time() . '.' . $ext;
$targetFile = $targetDir . $filename;

// Mover el archivo a la carpeta final
if (move_uploaded_file($file['tmp_name'], $targetFile)) {
    $publicUrl = "https://migusto.com.ar/1A_assets/Carta.Digital/" . $filename;
    echo json_encode([
        "success" => true,
        "url" => $publicUrl,
        "filename" => $filename
    ]);
} else {
    echo json_encode(["success" => false, "error" => "Error al guardar el archivo en el servidor Ferozo."]);
}
?>

<?php
// receptor.php
require_once __DIR__ . '/database.php';

// Helper: sanitizar texto simple
function clean(string $s): string {
    return trim(htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
}

// Validar método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Método no permitido";
    exit;
}

// Recoger campos
$razon = clean($_POST['razon'] ?? '');
$descripcion = clean($_POST['descripcion'] ?? '');
$ubicacion = clean($_POST['ubicacion'] ?? '');
$lat = isset($_POST['lat']) && is_numeric($_POST['lat']) ? (float)$_POST['lat'] : null;
$lng = isset($_POST['lng']) && is_numeric($_POST['lng']) ? (float)$_POST['lng'] : null;

// Validaciones básicas
$errors = [];
if ($razon === '') $errors[] = "La razón es obligatoria.";
if ($descripcion === '') $errors[] = "La descripción es obligatoria.";

$uploadedFiles = [];

// Manejo de archivos (fotos) si existen
if (!empty($_FILES['fotos']) && is_array($_FILES['fotos']['tmp_name'])) {
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $allowed = ['image/jpeg','image/png','image/jpg','image/webp'];
    for ($i=0; $i < count($_FILES['fotos']['tmp_name']); $i++) {
        $tmp = $_FILES['fotos']['tmp_name'][$i];
        $name = basename($_FILES['fotos']['name'][$i]);
        $type = $_FILES['fotos']['type'][$i];
        $err = $_FILES['fotos']['error'][$i];
        if ($err !== UPLOAD_ERR_OK) continue;
        // verificar tipo
        if (!in_array($type, $allowed)) continue;
        // generar nombre único
        $ext = pathinfo($name, PATHINFO_EXTENSION);
        $safeName = uniqid('f_') . '.' . $ext;
        $dest = $uploadDir . '/' . $safeName;
        if (move_uploaded_file($tmp, $dest)) {
            // almacenar ruta relativa para la DB
            $uploadedFiles[] = 'uploads/' . $safeName;
        }
    }
}

// Si hay errores, regresar con mensaje (podrías redirigir a una página de error)
if (!empty($errors)) {
    foreach ($errors as $e) echo "<p>" . htmlspecialchars($e) . "</p>";
    echo '<p><a href="/ecosm/reporte.php">Volver</a></p>';
    exit;
}

// Preparar datos para guardar
$data = [
    'razon' => $razon,
    'descripcion' => $descripcion,
    'ubicacion' => $ubicacion,
    'lat' => $lat,
    'lng' => $lng,
    'fotos' => !empty($uploadedFiles) ? json_encode($uploadedFiles) : null
];

$ok = Database::guardarReporte($data);
if ($ok) {
    echo "<p>Reporte enviado correctamente. Gracias por colaborar.</p>";
    echo '<p><a href="/ecosm/home.php">Volver al inicio</a></p>';
} else {
    echo "<p>Error al guardar el reporte. Intente de nuevo.</p>";
    echo '<p><a href="/ecosm/reporte.php">Volver</a></p>';
}

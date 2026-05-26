<?php
// api/conexion.php
// Conexión principal a la base de datos "mundo letras".

header('Content-Type: application/json; charset=utf-8');

$host = 'localhost';
$usuario = 'root';
$password = '';
$basedatos = 'mundo letras';

$conn = new mysqli($host, $usuario, $password, $basedatos);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Error de conexión a MySQL: ' . $conn->connect_error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$conn->set_charset('utf8mb4');

function responder($datos, $codigo = 200) {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function leer_json() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        $data = $_POST;
    }
    return $data;
}

function requerido($data, $campo) {
    if (!isset($data[$campo]) || trim((string)$data[$campo]) === '') {
        responder(['ok' => false, 'mensaje' => "Falta el campo: $campo"], 400);
    }
    return trim((string)$data[$campo]);
}

function crear_id($prefijo = '') {
    return $prefijo . date('YmdHis') . '_' . bin2hex(random_bytes(4));
}
?>

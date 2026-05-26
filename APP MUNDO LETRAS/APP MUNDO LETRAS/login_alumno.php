<?php
require_once 'conexion.php';
$data = leer_json();
$nombre = requerido($data, 'nombre');
$pin = requerido($data, 'pin');

$stmt = $conn->prepare('SELECT id, nombre, pin, grado, activo FROM cuentas_alumno WHERE nombre = ? AND pin = ? LIMIT 1');
$stmt->bind_param('ss', $nombre, $pin);
$stmt->execute();
$acc = $stmt->get_result()->fetch_assoc();

if (!$acc || (int)$acc['activo'] !== 1) {
    responder(['ok' => false, 'mensaje' => 'Nombre o PIN incorrecto'], 401);
}

$stmt2 = $conn->prepare('SELECT * FROM alumnos WHERE cuenta_id = ? LIMIT 1');
$stmt2->bind_param('s', $acc['id']);
$stmt2->execute();
$alumno = $stmt2->get_result()->fetch_assoc();

responder(['ok' => true, 'cuenta' => $acc, 'alumno' => $alumno]);
?>

<?php
require_once 'conexion.php';
$data = leer_json();
$nombre = requerido($data, 'nombre');
$profesor_id = requerido($data, 'profesor_id');
$descripcion = $data['descripcion'] ?? null;
$grado = isset($data['grado']) ? (int)$data['grado'] : 1;
$emoji = $data['emoji'] ?? '⭐';
$color = $data['color'] ?? '#A78BFA';
$id = $data['id'] ?? crear_id('grupo_');

$stmt = $conn->prepare('INSERT INTO grupos (id, nombre, descripcion, grado, emoji, color, profesor_id) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->bind_param('sssisss', $id, $nombre, $descripcion, $grado, $emoji, $color, $profesor_id);

if (!$stmt->execute()) {
    responder(['ok' => false, 'mensaje' => 'No se pudo crear grupo: ' . $stmt->error], 400);
}

responder(['ok' => true, 'mensaje' => 'Grupo creado', 'id' => $id]);
?>

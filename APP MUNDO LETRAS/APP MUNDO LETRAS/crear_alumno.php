<?php
require_once 'conexion.php';
$data = leer_json();
$nombre = requerido($data, 'nombre');
$pin = requerido($data, 'pin');
$grado = isset($data['grado']) ? (int)$data['grado'] : 1;
$emoji = $data['emoji'] ?? '👦';
$grupo_id = !empty($data['grupo_id']) ? $data['grupo_id'] : null;
$cuenta_id = $data['cuenta_id'] ?? crear_id('cta_');
$alumno_id = $data['alumno_id'] ?? crear_id('alu_');
$conn->begin_transaction();
try {
    $stmt1 = $conn->prepare('INSERT INTO cuentas_alumno (id, nombre, pin, grado, activo) VALUES (?, ?, ?, ?, 1)');
    $stmt1->bind_param('sssi', $cuenta_id, $nombre, $pin, $grado); $stmt1->execute();
    $stmt2 = $conn->prepare('INSERT INTO alumnos (id, nombre, emoji, grado, grupo_id, cuenta_id, pin) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt2->bind_param('sssisss', $alumno_id, $nombre, $emoji, $grado, $grupo_id, $cuenta_id, $pin); $stmt2->execute();
    $conn->commit(); responder(['ok'=>true,'mensaje'=>'Alumno creado','cuenta_id'=>$cuenta_id,'alumno_id'=>$alumno_id,'pin'=>$pin]);
} catch (Throwable $e) { $conn->rollback(); responder(['ok'=>false,'mensaje'=>'No se pudo crear alumno: '.$e->getMessage()],400); }
?>

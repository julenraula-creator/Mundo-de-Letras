<?php
/**
 * guardar_mision.php
 *
 * Inserta o actualiza el progreso de una misión diaria en misiones_alumno.
 * Recibe:
 *   alumno_id, fecha (YYYY-MM-DD), mision_key, titulo, descripcion,
 *   progreso, meta, recompensa, completada (0/1), reclamada (0/1)
 *
 * Usa INSERT … ON DUPLICATE KEY UPDATE para hacer upsert.
 * La clave única es (alumno_id, fecha, mision_key).
 */
require_once 'conexion.php';

$data        = leer_json();
$alumno_id   = requerido($data, 'alumno_id');
$fecha       = requerido($data, 'fecha');          // 'YYYY-MM-DD'
$mision_key  = requerido($data, 'mision_key');
$titulo      = requerido($data, 'titulo');
$descripcion = $data['descripcion'] ?? '';
$progreso    = isset($data['progreso'])   ? (int)$data['progreso']   : 0;
$meta        = isset($data['meta'])       ? (int)$data['meta']       : 1;
$recompensa  = isset($data['recompensa']) ? (int)$data['recompensa'] : 0;
$completada  = isset($data['completada']) ? (int)(bool)$data['completada'] : 0;
$reclamada   = isset($data['reclamada'])  ? (int)(bool)$data['reclamada']  : 0;

try {
    $stmt = $conn->prepare(
        'INSERT INTO misiones_alumno
             (alumno_id, fecha, mision_key, titulo, descripcion, progreso, meta, recompensa, completada, reclamada)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
             progreso   = VALUES(progreso),
             completada = VALUES(completada),
             reclamada  = VALUES(reclamada)'
    );
    $stmt->bind_param(
        'sssssiiiii',
        $alumno_id, $fecha, $mision_key, $titulo, $descripcion,
        $progreso, $meta, $recompensa, $completada, $reclamada
    );
    $stmt->execute();
    responder(['ok' => true, 'mensaje' => 'Misión guardada']);

} catch (Throwable $e) {
    responder(['ok' => false, 'mensaje' => 'Error al guardar misión: ' . $e->getMessage()], 500);
}
?>

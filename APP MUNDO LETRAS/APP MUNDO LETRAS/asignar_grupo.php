<?php
/**
 * asignar_grupo.php
 * Guarda en MySQL la asignación de un alumno a un grupo.
 *
 * POST JSON:
 *   alumno_id  string  — id del alumno
 *   grupo_id   string|null — id del grupo, o null para quitar del grupo
 */
require_once 'conexion.php';

$data      = leer_json();
$alumno_id = requerido($data, 'alumno_id');
$grupo_id  = isset($data['grupo_id']) && $data['grupo_id'] !== '' ? trim($data['grupo_id']) : null;

// Verificar que el alumno existe
$chk = $conn->prepare('SELECT id FROM alumnos WHERE id = ? LIMIT 1');
$chk->bind_param('s', $alumno_id);
$chk->execute();
if (!$chk->get_result()->fetch_assoc()) {
    responder(['ok' => false, 'mensaje' => 'Alumno no encontrado'], 404);
}

// Si se envía grupo_id, verificar que el grupo existe
if ($grupo_id !== null) {
    $chk2 = $conn->prepare('SELECT id FROM grupos WHERE id = ? LIMIT 1');
    $chk2->bind_param('s', $grupo_id);
    $chk2->execute();
    if (!$chk2->get_result()->fetch_assoc()) {
        responder(['ok' => false, 'mensaje' => 'Grupo no encontrado'], 404);
    }
}

// Actualizar grupo_id (puede ser NULL para quitar del grupo)
$stmt = $conn->prepare('UPDATE alumnos SET grupo_id = ? WHERE id = ?');
$stmt->bind_param('ss', $grupo_id, $alumno_id);

if (!$stmt->execute()) {
    responder(['ok' => false, 'mensaje' => 'Error al asignar grupo: ' . $stmt->error], 500);
}

responder(['ok' => true, 'mensaje' => 'Grupo actualizado', 'alumno_id' => $alumno_id, 'grupo_id' => $grupo_id]);
?>

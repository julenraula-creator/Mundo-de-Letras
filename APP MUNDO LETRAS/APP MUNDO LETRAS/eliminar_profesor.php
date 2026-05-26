<?php
/**
 * eliminar_profesor.php
 * Recibe: { "profesor_id": "prof_xxx" }
 * Desasigna sus grupos (profesor_id = NULL) y borra el profesor.
 */
require_once 'conexion.php';

$data        = leer_json();
$profesor_id = requerido($data, 'profesor_id');

$conn->begin_transaction();
try {
    // 1. Desasignar grupos que tenían este profesor
    $stmt1 = $conn->prepare('UPDATE grupos SET profesor_id = NULL WHERE profesor_id = ?');
    $stmt1->bind_param('s', $profesor_id);
    $stmt1->execute();

    // 2. Borrar el profesor
    $stmt2 = $conn->prepare('DELETE FROM profesores WHERE id = ?');
    $stmt2->bind_param('s', $profesor_id);
    $stmt2->execute();

    if ($stmt2->affected_rows === 0) {
        $conn->rollback();
        responder(['ok' => false, 'mensaje' => 'Profesor no encontrado'], 404);
        exit;
    }

    $conn->commit();
    responder(['ok' => true, 'mensaje' => 'Profesor eliminado correctamente']);

} catch (Throwable $e) {
    $conn->rollback();
    responder(['ok' => false, 'mensaje' => 'Error al eliminar profesor: ' . $e->getMessage()], 500);
}
?>

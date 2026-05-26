<?php
/**
 * eliminar_grupo.php
 * Recibe: { "grupo_id": "grupo_xxx" }
 * Desasigna alumnos del grupo (grupo_id = NULL) y borra el grupo.
 */
require_once 'conexion.php';

$data     = leer_json();
$grupo_id = requerido($data, 'grupo_id');

$conn->begin_transaction();
try {
    // 1. Desasignar alumnos que pertenecían a este grupo
    $stmt1 = $conn->prepare('UPDATE alumnos SET grupo_id = NULL WHERE grupo_id = ?');
    $stmt1->bind_param('s', $grupo_id);
    $stmt1->execute();

    // 2. Borrar el grupo
    $stmt2 = $conn->prepare('DELETE FROM grupos WHERE id = ?');
    $stmt2->bind_param('s', $grupo_id);
    $stmt2->execute();

    if ($stmt2->affected_rows === 0) {
        $conn->rollback();
        responder(['ok' => false, 'mensaje' => 'Grupo no encontrado'], 404);
        exit;
    }

    $conn->commit();
    responder(['ok' => true, 'mensaje' => 'Grupo eliminado correctamente']);

} catch (Throwable $e) {
    $conn->rollback();
    responder(['ok' => false, 'mensaje' => 'Error al eliminar grupo: ' . $e->getMessage()], 500);
}
?>

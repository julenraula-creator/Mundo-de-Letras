<?php
/**
 * eliminar_padre.php
 * Recibe: { "padre_id": "pad_xxx" }
 * Los alumnos vinculados NO se eliminan, solo se borra el acceso del padre.
 */
require_once 'conexion.php';

$data     = leer_json();
$padre_id = requerido($data, 'padre_id');

$conn->begin_transaction();
try {
    $stmt = $conn->prepare('DELETE FROM padres WHERE id = ?');
    $stmt->bind_param('s', $padre_id);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        $conn->rollback();
        responder(['ok' => false, 'mensaje' => 'Padre no encontrado'], 404);
        exit;
    }

    $conn->commit();
    responder(['ok' => true, 'mensaje' => 'Cuenta del padre eliminada correctamente']);

} catch (Throwable $e) {
    $conn->rollback();
    responder(['ok' => false, 'mensaje' => 'Error al eliminar padre: ' . $e->getMessage()], 500);
}
?>

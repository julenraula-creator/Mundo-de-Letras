<?php
/**
 * eliminar_alumno.php
 *
 * Elimina un alumno y su cuenta de acceso de la base de datos.
 * Recibe: { "alumno_id": "alu_xxx", "cuenta_id": "cta_xxx" }
 *
 * Orden de borrado:
 *   1) Elimina el registro en `alumnos` (la FK fk_alumno_cuenta es SET NULL,
 *      así que no bloquea el paso 2).
 *   2) Elimina el registro en `cuentas_alumno` si se proporcionó cuenta_id.
 */

require_once 'conexion.php';

$data      = leer_json();
$alumno_id = requerido($data, 'alumno_id');
$cuenta_id = $data['cuenta_id'] ?? null;

$conn->begin_transaction();
try {
    // 1. Borrar el alumno
    $stmt = $conn->prepare('DELETE FROM alumnos WHERE id = ?');
    $stmt->bind_param('s', $alumno_id);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        $conn->rollback();
        responder(['ok' => false, 'mensaje' => 'Alumno no encontrado'], 404);
        exit;
    }

    // 2. Borrar la cuenta de acceso (PIN) si existe
    if ($cuenta_id) {
        $stmt2 = $conn->prepare('DELETE FROM cuentas_alumno WHERE id = ?');
        $stmt2->bind_param('s', $cuenta_id);
        $stmt2->execute();
    }

    $conn->commit();
    responder(['ok' => true, 'mensaje' => 'Alumno eliminado correctamente']);

} catch (Throwable $e) {
    $conn->rollback();
    responder(['ok' => false, 'mensaje' => 'Error al eliminar: ' . $e->getMessage()], 500);
}
?>

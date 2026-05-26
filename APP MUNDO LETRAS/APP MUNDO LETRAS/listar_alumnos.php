<?php
/**
 * listar_alumnos.php — CORREGIDO
 *
 * PROBLEMA ORIGINAL: hacía SELECT * FROM alumnos, pero la función
 * cuentaDbToMem() en la app necesita el campo 'pin' y 'cuenta_id'
 * para poblar MEM_STORE.studentAccounts (que es lo que usa el login
 * del alumno con PIN). Si esos campos no llegan, el alumno no puede entrar.
 *
 * SOLUCIÓN: JOIN explícito con cuentas_alumno para garantizar que
 * pin y cuenta_id siempre se devuelvan aunque el campo sea NULL en alumnos.
 */

require_once 'conexion.php';

$sql = "
    SELECT
        a.id,
        a.nombre,
        a.emoji,
        a.grado,
        a.grupo_id,
        a.cuenta_id,
        COALESCE(a.pin, ca.pin, '')   AS pin,
        a.monedas,
        a.gemas,
        a.xp,
        a.total_partidas,
        a.total_puntos,
        a.owned_items,
        a.creado_en,
        a.ultimo_acceso,
        ca.activo                      AS activo
    FROM alumnos a
    LEFT JOIN cuentas_alumno ca ON ca.id = a.cuenta_id
    ORDER BY a.creado_en DESC
";

$res     = $conn->query($sql);
$alumnos = [];
while ($row = $res->fetch_assoc()) {
    $alumnos[] = $row;
}

responder(['ok' => true, 'alumnos' => $alumnos]);
?>

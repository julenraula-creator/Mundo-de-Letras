<?php
/**
 * listar_profesores.php — CORREGIDO
 *
 * PROBLEMA ORIGINAL: la función profesorDbToMem() en la app espera
 * un campo 'pass' para guardarlo en memoria (MEM_STORE.teachers).
 * El original devolvía pass_hash (bcrypt), y la app lo guardaba como
 * t.pass = hash, por lo que la comparación t.pass !== pass SIEMPRE fallaba.
 *
 * SOLUCIÓN: NO devolver el hash (seguridad). En su lugar devolver un
 * campo 'pass' vacío para que la memoria quede sin contraseña, y que
 * el login real lo haga login_profesor.php contra MySQL con password_verify().
 *
 * IMPORTANTE: en appV6.html, la función loginTeacher() debe cambiarse
 * para llamar a login_profesor.php en lugar de comparar en memoria.
 * Ver el parche de appV6 que se incluye en este paquete.
 */

require_once 'conexion.php';

$res = $conn->query(
    'SELECT id, nombre, email, activo, creado_en FROM profesores ORDER BY creado_en DESC'
);
$profesores = [];
while ($row = $res->fetch_assoc()) {
    $row['pass'] = ''; // vacío a propósito: el login real usa login_profesor.php
    $profesores[] = $row;
}

responder(['ok' => true, 'profesores' => $profesores]);
?>

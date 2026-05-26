<?php
/**
 * login_profesor.php — CORREGIDO
 *
 * PROBLEMA ORIGINAL: loginTeacher() en la app validaba con getTeacherByEmail()
 * que busca en MEM_STORE (memoria RAM). Si la página se recargaba, la memoria
 * se vaciaba y el login siempre fallaba aunque el profesor existiera en MySQL.
 *
 * SOLUCIÓN: La app llama a este endpoint, que valida contra la base de datos.
 * Además, la app ya carga los profesores con cargarProfesoresDB() al iniciar,
 * pero el campo que guarda es 'pass' (texto plano en memoria).
 * Este endpoint usa password_verify() con el hash de MySQL.
 */

require_once 'conexion.php';

$data  = leer_json();
$email = strtolower(requerido($data, 'email'));
$pass  = requerido($data, 'password');

$stmt = $conn->prepare(
    'SELECT id, nombre, email, pass_hash, activo FROM profesores WHERE email = ? LIMIT 1'
);
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    responder(['ok' => false, 'mensaje' => 'No existe esa cuenta. Pídele acceso a tu director.'], 401);
}
if ((int)$user['activo'] !== 1) {
    responder(['ok' => false, 'mensaje' => 'Tu acceso está bloqueado. Contacta a tu director.'], 401);
}
if (!password_verify($pass, $user['pass_hash'])) {
    responder(['ok' => false, 'mensaje' => 'Contraseña incorrecta'], 401);
}

responder(['ok' => true, 'usuario' => [
    'id'     => $user['id'],
    'nombre' => $user['nombre'],
    'email'  => $user['email'],
    'rol'    => 'profesor',
]]);
?>

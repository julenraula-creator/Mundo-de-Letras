<?php
/**
 * login_director.php — CORREGIDO
 *
 * PROBLEMA ORIGINAL: loginDirector() en la app compara contra
 * MEM_STORE.director.email/pass (hardcodeado en JS como 'director@escuela.com' / 'director').
 * Si alguien recarga la página, esos valores se resetean y el director
 * nunca puede ver cambios de contraseña. Además la contraseña viaja en texto plano.
 *
 * SOLUCIÓN: validar contra la tabla `directores` de MySQL con password_verify().
 */

require_once 'conexion.php';

$data  = leer_json();
$email = strtolower(requerido($data, 'email'));
$pass  = requerido($data, 'password');

$stmt = $conn->prepare(
    'SELECT id, nombre, email, pass_hash, activo FROM directores WHERE email = ? LIMIT 1'
);
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user || (int)$user['activo'] !== 1 || !password_verify($pass, $user['pass_hash'])) {
    responder(['ok' => false, 'mensaje' => 'Correo o contraseña incorrectos'], 401);
}

responder(['ok' => true, 'usuario' => [
    'id'     => $user['id'],
    'nombre' => $user['nombre'],
    'email'  => $user['email'],
    'rol'    => 'director',
]]);
?>

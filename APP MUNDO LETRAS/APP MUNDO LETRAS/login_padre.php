<?php
require_once 'conexion.php';
$data = leer_json();
$email = requerido($data, 'email');
$pass = requerido($data, 'password');

$stmt = $conn->prepare('SELECT id, nombre, email, pass_hash, activo FROM padres WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user || (int)$user['activo'] !== 1 || !password_verify($pass, $user['pass_hash'])) {
    responder(['ok' => false, 'mensaje' => 'Correo o contraseña incorrectos'], 401);
}

responder(['ok' => true, 'usuario' => [
    'id' => $user['id'], 'nombre' => $user['nombre'], 'email' => $user['email'], 'rol' => 'padre'
]]);
?>

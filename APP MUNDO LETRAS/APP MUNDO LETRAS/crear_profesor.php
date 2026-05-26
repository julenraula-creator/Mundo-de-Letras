<?php
require_once 'conexion.php';
$data = leer_json();
$nombre = requerido($data, 'nombre');
$email = strtolower(requerido($data, 'email'));
$password = requerido($data, 'password');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    responder(['ok' => false, 'mensaje' => 'Correo inválido'], 400);
}
if (strlen($password) < 3) {
    responder(['ok' => false, 'mensaje' => 'La contraseña debe tener mínimo 3 caracteres'], 400);
}

$check = $conn->prepare('SELECT id FROM profesores WHERE email = ? LIMIT 1');
$check->bind_param('s', $email);
$check->execute();
$existe = $check->get_result()->fetch_assoc();
if ($existe) {
    responder(['ok' => false, 'mensaje' => 'Ya existe un profesor con ese correo'], 400);
}

$id = 'prof_' . date('YmdHis') . '_' . bin2hex(random_bytes(3));
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO profesores (id, nombre, email, pass_hash, activo) VALUES (?, ?, ?, ?, 1)');
$stmt->bind_param('ssss', $id, $nombre, $email, $hash);
if (!$stmt->execute()) {
    responder(['ok' => false, 'mensaje' => 'No se pudo crear profesor: ' . $stmt->error], 400);
}
responder(['ok' => true, 'mensaje' => 'Profesor creado', 'id' => $id, 'profesor'=>['id'=>$id,'nombre'=>$nombre,'email'=>$email,'activo'=>1]]);
?>

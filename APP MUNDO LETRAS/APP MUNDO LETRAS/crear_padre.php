<?php
require_once 'conexion.php';
$data = leer_json();
$nombre = requerido($data, 'nombre');
$email = strtolower(requerido($data, 'email'));
$password = requerido($data, 'password');
$childIds = isset($data['childIds']) && is_array($data['childIds']) ? $data['childIds'] : [];
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) responder(['ok'=>false,'mensaje'=>'Correo inválido'],400);
$id = $data['id'] ?? crear_id('padre_');
$hash = password_hash($password, PASSWORD_DEFAULT);
$conn->begin_transaction();
try{
  $stmt = $conn->prepare('INSERT INTO padres (id, nombre, email, pass_hash, activo) VALUES (?, ?, ?, ?, 1)');
  $stmt->bind_param('ssss', $id, $nombre, $email, $hash); $stmt->execute();
  if($childIds){
    $rel=$conn->prepare('INSERT IGNORE INTO padre_alumno (padre_id, alumno_id) VALUES (?, ?)');
    foreach($childIds as $al){ $al=(string)$al; $rel->bind_param('ss',$id,$al); $rel->execute(); }
  }
  $conn->commit(); responder(['ok'=>true,'mensaje'=>'Padre creado','id'=>$id]);
}catch(Throwable $e){$conn->rollback(); responder(['ok'=>false,'mensaje'=>'No se pudo crear padre: '.$e->getMessage()],400);} 
?>

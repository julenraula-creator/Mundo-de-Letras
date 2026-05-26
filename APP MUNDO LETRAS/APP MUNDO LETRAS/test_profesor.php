<?php
require_once 'conexion.php';
$res = $conn->query("SELECT id,nombre,email,activo,creado_en FROM profesores ORDER BY creado_en DESC");
$datos=[];
while($row=$res->fetch_assoc()) $datos[]=$row;
responder(['ok'=>true,'total'=>count($datos),'profesores'=>$datos]);
?>

<?php
require_once 'conexion.php';
$sql = "SELECT p.*, GROUP_CONCAT(pa.alumno_id) AS hijos FROM padres p LEFT JOIN padre_alumno pa ON pa.padre_id=p.id GROUP BY p.id ORDER BY p.creado_en DESC";
$res=$conn->query($sql); $padres=[];
while($row=$res->fetch_assoc()){ $row['childIds']=$row['hijos']?explode(',',$row['hijos']):[]; $padres[]=$row; }
responder(['ok'=>true,'padres'=>$padres]);
?>

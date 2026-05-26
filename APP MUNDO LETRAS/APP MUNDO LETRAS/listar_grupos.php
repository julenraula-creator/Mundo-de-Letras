<?php
require_once 'conexion.php';
$res = $conn->query('SELECT * FROM grupos ORDER BY creado_en DESC');
$grupos=[]; while($row=$res->fetch_assoc()) $grupos[]=$row;
responder(['ok'=>true,'grupos'=>$grupos]);
?>

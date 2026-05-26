<?php
require_once 'conexion.php';
$res = $conn->query('SELECT * FROM juegos WHERE activo = 1 ORDER BY titulo ASC');
$juegos = [];
while ($row = $res->fetch_assoc()) {
    $juegos[] = $row;
}
responder(['ok' => true, 'juegos' => $juegos]);
?>

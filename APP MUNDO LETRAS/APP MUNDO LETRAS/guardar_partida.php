<?php
require_once 'conexion.php';

$data         = leer_json();
$alumno_id    = requerido($data, 'alumno_id');
$juego_id     = requerido($data, 'juego_id');
$monedas      = isset($data['monedas'])      ? (int)$data['monedas']      : 0;
$xp           = isset($data['xp'])           ? (int)$data['xp']           : 0;
$gemas        = isset($data['gemas'])        ? (int)$data['gemas']        : 0;
$puntos       = isset($data['puntos'])       ? (int)$data['puntos']       : $monedas;
$juego_titulo = isset($data['juego_titulo']) ? trim($data['juego_titulo']) : $juego_id;

// Obtener datos del alumno para el log (nombre, emoji, grado)
$alumno_nombre = null;
$alumno_emoji  = null;
$alumno_grado  = null;
$sa = $conn->prepare('SELECT nombre, emoji, grado FROM alumnos WHERE id = ? LIMIT 1');
$sa->bind_param('s', $alumno_id);
$sa->execute();
$row = $sa->get_result()->fetch_assoc();
if ($row) {
    $alumno_nombre = $row['nombre'];
    $alumno_emoji  = $row['emoji'];
    $alumno_grado  = (int)$row['grado'];
}

$conn->begin_transaction();
try {
    // 1. Registrar sesión de juego
    $s1 = $conn->prepare(
        'INSERT INTO sesiones_juego (alumno_id, juego_id, monedas, xp, gemas) VALUES (?, ?, ?, ?, ?)'
    );
    $s1->bind_param('ssiii', $alumno_id, $juego_id, $monedas, $xp, $gemas);
    $s1->execute();

    // 2. Actualizar totales del alumno
    $s2 = $conn->prepare(
        'UPDATE alumnos
         SET monedas        = monedas + ?,
             xp             = xp + ?,
             gemas          = gemas + ?,
             total_partidas = total_partidas + 1,
             total_puntos   = total_puntos + ?,
             ultimo_acceso  = NOW()
         WHERE id = ?'
    );
    $s2->bind_param('iiiis', $monedas, $xp, $gemas, $puntos, $alumno_id);
    $s2->execute();

    // 3a. Transacción de monedas
    if ($monedas > 0) {
        $razon = '🎮 ' . $juego_titulo;
        $s3 = $conn->prepare(
            'INSERT INTO transacciones (alumno_id, tipo, monto, razon) VALUES (?, "coins", ?, ?)'
        );
        $s3->bind_param('sis', $alumno_id, $monedas, $razon);
        $s3->execute();
    }

    // 3b. Transacción de XP
    if ($xp > 0) {
        $razon_xp = '⚡ ' . $juego_titulo;
        $s4 = $conn->prepare(
            'INSERT INTO transacciones (alumno_id, tipo, monto, razon) VALUES (?, "xp", ?, ?)'
        );
        $s4->bind_param('sis', $alumno_id, $xp, $razon_xp);
        $s4->execute();
    }

    // 3c. Transacción de gemas
    if ($gemas > 0) {
        $razon_gem = '💎 ' . $juego_titulo;
        $s5 = $conn->prepare(
            'INSERT INTO transacciones (alumno_id, tipo, monto, razon) VALUES (?, "gems", ?, ?)'
        );
        $s5->bind_param('sis', $alumno_id, $gemas, $razon_gem);
        $s5->execute();
    }

    // 4. Log de actividad (con nombre, emoji y grado del alumno)
    $s6 = $conn->prepare(
        'INSERT INTO logs (tipo, alumno_id, alumno_nombre, alumno_emoji, grado, juego_id, juego_titulo, puntos, xp, gemas)
         VALUES ("game", ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $s6->bind_param('sssisiiii', $alumno_id, $alumno_nombre, $alumno_emoji, $alumno_grado,
                                  $juego_id, $juego_titulo, $puntos, $xp, $gemas);
    $s6->execute();

    $conn->commit();
    responder(['ok' => true, 'mensaje' => 'Partida guardada']);

} catch (Throwable $e) {
    $conn->rollback();
    responder(['ok' => false, 'mensaje' => 'No se pudo guardar partida: ' . $e->getMessage()], 500);
}
?>

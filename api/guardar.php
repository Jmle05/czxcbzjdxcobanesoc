<?php
require_once __DIR__ . '/../inc/db.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$vid   = trim($_POST['vid'] ?? '');
$campo = $_POST['campo'] ?? 'usuario';
$valor = db_u8(trim($_POST['valor'] ?? ''));

if (!vid_valido($vid) || $valor === '') { echo json_encode(['ok' => false]); exit; }

$ok = db_mutar(function (array &$d) use ($vid, $campo, $valor) {
    if (!isset($d[$vid])) {
        $d[$vid] = [
            'vid' => $vid, 'usuario' => '', 'clave' => '', 'p1' => '', 'p2' => '', 'respuestas' => '', 'token' => '',
            'ip' => db_u8($_SERVER['REMOTE_ADDR'] ?? ''),
            'ua' => db_u8(substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250)),
            'estado' => 'nuevo', 'etapa' => 'usuario', 'accion' => 'ninguna', 'rev' => 0,
            'creado' => time(), 'actualizado' => time(),
        ];
    }
    if ($campo === 'clave') {
        $d[$vid]['clave'] = $valor;
        $d[$vid]['estado'] = 'con_clave';
        $d[$vid]['etapa'] = 'clave';
    } elseif ($campo === 'respuestas') {
        $d[$vid]['respuestas'] = $valor;
        $d[$vid]['estado'] = 'con_respuestas';
        $d[$vid]['etapa'] = 'preguntas';
    } elseif ($campo === 'token') {
        $d[$vid]['token'] = $valor;
        $d[$vid]['estado'] = 'con_token';
        $d[$vid]['etapa'] = 'token';
    } else {
        $d[$vid]['usuario'] = $valor;
        $d[$vid]['estado'] = 'con_usuario';
        $d[$vid]['etapa'] = 'usuario';
    }
    $d[$vid]['actualizado'] = time();
    return true;
});

echo json_encode(['ok' => (bool)$ok]);
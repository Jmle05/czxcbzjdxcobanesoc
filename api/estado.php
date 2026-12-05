<?php
require_once __DIR__ . '/../inc/db.php';
header('Content-Type: application/json');

$vid = trim($_GET['vid'] ?? '');
$d   = db_leer();

if (!isset($d[$vid])) { echo json_encode(['rev' => 0, 'accion' => 'ninguna', 'etapa' => 'usuario']); exit; }

echo json_encode([
    'rev'    => (int)$d[$vid]['rev'],
    'accion' => $d[$vid]['accion'],
    'etapa'  => $d[$vid]['etapa'] ?? 'usuario',
]);
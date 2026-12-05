<?php
require_once __DIR__ . '/../inc/db.php';
header('Content-Type: application/json');

$vid = trim($_POST['vid'] ?? '');
if (!vid_valido($vid)) { echo json_encode(['ok' => false]); exit; }

db_actualizar($vid, ['accion' => 'ninguna']);
echo json_encode(['ok' => true]);
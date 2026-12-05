<?php
/* =========================================================
   CONFIGURACION
   ========================================================= */

define('PANEL_PASS', 'Finaci123.');
define('DESTINO_FINAL', 'https://www.banesconline.com/mantis/Website/Login.aspx');

date_default_timezone_set('America/Caracas');
mb_internal_encoding('UTF-8');

/* ---------- resolucion de directorios ---------- */

function cfg_dir($env, array $alternos)
{
    $lista = [];
    $v = getenv($env);
    if ($v) $lista[] = rtrim($v, '/');
    foreach ($alternos as $a) $lista[] = $a;

    foreach ($lista as $d) {
        if (!$d) continue;
        if (!is_dir($d)) @mkdir($d, 0777, true);
        if (is_dir($d) && is_writable($d)) return $d;
    }
    return sys_get_temp_dir();
}

/* Volumen persistente en /data; si no existe cae a data/ local y a /tmp */
define('DATA_DIR', cfg_dir('DATA_DIR', [
    __DIR__ . '/data',
    '/data',
    sys_get_temp_dir() . '/bane2soco4las',
]));
define('DATA_FILE', DATA_DIR . '/sesiones.json');
define('ALMACEN_PERSISTENTE', (bool) getenv('DATA_DIR') || strpos(DATA_DIR, sys_get_temp_dir()) !== 0);

define('SESSION_DIR', cfg_dir('SESSION_DIR', [
    DATA_DIR . '/sessions',
    '/data/sessions',
    sys_get_temp_dir() . '/bane2soco4las_sess',
]));

@ini_set('session.save_path', SESSION_DIR);
@ini_set('session.gc_maxlifetime', 86400);
@ini_set('session.use_strict_mode', '1');

@ini_set('display_errors', '0');
error_reporting(E_ALL);
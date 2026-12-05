<?php
require_once __DIR__ . '/../config.php';

function db_u8($s) {
    if (!is_string($s)) $s = (string)$s;
    if ($s === '') return '';
    $c = @mb_convert_encoding($s, 'UTF-8', 'UTF-8');
    return $c === false ? $s : $c;
}

function db_lock($ex) {
    if (!is_dir(DATA_DIR)) @mkdir(DATA_DIR, 0777, true);
    $fp = @fopen(DATA_DIR . '/.lock', 'c');
    if (!$fp) return null;
    @flock($fp, $ex ? LOCK_EX : LOCK_SH);
    return $fp;
}

function db_unlock($fp) {
    if (!$fp) return;
    @flock($fp, LOCK_UN);
    @fclose($fp);
}

function db_leer(): array {
    if (!is_file(DATA_FILE)) return [];
    $fp = @fopen(DATA_FILE, 'r');
    if (!$fp) return [];
    @flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    @flock($fp, LOCK_UN);
    fclose($fp);
    if ($raw === false || trim($raw) === '') return [];
    $d = json_decode($raw, true);
    if (!is_array($d)) $d = json_decode(db_u8($raw), true);
    return is_array($d) ? $d : [];
}

function db_escribir(array $d): void {
    if (!is_dir(DATA_DIR)) @mkdir(DATA_DIR, 0777, true);
    $json = json_encode($d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    if ($json === false) return;
    $tmp = DATA_FILE . '.tmp';
    if (@file_put_contents($tmp, $json, LOCK_EX) === false) return;
    @rename($tmp, DATA_FILE);
}

function db_mutar(callable $fn) {
    $fp = db_lock(true);
    $d = db_leer();
    $res = $fn($d);
    if ($res !== false) db_escribir($d);
    db_unlock($fp);
    return $res;
}

function db_actualizar(string $vid, array $campos): bool {
    return db_mutar(function (&$d) use ($vid, $campos) {
        if ($vid === '' || !isset($d[$vid]) || !is_array($d[$vid])) return false;
        foreach ($campos as $k => $v) $d[$vid][$k] = db_u8($v);
        $d[$vid]['actualizado'] = time();
        return true;
    });
}

function db_borrar(string $vid): bool {
    return db_mutar(function (&$d) use ($vid) {
        if ($vid === '' || !isset($d[$vid])) return false;
        unset($d[$vid]);
        return true;
    });
}

function db_diagnostico(): array {
    return [
        'dir'         => DATA_DIR,
        'escribible'  => is_dir(DATA_DIR) && is_writable(DATA_DIR),
        'persistente' => ALMACEN_PERSISTENTE,
        'total'       => count(db_leer()),
        'bytes'       => is_file(DATA_FILE) ? (int)@filesize(DATA_FILE) : 0,
    ];
}

function vid_valido(string $vid): bool {
    return (bool) preg_match('/^U-[A-Z0-9]{4,12}$/', $vid);
}
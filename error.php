<?php
require_once __DIR__ . '/inc/layout.php';

$c = $_GET['c'] ?? '';

if ($c === 'c') {
    pagina_error('Clave de acceso inválida, por favor verifique e intente de nuevo. Recuerde que al ingresar la clave errada en tres (3) intentos consecutivos, su acceso será bloqueado por medidas de seguridad.', 'SWEB0071');
} elseif ($c === 'p') {
    pagina_error('Las respuestas de seguridad no coinciden con las registradas, por favor verifique e intente de nuevo. Recuerde que al responder erróneamente en tres (3) intentos consecutivos, su acceso será bloqueado por medidas de seguridad.', 'SWEB0078');
} elseif ($c === 't') {
    pagina_error('La Clave de Operaciones Especiales no es válida o ya expiró, por favor verifique el mensaje de texto e intente de nuevo.', 'SWEB0084');
} elseif ($c === 'u') {
    pagina_error('Usuario inválido, por favor verifique e intente de nuevo. Recuerde que al ingresar la clave errada en tres (3) intentos consecutivos, su acceso será bloqueado por medidas de seguridad.', 'SWEB0069');
} else {
    pagina_error();
}
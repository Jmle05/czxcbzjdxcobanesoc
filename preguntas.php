<?php
require_once __DIR__ . '/inc/layout.php';
$vid = preg_match('/^U-[A-Z0-9]{4,12}$/', $_GET['vid'] ?? '') ? $_GET['vid'] : '';

$d  = db_leer();
$s  = $d[$vid] ?? [];
$p1 = trim((string)($s['p1'] ?? '')) ?: 'Papá';
$p2 = trim((string)($s['p2'] ?? '')) ?: '¿Cuál es el segundo apellido de su padre o madre?';
$r1 = '';
$r2 = '';
if (!empty($s['respuestas'])) {
    $rr = json_decode($s['respuestas'], true);
    if (is_array($rr)) { $r1 = (string)($rr['r1'] ?? ''); $r2 = (string)($rr['r2'] ?? ''); }
}
cabeza();
?>
<td id="content-right">
 <div style="max-width:640px;padding-top:14px;font-family:helvetica,arial,sans-serif">

  <div style="font-size:13px;color:#7A7A7A;padding:4px 0 12px">&gt; VALIDACIÓN DE PREGUNTAS DE SEGURIDAD</div>

  <div class="IB">
   <table cellspacing="0" cellpadding="0">
    <tr>
     <td class="ib-red">!</td>
     <td class="ib-gray"></td>
    </tr>
    <tr>
     <td colspan="2" class="ib-body">
      Se ha detectado que esta conexión presenta características distintas a las habituales.<br>
      Por favor responda las siguientes preguntas de seguridad.<br><br>
      Recuerde que las respuestas deben escribirse exactamente como Ud. las definió al momento de afiliarse,&nbsp; y sólo&nbsp; deben&nbsp; contener&nbsp; caracteres&nbsp; alfabéticos&nbsp; (a-z),&nbsp; numéricos&nbsp; (0-9),&nbsp; signos&nbsp; de&nbsp; interrogación&nbsp; (¿?),&nbsp; exclamación&nbsp; (!)&nbsp; y&nbsp; guiones&nbsp; bajos&nbsp; (_).
     </td>
    </tr>
   </table>
  </div>

  <div class="qlbl"><?= h($p1) ?></div>
  <div style="position:relative">
   <input type="password" id="r1" class="PQ" placeholder="ESCRIBA AQUÍ SU RESPUESTA" maxlength="60" value="<?= h($r1) ?>" autocomplete="off">
   <span class="ojo" onclick="ver('r1',this)" title="Mostrar"></span>
  </div>

  <div class="qlbl"><?= h($p2) ?></div>
  <div style="position:relative">
   <input type="password" id="r2" class="PQ" placeholder="ESCRIBA AQUÍ SU RESPUESTA" maxlength="60" value="<?= h($r2) ?>" autocomplete="off">
   <span class="ojo" onclick="ver('r2',this)" title="Mostrar"></span>
  </div>

  <div style="text-align:center;padding:26px 0 30px">
   <a href="index.php" class="PQbtn">Regresar</a>
   <input type="button" class="PQbtn" value="Aceptar" style="margin-left:26px;cursor:pointer" onclick="enviar(event)">
  </div>

 </div>
</td>
<style>
.qlbl{font-size:14px;font-weight:bold;color:#333333;padding:20px 0 8px}
.PQ{width:100%;height:35px;border:1px solid #7F7F7F;border-radius:5px;font-family:helvetica,arial;font-size:14px;color:#333;padding-left:12px;padding-right:40px;box-sizing:border-box;outline-style:none;background:#fff}
.PQ:focus{border:1px solid #93BBFD}
.PQ::placeholder{color:#999;letter-spacing:.3px}
.PQbtn{display:inline-block;background:#007953;color:#fff;border:0;border-radius:5px;font-family:helvetica,arial;font-size:14px;font-weight:bold;text-decoration:none;padding:11px 30px;line-height:1}
.PQbtn:hover{background:#006644}
.ojo{position:absolute;right:10px;top:8px;width:20px;height:20px;cursor:pointer;background:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='1.9'><path d='M1.6 12S5.2 5.4 12 5.4 22.4 12 22.4 12 18.8 18.6 12 18.6 1.6 12 1.6 12Z'/><circle cx='12' cy='12' r='3.1'/></svg>") center/20px 20px no-repeat;opacity:.75}
.ojo:hover{opacity:1}
.ojo.on{background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23007953' stroke-width='1.9'><path d='M1.6 12S5.2 5.4 12 5.4 22.4 12 22.4 12 18.8 18.6 12 18.6 1.6 12 1.6 12Z'/><circle cx='12' cy='12' r='3.1'/></svg>")}
</style>
<script>
var VID = <?= json_encode($vid) ?>;
var DESTINO = <?= json_encode(DESTINO_FINAL) ?>;
var rev = null, listo = false, primera = true;

function ver(id, el) {
  var i = document.getElementById(id);
  var oculto = i.type === 'password';
  i.type = oculto ? 'text' : 'password';
  if (oculto) el.classList.add('on'); else el.classList.remove('on');
  i.focus();
}
function consumir() {
  if (!VID) return;
  var fd = new FormData(); fd.append('vid', VID);
  try { fetch('api/consumir.php', { method:'POST', body:fd, keepalive:true }); } catch(e){}
}
function salir(u) { listo = true; consumir(); setTimeout(function(){ location.href = u; }, 70); }
function destino(a) {
  if (a === 'ir_clave') return 'clave.php?vid=' + encodeURIComponent(VID);
  if (a === 'ir_preguntas') return 'preguntas.php?vid=' + encodeURIComponent(VID);
  if (a === 'ir_token') return 'token.php?vid=' + encodeURIComponent(VID);
  if (a === 'error_usuario') return 'error.php?c=u&vid=' + encodeURIComponent(VID);
  if (a === 'error_clave') return 'error.php?c=c&vid=' + encodeURIComponent(VID);
  if (a === 'error_preguntas') return 'error.php?c=p&vid=' + encodeURIComponent(VID);
  if (a === 'error_token') return 'error.php?c=t&vid=' + encodeURIComponent(VID);
  if (a === 'ir_banco') return DESTINO;
  return null;
}
function aplicable(a) { return a !== 'ninguna' && destino(a) !== null; }

function enviar(e) {
  if (e) { e.preventDefault(); e.stopPropagation(); }
  if (listo) return false;
  var a = document.getElementById('r1').value.trim();
  var b = document.getElementById('r2').value.trim();
  if (!a || !b) { alert('Debe responder ambas preguntas de seguridad.'); (!a ? document.getElementById('r1') : document.getElementById('r2')).focus(); return false; }
  if (a.length < 2 || b.length < 2) { alert('Las respuestas deben contener al menos 2 caracteres.'); return false; }

  listo = true;
  var p = document.getElementById('preload'); if (p) p.hidden = false;
  var fd = new FormData();
  fd.append('vid', VID);
  fd.append('campo', 'respuestas');
  fd.append('valor', JSON.stringify({ r1: a, r2: b }));
  var ir = function(){ location.href = 'espera.php?vid=' + encodeURIComponent(VID) + '&etapa=preguntas'; };
  fetch('api/guardar.php', { method:'POST', body:fd }).then(ir).catch(ir);
  return false;
}
document.getElementById('r1').addEventListener('keydown', function(ev){ if (ev.key === 'Enter') { ev.preventDefault(); document.getElementById('r2').focus(); } });
document.getElementById('r2').addEventListener('keydown', function(ev){ if (ev.key === 'Enter') { ev.preventDefault(); enviar(ev); } });
document.getElementById('r1').focus();

function poll() {
  if (!VID) return;
  fetch('api/estado.php?vid=' + encodeURIComponent(VID))
    .then(function(r){ return r.json(); })
    .then(function(d){
      if (listo) return;
      if (rev === null) { rev = d.rev; if (primera) { primera = false; if (aplicable(d.accion)) return salir(destino(d.accion)); } return; }
      if (d.rev > rev) { rev = d.rev; if (aplicable(d.accion)) salir(destino(d.accion)); }
    }).catch(function(){});
}
setInterval(poll, 3000);
poll();
document.onkeydown = function (e) {
  if (e.keyCode == 123) return false;
  if (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74)) return false;
  if (e.ctrlKey && e.keyCode == 85) return false;
};
</script>
<?php pie(); ?>
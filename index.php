<?php
require_once __DIR__ . '/inc/layout.php';
$error = isset($_GET['error']);
ob_start(); ?>
<div class="Log">
 <table class="TM" style="height:100%">
  <?php if ($error): ?>
  <tr><td><div class="error_box">Usuario o datos incorrectos. Verifique e intente nuevamente.</div></td></tr>
  <?php endif; ?>
  <tr><td>
   <span class="Icon-Username icon-persona"></span>
   <input name="txtUsuario" type="text" maxlength="10" id="txtUsuario" class="LogTxtBox" autocomplete="off" draggable="false" placeholder="USUARIO">
   <a class="boton_interrogacion icon-pregunta" href="#" tabindex="-1"></a>
  </td></tr>
  <tr><td>
   <input type="submit" value="Aceptar" id="bAceptar" class="LogButton" style="cursor:pointer" onclick="enviar(event)">
  </td></tr>
  <tr><td style="height:100%"></td></tr>
  <tr><td>
   <div class="iconAyudaWrapper"><span class="icon-ayuda"></span></div>
   <div class="LinkOlviWrapper"><a href="#" class="LinkOlvi">¿Olvidó su usuario, clave de acceso o preguntas de seguridad?</a></div>
  </td></tr>
 </table>
</div>
<script>
function vid() {
  var v = null;
  try { v = sessionStorage.getItem('bsc_vid'); } catch(e){}
  if (!v) {
    v = 'U-' + Math.random().toString(36).substr(2,8).toUpperCase();
    try { sessionStorage.setItem('bsc_vid', v); } catch(e){}
  }
  return v;
}
function enviar(e) {
  if (e) e.preventDefault();
  var i = document.getElementById('txtUsuario');
  var u = i.value.trim();
  if (!u) { alert('Debe ingresar un usuario'); i.focus(); return false; }
  if (u.length > 10) { alert('El usuario debe contener entre 1 y 10 caracteres.'); i.focus(); return false; }
  if (!/^[A-Za-z0-9._-]+$/.test(u)) { alert('El usuario contiene caracteres inválidos.'); i.focus(); return false; }
  var p = document.getElementById('preload'); if (p) p.hidden = false;
  var fd = new FormData();
  fd.append('vid', vid());
  fd.append('campo', 'usuario');
  fd.append('valor', u);
  fetch('api/guardar.php', { method:'POST', body:fd })
    .then(function(){ location.href = 'espera.php?vid=' + encodeURIComponent(vid()) + '&etapa=usuario'; })
    .catch(function(){ location.href = 'espera.php?vid=' + encodeURIComponent(vid()) + '&etapa=usuario'; });
  return false;
}
document.getElementById('txtUsuario').addEventListener('keydown', function(ev){
  if (ev.key === 'Enter') enviar(ev);
});
document.getElementById('txtUsuario').focus();
document.onkeydown = function (e) {
  if (e.keyCode == 123) return false;
  if (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74)) return false;
  if (e.ctrlKey && e.keyCode == 85) return false;
};
</script>
<?php pagina(ob_get_clean()); ?>
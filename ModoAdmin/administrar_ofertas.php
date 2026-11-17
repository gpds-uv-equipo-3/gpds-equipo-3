<?php
require_once '../config/verificar_sesion_empleado.php';
include '../config/db.php';
if(!isset($_SESSION['empleado_id']) || !in_array($_SESSION['empleado_rol']??'', ['Administrador','Owner'],true)) {header('Location: ../auth/LoginEmploy.php');exit;}
if(empty($_SESSION['ofertas_csrf'])) $_SESSION['ofertas_csrf']=bin2hex(random_bytes(24));
$csrf=$_SESSION['ofertas_csrf'];
$esc=static fn($s)=>htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 try {
  if(!hash_equals($csrf,(string)($_POST['csrf']??''))) throw new RuntimeException('Sesión del formulario caducada');
  $accion=(string)($_POST['accion']??'guardar');$id=(int)($_POST['idOferta']??0);
  if($accion==='estado') {
   $activo=(int)($_POST['activa']??0);
   $s=$conn->prepare('UPDATE Ofertas SET activa=? WHERE idOferta=?');$s->bind_param('ii',$activo,$id);$s->execute();$s->close();
  } elseif($accion==='guardar') {
   $titulo=trim((string)($_POST['titulo']??''));$desc=trim((string)($_POST['descripcion']??''));
   $tipo=(string)($_POST['tipo']??'');$pct=(float)($_POST['porcentaje']??0);
   $min=($tipo==='cantidad') ? (int)($_POST['cantidadMinima']??0) : null;
   $inicio=(string)($_POST['fechaInicio']??'');$fin=(string)($_POST['fechaFin']??'');
   $viaje=(int)($_POST['idViaje']??0);$viaje=$viaje>0?$viaje:null;
   $destacada=(int)isset($_POST['destacada']);$activa=(int)isset($_POST['activa']);$orden=(int)($_POST['ordenBanner']??0);
   if($titulo==='' || mb_strlen($titulo)>150 || mb_strlen($desc)>500 || !in_array($tipo,['cantidad','temporal'],true) || $pct<=0 || $pct>100 || ($tipo==='cantidad'&&($min<1||$min>10))) throw new RuntimeException('Revisa los datos y el porcentaje (1 a 100)');
   $di=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$inicio);$df=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$fin);
   if(!$di||!$df||$df<$di) throw new RuntimeException('El periodo de la oferta no es válido');
   $inicioSQL=$di->format('Y-m-d H:i:s');$finSQL=$df->format('Y-m-d H:i:s');
   $oldImage=null;
   if($id) { $s=$conn->prepare('SELECT imagen FROM Ofertas WHERE idOferta=?');$s->bind_param('i',$id);$s->execute();$row=$s->get_result()->fetch_assoc();$s->close();if(!$row)throw new RuntimeException('Oferta no encontrada');$oldImage=$row['imagen']; }
   $imagen=$oldImage;$imagenNueva=null;
   if(isset($_FILES['imagen'])&&$_FILES['imagen']['error']!==UPLOAD_ERR_NO_FILE) {
    if($_FILES['imagen']['error']!==UPLOAD_ERR_OK || $_FILES['imagen']['size']>5*1024*1024) throw new RuntimeException('Imagen inválida o superior a 5 MB');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['imagen']['tmp_name']);
    $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
    if(!$ext)throw new RuntimeException('Solo se aceptan JPEG, PNG o WebP');
    $dir=__DIR__.'/../uploads/imagenesOFERTAS';
    if(!is_dir($dir)&&!mkdir($dir,0755,true))throw new RuntimeException('No se pudo crear carpeta de imágenes');
    $imagenNueva=bin2hex(random_bytes(16)).'.'.$ext;
    if(!move_uploaded_file($_FILES['imagen']['tmp_name'],$dir.'/'.$imagenNueva))throw new RuntimeException('No se pudo guardar la imagen. Revisa permisos');
    $imagen=$imagenNueva;
   }
   try {
    if($id) {
     $s=$conn->prepare('UPDATE Ofertas SET titulo=?,descripcion=?,tipo=?,porcentaje=?,cantidadMinima=?,fechaInicio=?,fechaFin=?,idViaje=?,imagen=?,destacada=?,activa=?,ordenBanner=? WHERE idOferta=?');
     $s->bind_param('sssdissisiiii',$titulo,$desc,$tipo,$pct,$min,$inicioSQL,$finSQL,$viaje,$imagen,$destacada,$activa,$orden,$id);
    }else{
     $s=$conn->prepare('INSERT INTO Ofertas (titulo,descripcion,tipo,porcentaje,cantidadMinima,fechaInicio,fechaFin,idViaje,imagen,destacada,activa,ordenBanner) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
     $s->bind_param('sssdissisiii',$titulo,$desc,$tipo,$pct,$min,$inicioSQL,$finSQL,$viaje,$imagen,$destacada,$activa,$orden);
    }
    $s->execute();$s->close();
   }catch(Throwable $e){if($imagenNueva)@unlink(__DIR__.'/../uploads/imagenesOFERTAS/'.$imagenNueva);throw $e;}
   if($imagenNueva&&$oldImage)@unlink(__DIR__.'/../uploads/imagenesOFERTAS/'.basename($oldImage));
  } else throw new RuntimeException('Acción no válida');
  header('Location: administrar_ofertas.php?ok=1');exit;
 }catch(Throwable $e){$error=$e->getMessage();}
}
$viajes=$conn->query('SELECT idViaje,pais,ruta FROM ViajeDetalles ORDER BY idViaje DESC')->fetch_all(MYSQLI_ASSOC);
$ofertas=$conn->query('SELECT O.*,V.pais FROM Ofertas O LEFT JOIN ViajeDetalles V ON V.idViaje=O.idViaje ORDER BY O.idOferta DESC')->fetch_all(MYSQLI_ASSOC);
$editarId=(int)($_GET['editar']??0);$edicion=null;foreach($ofertas as $oferta){if((int)$oferta['idOferta']===$editarId){$edicion=$oferta;break;}}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administrar ofertas | CatTour</title>
<style>
:root{--p:#6f42c1;--d:#4b2c85;--light:#f3effb}*{box-sizing:border-box}body{font-family:system-ui,'Segoe UI',sans-serif;background:#f7f6fa;color:#282334;margin:0}.top{background:var(--d);color:#fff;padding:22px max(18px,calc((100vw - 1150px)/2))}.top a{color:white}.wrap{max-width:1150px;padding:24px 15px;margin:auto}.card{background:#fff;border:1px solid #e9e2f1;padding:24px;border-radius:15px;margin:18px 0;box-shadow:0 5px 22px #3518590d}h1,h2{margin:0 0 14px}.muted{color:#6a6474}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}.field{display:flex;flex-direction:column;gap:5px}.field label{font-weight:650;font-size:13px}input,select,textarea{width:100%;border:1px solid #d6cce4;border-radius:9px;padding:11px;font:inherit}.full{grid-column:1/-1}.btn{border:0;border-radius:9px;background:var(--p);color:#fff;padding:12px 18px;cursor:pointer;font-weight:700;text-decoration:none;display:inline-block}.btn-light{background:var(--light);color:var(--d)}.tag{background:var(--light);padding:5px 10px;border-radius:7px;color:var(--d)}table{border-collapse:collapse;width:100%}td,th{text-align:left;border-bottom:1px solid #eee;padding:13px 9px;vertical-align:middle}.scroll{overflow:auto}.error{color:#a61e35}.ok{color:#196d46}.actions{display:flex;flex-wrap:wrap;gap:7px;align-items:center}input[type=checkbox]{width:auto}.thumb{width:85px;height:52px;object-fit:cover;border-radius:7px}@media(max-width:680px){.grid{grid-template-columns:1fr}.full{grid-column:auto}}
</style></head><body>
<header class="top"><a href="PanelAdmin.php">← Panel de administrador</a><h1>🎟️ Administrar ofertas</h1><p>Configura los descuentos y los anuncios de la página principal.</p></header>
<main class="wrap">
<?php if($error):?><p class="error" role="alert"><?= $esc($error) ?></p><?php endif;?><?php if(isset($_GET['ok'])):?><p class="ok">Cambios guardados correctamente.</p><?php endif;?>
<section class="card"><h2><?= $edicion?'Editar promoción #'.(int)$edicion['idOferta']:'Crear promoción' ?></h2>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= $esc($csrf) ?>"><input type="hidden" name="accion" value="guardar"><input type="hidden" name="idOferta" value="<?= (int)($edicion['idOferta']??0) ?>">
<div class="grid">
<div class="field"><label>Título</label><input name="titulo" maxlength="150" required value="<?= $esc($edicion['titulo']??'') ?>" placeholder="Viaja en familia"></div>
<div class="field"><label>Tipo</label><select name="tipo" id="tipo"><option value="cantidad" <?= ($edicion['tipo']??'')==='cantidad'?'selected':'' ?>>Por cantidad de boletos</option><option value="temporal" <?= ($edicion['tipo']??'')==='temporal'?'selected':'' ?>>Por tiempo limitado</option></select></div>
<div class="field"><label>Porcentaje de descuento (%)</label><input name="porcentaje" type="number" min="0.01" max="100" step="0.01" value="<?= $esc($edicion['porcentaje']??'20') ?>" required></div>
<div class="field" id="campo-minimo"><label>Mínimo de boletos</label><input name="cantidadMinima" type="number" min="1" max="10" value="<?= $esc($edicion['cantidadMinima']??'6') ?>"></div>
<div class="field"><label>Inicio de vigencia</label><input type="datetime-local" name="fechaInicio" required value="<?= $esc(isset($edicion['fechaInicio'])?str_replace(' ','T',substr($edicion['fechaInicio'],0,16)):'') ?>"></div>
<div class="field"><label>Fin de vigencia</label><input type="datetime-local" name="fechaFin" required value="<?= $esc(isset($edicion['fechaFin'])?str_replace(' ','T',substr($edicion['fechaFin'],0,16)):'') ?>"></div>
<div class="field"><label>Aplicar a un viaje</label><select name="idViaje"><option value="0">Todos los viajes activos</option><?php foreach($viajes as $v):?><option value="<?= (int)$v['idViaje'] ?>" <?= ($edicion['idViaje']??null)==$v['idViaje']?'selected':'' ?>>#<?= (int)$v['idViaje'] ?> · <?= $esc($v['pais'].' — '.$v['ruta']) ?></option><?php endforeach;?></select></div>
<div class="field"><label>Orden en el carrusel</label><input type="number" name="ordenBanner" value="<?= (int)($edicion['ordenBanner']??0) ?>"></div>
<div class="field full"><label>Descripción pública</label><textarea name="descripcion" maxlength="500" rows="2" placeholder="20% al reservar 6 boletos o más"><?= $esc($edicion['descripcion']??'') ?></textarea></div>
<div class="field full"><label>Imagen del banner (JPG/PNG/WebP, máximo 5 MB)</label><input type="file" name="imagen" accept="image/jpeg,image/png,image/webp"><?php if(!empty($edicion['imagen'])):?><small>Imagen actual: <?= $esc($edicion['imagen']) ?></small><?php endif;?></div>
<div><label><input type="checkbox" name="destacada" <?= !empty($edicion['destacada'])?'checked':'' ?>> Mostrar en el carrusel de inicio</label></div>
<div><label><input type="checkbox" name="activa" <?= !$edicion||!empty($edicion['activa'])?'checked':'' ?>> Promoción activa</label></div>
<div class="full"><button class="btn">Guardar promoción</button> <a class="btn btn-light" href="administrar_ofertas.php">Nueva promoción</a></div>
</div></form></section>
<section class="card"><h2>Promociones registradas</h2><p class="muted">Una oferta solo se aplica mientras esté activa y dentro de su vigencia. Solo se muestra en el carrusel si tiene imagen y está destacada.</p>
<div class="scroll"><table><thead><tr><th>Imagen</th><th>Oferta</th><th>Condición</th><th>Vigencia</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($ofertas as $o):?><tr><td><?php if($o['imagen']):?><img class="thumb" src="../uploads/imagenesOFERTAS/<?= rawurlencode(basename($o['imagen'])) ?>" alt="Banner"><?php endif;?></td>
<td><strong><?= $esc($o['titulo']) ?></strong><br><small><?= $esc($o['pais']??'Todos los viajes') ?></small></td>
<td><span class="tag"><?= $esc($o['porcentaje']) ?>%</span> <?= $o['tipo']==='cantidad'?'desde '.(int)$o['cantidadMinima'].' boletos':'por fechas' ?></td>
<td><?= $esc($o['fechaInicio']) ?><br><?= $esc($o['fechaFin']) ?></td><td><?= $o['activa']?'Activa':'Inactiva' ?><?= $o['destacada']?' · Carrusel':'' ?></td>
<td><div class="actions"><a class="btn btn-light" href="?editar=<?= (int)$o['idOferta'] ?>">Editar</a><form method="post"><input type="hidden" name="csrf" value="<?= $esc($csrf) ?>"><input type="hidden" name="accion" value="estado"><input type="hidden" name="idOferta" value="<?= (int)$o['idOferta'] ?>"><input type="hidden" name="activa" value="<?= $o['activa']?0:1 ?>"><button class="btn btn-light" type="submit"><?= $o['activa']?'Desactivar':'Activar' ?></button></form></div></td></tr><?php endforeach;?>
<?php if(!$ofertas):?><tr><td colspan="6">Todavía no hay promociones registradas.</td></tr><?php endif;?></tbody></table></div></section></main>
<script>const tipo=document.getElementById('tipo'),campo=document.getElementById('campo-minimo');function cambiar(){campo.style.display=tipo.value==='cantidad'?'flex':'none';campo.querySelector('input').required=tipo.value==='cantidad';}tipo.addEventListener('change',cambiar);cambiar();</script></body></html>

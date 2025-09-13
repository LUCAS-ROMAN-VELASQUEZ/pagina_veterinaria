<?php
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

require_once __DIR__ . '/../../database/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: registrar.php'); exit;
}

// helpers
function val_str($k){ return isset($_POST[$k]) ? limpiar_input($_POST[$k]) : null; }
function val_date($k){ $v = $_POST[$k] ?? null; return ($v === '' || $v === null) ? null : $v; }

// === Recoger datos en variables (¡no expresiones en bind_param!)
$id_animal                     = isset($_POST['id_animal']) ? (int)$_POST['id_animal'] : 0;
$codigo_identificacion        = val_str('codigo_identificacion');
$nombre                       = val_str('nombre');
$sexo                         = val_str('sexo');
$especie                      = val_str('especie');
$raza                         = val_str('raza');
$color_capa                   = val_str('color_capa');
$tipo_pelo                    = val_str('tipo_pelo');
$fecha_nacimiento             = val_date('fecha_nacimiento');
$fecha_implantacion_microchip = val_date('fecha_implantacion_microchip');
$situacion                    = val_str('situacion') ?: 'NORMAL';
$num_pasaporte                = val_str('num_pasaporte');
$aptitud                      = val_str('aptitud') ?: 'CAZA';
$animal_peligroso             = val_str('animal_peligroso') ?: 'NO';
$fecha_ultima_vacunacion      = val_date('fecha_ultima_vacunacion_rabica');
$fecha_ultima_desparasit     = val_date('fecha_ultima_desparasitacion');

// este campo no lo tienes en el form; lo dejamos a NULL
$fecha_baja_registro          = null;

$direccion_animal             = val_str('direccion_animal');
$licencia_federativa          = val_str('licencia_federativa');
$observaciones                = val_str('observaciones');
$id_ganadero                  = (isset($_POST['id_ganadero']) && $_POST['id_ganadero'] !== '')
                                ? (int)$_POST['id_ganadero'] : null;

// Campos extra
$fecha_muerte_traslado        = val_date('fecha_muerte_traslado');
$causa_baja                   = val_str('causa_baja');
$centro_cria                  = val_str('centro_cria');
$centro_adiestramiento        = val_str('centro_adiestramiento');
$loe                          = val_str('loe');
$ultima_revision_anual        = val_date('ultima_revision_anual');
$esterilizado                 = val_str('esterilizado') ?: 'NO';
$fecha_esterilizacion         = val_date('fecha_esterilizacion');

// === INSERT ===
// Nota: fecha_alta_registro -> NOW(), ultimo_movimiento -> NULL
$sql = "INSERT INTO animal (
  id_animal, codigo_identificacion, nombre, sexo, especie, raza, color_capa, tipo_pelo,
  fecha_nacimiento, fecha_implantacion_microchip, situacion, num_pasaporte, aptitud,
  animal_peligroso, fecha_ultima_vacunacion_rabica, fecha_ultima_desparasitacion,
  fecha_alta_registro, fecha_baja_registro, ultimo_movimiento, direccion_animal,
  licencia_federativa, observaciones, id_ganadero,
  fecha_muerte_traslado, causa_baja, centro_cria, centro_adiestramiento, loe,
  ultima_revision_anual, esterilizado, fecha_esterilizacion
) VALUES (
  ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, NULL, ?, ?, ?, ?,
  ?, ?, ?, ?, ?, ?, ?, ?
)";

$stmt = $conexion->prepare($sql);

// 29 parámetros: 2 enteros (id_animal, id_ganadero) y el resto strings/fechas
// types: 'i' + 19 's' + 'i' + 8 's' = 29
$stmt->bind_param(
  "isssssssssssssssssssissssssss",
  $id_animal,
  $codigo_identificacion,
  $nombre,
  $sexo,
  $especie,
  $raza,
  $color_capa,
  $tipo_pelo,
  $fecha_nacimiento,
  $fecha_implantacion_microchip,
  $situacion,
  $num_pasaporte,
  $aptitud,
  $animal_peligroso,
  $fecha_ultima_vacunacion,
  $fecha_ultima_desparasit,
  $fecha_baja_registro,
  $direccion_animal,
  $licencia_federativa,
  $observaciones,
  $id_ganadero,
  $fecha_muerte_traslado,
  $causa_baja,
  $centro_cria,
  $centro_adiestramiento,
  $loe,
  $ultima_revision_anual,
  $esterilizado,
  $fecha_esterilizacion
);

try {
  if ($stmt->execute()) {
    header("Location: listar.php?exito=1"); exit;
  } else {
    throw new Exception($stmt->error);
  }
} catch (mysqli_sql_exception $e) {
  if ($e->getCode() == 1062) { // duplicado
    header("Location: registrar.php?error=duplicado"); exit;
  }
  die("Error al guardar: " . $e->getMessage());
} catch (Exception $e) {
  die("Error al guardar: " . $e->getMessage());
} finally {
  $stmt->close();
  $conexion->close();
}

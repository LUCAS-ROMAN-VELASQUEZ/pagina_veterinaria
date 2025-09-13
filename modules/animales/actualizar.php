<?php
require_once '../../database/conexion.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  function n($v){ return $v === '' ? null : $v; }

  $sql = "UPDATE animal SET
      codigo_identificacion=?,
      nombre=?,
      sexo=?,
      especie=?,
      raza=?,
      color_capa=?,
      tipo_pelo=?,
      fecha_nacimiento=?,
      fecha_implantacion_microchip=?,
      situacion=?,
      num_pasaporte=?,
      aptitud=?,
      animal_peligroso=?,
      fecha_ultima_vacunacion_rabica=?,
      fecha_ultima_desparasitacion=?,
      fecha_baja_registro=?,
      direccion_animal=?,
      licencia_federativa=?,
      observaciones=?,
      id_ganadero=?,
      fecha_muerte_traslado=?,
      causa_baja=?,
      centro_cria=?,
      centro_adiestramiento=?,
      loe=?,
      ultima_revision_anual=?,
      esterilizado=?,
      fecha_esterilizacion=?
    WHERE id_animal=?";

  $stmt = $conexion->prepare($sql);
  $id_gan = ($_POST['id_ganadero']===''? null : (int)$_POST['id_ganadero']);
  $id_animal = (int)$_POST['id_animal'];

  $stmt->bind_param(
    "ssssssssssssssssssisssssssssi",
    $_POST['codigo_identificacion'],
    $_POST['nombre'],
    $_POST['sexo'],
    $_POST['especie'],
    n($_POST['raza']),
    n($_POST['color_capa']),
    n($_POST['tipo_pelo']),
    $_POST['fecha_nacimiento'],
    $_POST['fecha_implantacion_microchip'],
    n($_POST['situacion']),
    n($_POST['num_pasaporte']),
    n($_POST['aptitud']),
    $_POST['animal_peligroso'],
    n($_POST['fecha_ultima_vacunacion_rabica']),
    n($_POST['fecha_ultima_desparasitacion']),
    n($_POST['fecha_baja_registro']),
    n($_POST['direccion_animal']),
    n($_POST['licencia_federativa']),
    n($_POST['observaciones']),
    $id_gan,
    n($_POST['fecha_muerte_traslado']),
    n($_POST['causa_baja']),
    n($_POST['centro_cria']),
    n($_POST['centro_adiestramiento']),
    n($_POST['loe']),
    n($_POST['ultima_revision_anual']),
    n($_POST['esterilizado']),
    n($_POST['fecha_esterilizacion']),
    $id_animal
  );

  if ($stmt->execute()) {
    header("Location: listar.php?exito_editar=1"); exit;
  } else {
    die("Error al actualizar: ".$stmt->error);
  }
}
$conexion->close();

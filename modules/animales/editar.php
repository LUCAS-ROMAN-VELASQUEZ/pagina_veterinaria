<?php
require_once '../../database/conexion.php';
include '../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header("Location: listar.php?error=id_invalido"); exit;
}
$id = (int)$_GET['id'];

$stmt = $conexion->prepare("SELECT * FROM animal WHERE id_animal=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$animal = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$animal){ header("Location: listar.php?error=no_encontrado"); exit; }

$ganaderos = $conexion->query("SELECT id, nombre FROM ganaderos ORDER BY nombre ASC");
?>

<div class="container mt-4">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h3><i class="fas fa-edit me-2"></i> Editar Animal</h3>
    </div>

    <div class="card-body">
      <form action="actualizar.php" method="POST">
        <input type="hidden" name="id_animal" value="<?= $animal['id_animal'] ?>">

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Código Identificación *</label>
            <input type="text" name="codigo_identificacion" class="form-control" value="<?= htmlspecialchars($animal['codigo_identificacion']) ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($animal['nombre']) ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Sexo *</label>
            <select name="sexo" class="form-select" required>
              <option value="HEMBRA" <?= $animal['sexo']=='HEMBRA'?'selected':''; ?>>Hembra</option>
              <option value="MACHO" <?= $animal['sexo']=='MACHO'?'selected':''; ?>>Macho</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Especie *</label>
            <input type="text" name="especie" class="form-control" value="<?= htmlspecialchars($animal['especie']) ?>" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Raza</label>
            <input type="text" name="raza" class="form-control" value="<?= htmlspecialchars($animal['raza']) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Color/Capa</label>
            <input type="text" name="color_capa" class="form-control" value="<?= htmlspecialchars($animal['color_capa']) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Tipo de Pelo</label>
            <input type="text" name="tipo_pelo" class="form-control" value="<?= htmlspecialchars($animal['tipo_pelo']) ?>">
          </div>

          <div class="col-md-3">
            <label class="form-label">Fecha Nacimiento *</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="<?= $animal['fecha_nacimiento'] ?>" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha Implantación Microchip *</label>
            <input type="date" name="fecha_implantacion_microchip" class="form-control" value="<?= $animal['fecha_implantacion_microchip'] ?>" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Situación</label>
            <input type="text" name="situacion" class="form-control" value="<?= htmlspecialchars($animal['situacion']) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Nº Pasaporte</label>
            <input type="text" name="num_pasaporte" class="form-control" value="<?= htmlspecialchars($animal['num_pasaporte']) ?>">
          </div>

          <div class="col-md-3">
            <label class="form-label">Aptitud</label>
            <input type="text" name="aptitud" class="form-control" value="<?= htmlspecialchars($animal['aptitud']) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Peligroso</label>
            <select name="animal_peligroso" class="form-select">
              <option value="NO" <?= $animal['animal_peligroso']=='NO'?'selected':''; ?>>NO</option>
              <option value="SI" <?= $animal['animal_peligroso']=='SI'?'selected':''; ?>>SI</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Últ. Vacunación Rabia</label>
            <input type="date" name="fecha_ultima_vacunacion_rabica" class="form-control" value="<?= $animal['fecha_ultima_vacunacion_rabica'] ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Últ. Desparasitación</label>
            <input type="date" name="fecha_ultima_desparasitacion" class="form-control" value="<?= $animal['fecha_ultima_desparasitacion'] ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Dirección del Animal</label>
            <input type="text" name="direccion_animal" class="form-control" value="<?= htmlspecialchars($animal['direccion_animal']) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Licencia Federativa</label>
            <input type="text" name="licencia_federativa" class="form-control" value="<?= htmlspecialchars($animal['licencia_federativa']) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Ganadero</label>
            <select name="id_ganadero" class="form-select">
              <option value="">-- Sin Ganadero --</option>
              <?php while($g=$ganaderos->fetch_assoc()): ?>
                <option value="<?= $g['id'] ?>" <?= $animal['id_ganadero']==$g['id']?'selected':''; ?>><?= htmlspecialchars($g['nombre']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-12"><hr></div>

          <div class="col-md-3">
            <label class="form-label">LOE</label>
            <input type="text" name="loe" class="form-control" value="<?= htmlspecialchars($animal['loe']) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Centro de Cría</label>
            <input type="text" name="centro_cria" class="form-control" value="<?= htmlspecialchars($animal['centro_cria']) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Centro Adiestramiento</label>
            <input type="text" name="centro_adiestramiento" class="form-control" value="<?= htmlspecialchars($animal['centro_adiestramiento']) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Últ. Revisión Anual</label>
            <input type="date" name="ultima_revision_anual" class="form-control" value="<?= $animal['ultima_revision_anual'] ?>">
          </div>

          <div class="col-md-3">
            <label class="form-label">Esterilizado</label>
            <select name="esterilizado" class="form-select">
              <option value="NO" <?= $animal['esterilizado']=='NO'?'selected':''; ?>>NO</option>
              <option value="SI" <?= $animal['esterilizado']=='SI'?'selected':''; ?>>SI</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha Esterilización</label>
            <input type="date" name="fecha_esterilizacion" class="form-control" value="<?= $animal['fecha_esterilizacion'] ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha Muerte/Traslado</label>
            <input type="date" name="fecha_muerte_traslado" class="form-control" value="<?= $animal['fecha_muerte_traslado'] ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Causa Baja</label>
            <input type="text" name="causa_baja" class="form-control" value="<?= htmlspecialchars($animal['causa_baja']) ?>">
          </div>

          <div class="col-12">
            <label class="form-label">Observaciones</label>
            <textarea name="observaciones" rows="2" class="form-control"><?= htmlspecialchars($animal['observaciones']) ?></textarea>
          </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
          <a href="listar.php" class="btn btn-secondary">Cancelar</a>
          <button class="btn btn-primary">Guardar Cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

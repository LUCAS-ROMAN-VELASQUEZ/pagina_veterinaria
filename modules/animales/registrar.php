<?php
require_once '../../database/conexion.php';
include '../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);
$ganaderos = $conexion->query("SELECT id, nombre FROM ganaderos ORDER BY nombre ASC");
?>

<div class="container mt-4">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h3><i class="fas fa-paw me-2"></i> Registrar Nuevo Animal</h3>
    </div>

    <div class="card-body">
      <form action="guardar.php" method="POST">

        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">ID Animal *</label>
            <input type="number" name="id_animal" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Código Identificación *</label>
            <input type="text" name="codigo_identificacion" class="form-control" required>
          </div>
          <div class="col-md-5">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" required>
          </div>

          <div class="col-md-3">
            <label class="form-label">Sexo *</label>
            <select name="sexo" class="form-select" required>
              <option value="HEMBRA">Hembra</option>
              <option value="MACHO">Macho</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Especie *</label>
            <input type="text" name="especie" value="CANINA" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Raza</label>
            <input type="text" name="raza" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Color/Capa</label>
            <input type="text" name="color_capa" class="form-control">
          </div>

          <div class="col-md-3">
            <label class="form-label">Tipo de Pelo</label>
            <input type="text" name="tipo_pelo" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha Nacimiento *</label>
            <input type="date" name="fecha_nacimiento" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha Implantación Microchip *</label>
            <input type="date" name="fecha_implantacion_microchip" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Situación</label>
            <input type="text" name="situacion" value="NORMAL" class="form-control">
          </div>

          <div class="col-md-3">
            <label class="form-label">Nº Pasaporte</label>
            <input type="text" name="num_pasaporte" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Aptitud</label>
            <select name="aptitud" class="form-select">
              <option value="CAZA">Caza</option>
              <option value="COMPAÑIA">Compañía</option>
              <option value="TRABAJO">Trabajo</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Animal Peligroso</label>
            <select name="animal_peligroso" class="form-select">
              <option value="NO">NO</option>
              <option value="SI">SI</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Licencia Federativa</label>
            <input type="text" name="licencia_federativa" class="form-control">
          </div>

          <div class="col-md-3">
            <label class="form-label">Última Vacunación Rabia</label>
            <input type="date" name="fecha_ultima_vacunacion_rabica" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Última Desparasitación</label>
            <input type="date" name="fecha_ultima_desparasitacion" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Dirección del Animal</label>
            <input type="text" name="direccion_animal" class="form-control" placeholder="(si es distinta a la del propietario)">
          </div>

          <div class="col-md-4">
            <label class="form-label">Ganadero Asociado</label>
            <select name="id_ganadero" class="form-select">
              <option value="">-- Sin Ganadero --</option>
              <?php while($g = $ganaderos->fetch_assoc()): ?>
                <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['nombre']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <!-- Campos SIACYL extra -->
          <div class="col-12"><hr></div>

          <div class="col-md-3">
            <label class="form-label">LOE</label>
            <input type="text" name="loe" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Centro de Cría</label>
            <input type="text" name="centro_cria" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Centro de Adiestramiento</label>
            <input type="text" name="centro_adiestramiento" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Última Revisión Anual</label>
            <input type="date" name="ultima_revision_anual" class="form-control">
          </div>

          <div class="col-md-3">
            <label class="form-label">Esterilizado</label>
            <select name="esterilizado" class="form-select">
              <option value="NO">NO</option>
              <option value="SI">SI</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha Esterilización</label>
            <input type="date" name="fecha_esterilizacion" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha Muerte/Traslado</label>
            <input type="date" name="fecha_muerte_traslado" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Causa Baja</label>
            <input type="text" name="causa_baja" class="form-control">
          </div>

          <div class="col-12">
            <label class="form-label">Observaciones</label>
            <textarea name="observaciones" rows="2" class="form-control"></textarea>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <a href="listar.php" class="btn btn-secondary me-2"><i class="fas fa-times"></i> Cancelar</a>
          <button class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

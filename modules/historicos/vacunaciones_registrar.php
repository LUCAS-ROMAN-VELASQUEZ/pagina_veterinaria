<?php
require_once '../../database/conexion.php';
include '../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

$id_animal = isset($_GET['id_animal']) ? (int)$_GET['id_animal'] : 0;
?>

<div class="container mt-4">
  <div class="card">
    <div class="card-header bg-success text-white">
      <h4><i class="fas fa-syringe me-2"></i>Registrar Vacunación Antirrábica</h4>
    </div>
    <div class="card-body">
      <form action="vacunaciones_guardar.php" method="POST">
        <input type="hidden" name="id_animal" value="<?= $id_animal ?>">

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Fecha Vacunación *</label>
            <input type="date" name="fecha_vacunacion" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Fecha Registro</label>
            <input type="date" name="fecha_registro" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Pasaporte/Doc</label>
            <input type="text" name="pasaporte_doc" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Producto / Marca / Lote</label>
            <input type="text" name="producto_marca_lote" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Nº Colegiado Veterinario</label>
            <input type="text" name="numero_colegiado_veterinario" class="form-control">
          </div>

          <div class="col-12">
            <label class="form-label">Observaciones</label>
            <textarea name="observaciones" rows="2" class="form-control"></textarea>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-3">
          <a href="../animales/listar.php" class="btn btn-secondary me-2">Volver</a>
          <button class="btn btn-success">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

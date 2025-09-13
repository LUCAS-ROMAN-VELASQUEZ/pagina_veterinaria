<?php
require_once '../../database/conexion.php';
include '../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

$id_animal = (int)($_GET['id_animal'] ?? 0);
$animal = $conexion->query("SELECT nombre FROM animal WHERE id_animal=$id_animal")->fetch_assoc();
$rows = $conexion->query("SELECT * FROM vacunaciones_rabicas WHERE id_animal=$id_animal ORDER BY fecha_vacunacion DESC");
?>

<div class="container mt-4">
  <div class="card">
    <div class="card-header bg-dark text-white d-flex justify-content-between">
      <span><i class="fas fa-syringe me-2"></i> Vacunaciones – <?= htmlspecialchars($animal['nombre'] ?? '') ?></span>
      <a class="btn btn-success btn-sm" href="vacunaciones_registrar.php?id_animal=<?= $id_animal ?>">
        <i class="fas fa-plus"></i> Añadir
      </a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Fecha</th><th>Registro</th><th>Pasaporte/Doc</th><th>Producto/Marca/Lote</th><th>Colegiado</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($rows->num_rows): while($v=$rows->fetch_assoc()): ?>
            <tr>
              <td><?= $v['fecha_vacunacion'] ?></td>
              <td><?= $v['fecha_registro'] ?></td>
              <td><?= htmlspecialchars($v['pasaporte_doc']) ?></td>
              <td><?= htmlspecialchars($v['producto_marca_lote']) ?></td>
              <td><?= htmlspecialchars($v['numero_colegiado_veterinario']) ?></td>
            </tr>
          <?php endwhile; else: ?>
            <tr><td colspan="5" class="text-center text-muted py-4">Sin registros</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
      <a href="../animales/listar.php" class="btn btn-secondary">Volver</a>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>

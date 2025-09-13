<?php
require_once '../../database/conexion.php';
include '../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);
$id_animal = (int)($_GET['id_animal'] ?? 0);
$animal = $conexion->query("SELECT nombre FROM animal WHERE id_animal=$id_animal")->fetch_assoc();
$rows = $conexion->query("SELECT * FROM desparasitaciones WHERE id_animal=$id_animal ORDER BY fecha_desparasitacion DESC");
?>
<div class="container mt-4">
  <div class="card">
    <div class="card-header bg-dark text-white d-flex justify-content-between">
      <span><i class="fas fa-bug me-2"></i> Desparasitaciones – <?= htmlspecialchars($animal['nombre'] ?? '') ?></span>
      <a class="btn btn-warning btn-sm" href="desparasitaciones_registrar.php?id_animal=<?= $id_animal ?>">
        <i class="fas fa-plus"></i> Añadir
      </a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr><th>Fecha</th><th>Registro</th><th>Producto</th><th>Colegiado</th></tr>
          </thead>
          <tbody>
          <?php if ($rows->num_rows): while($d=$rows->fetch_assoc()): ?>
            <tr>
              <td><?= $d['fecha_desparasitacion'] ?></td>
              <td><?= $d['fecha_registro'] ?></td>
              <td><?= htmlspecialchars($d['producto']) ?></td>
              <td><?= htmlspecialchars($d['numero_colegiado_veterinario']) ?></td>
            </tr>
          <?php endwhile; else: ?>
            <tr><td colspan="4" class="text-center text-muted py-4">Sin registros</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
      <a href="../animales/listar.php" class="btn btn-secondary">Volver</a>
    </div>
  </div>
</div>
<?php include '../../includes/footer.php'; ?>

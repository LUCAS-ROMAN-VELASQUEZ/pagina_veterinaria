<?php
require_once '../../database/conexion.php';
include '../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

/* URL del panel según rol */
$panelUrl = '../../panel/' . (
  (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'gestor')
    ? 'gestor.php'
    : 'veterinario.php'
);

// Recibir búsqueda
$busqueda = isset($_GET['busqueda']) ? limpiar_input($_GET['busqueda']) : '';

// Consulta con búsqueda por nombre o mote
$sql = "SELECT * FROM ganaderos WHERE 1=1";
if (!empty($busqueda)) {
    $sql .= " AND (nombre LIKE '%$busqueda%' OR mote LIKE '%$busqueda%')";
}
$sql .= " ORDER BY nombre ASC";
$resultado = $conexion->query($sql);
?>

<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
      <h3 class="mb-0"><i class="fas fa-users me-2"></i>Listado de Ganaderos</h3>
      <div class="d-flex gap-2">
        <a href="<?= htmlspecialchars($panelUrl) ?>" class="btn btn-outline-light btn-sm">
          <i class="fas fa-home me-1"></i> Volver al panel
        </a>
        <a href="registrar.php" class="btn btn-success btn-sm">
          <i class="fas fa-plus me-1"></i> Nuevo Ganadero
        </a>
      </div>
    </div>
    
    <div class="card-body">
      <!-- Barra de búsqueda -->
      <div class="row mb-4">
        <div class="col-md-6">
          <form class="search-form" method="GET">
            <div class="input-group">
              <input type="text" class="form-control" placeholder="Buscar por nombre o mote..." name="busqueda" value="<?= htmlspecialchars($busqueda) ?>">
              <button class="btn btn-outline-secondary" type="submit">
                <i class="fas fa-search"></i>
              </button>
            </div>
          </form>
        </div>
        <div class="col-md-6 text-end">
          <span class="badge bg-info text-dark">
            Total registros: <?= $resultado->num_rows ?>
          </span>
        </div>
      </div>

      <!-- Tabla de resultados -->
      <div class="table-responsive">
        <table class="table table-hover table-striped">
          <thead class="table-dark">
            <tr>
              <th width="120">N° Explotación</th>
              <th>Nombre</th>
              <th>Mote</th>
              <th>CIF/NIF</th>
              <th>Localidad</th>
              <th>Contacto</th>
              <th width="150">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($resultado->num_rows > 0): ?>
              <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr class="align-middle">
                  <td>
                    <span class="badge bg-primary"><?= htmlspecialchars($fila['numero_explotacion']) ?></span>
                  </td>
                  <td><?= htmlspecialchars($fila['nombre']) ?></td>
                  <td><?= htmlspecialchars($fila['mote']) ?></td>
                  <td><?= htmlspecialchars($fila['cif_nif']) ?></td>
                  <td>
                    <small class="text-muted d-block"><?= htmlspecialchars($fila['localidad']) ?></small>
                    <span class="badge bg-light text-dark"><?= htmlspecialchars($fila['provincia']) ?></span>
                  </td>
                  <td>
                    <?php if (!empty($fila['telefono'])): ?>
                      <a href="tel:<?= htmlspecialchars($fila['telefono']) ?>" class="text-decoration-none" data-bs-toggle="tooltip" title="Llamar">
                        <i class="fas fa-phone me-1 text-success"></i> <?= htmlspecialchars($fila['telefono']) ?>
                      </a>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="d-flex gap-2">
                      <a href="editar.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-warning action-btn" data-bs-toggle="tooltip" title="Editar">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="eliminar.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-danger action-btn" data-bs-toggle="tooltip" title="Eliminar" onclick="return confirm('¿Confirmas eliminar este ganadero?')">
                        <i class="fas fa-trash-alt"></i>
                      </a>
                      <a href="detalles.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-info action-btn" data-bs-toggle="tooltip" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-4 text-muted">
                  <i class="fas fa-database fa-2x mb-3"></i><br>
                  No se encontraron ganaderos registrados
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Paginación (opcional) -->
      <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
          <li class="page-item disabled">
            <a class="page-link" href="#" tabindex="-1">Anterior</a>
          </li>
          <li class="page-item active"><a class="page-link" href="#">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
          <li class="page-item">
            <a class="page-link" href="#">Siguiente</a>
          </li>
        </ul>
      </nav>
    </div>

    <!-- Pie de tarjeta -->
    <div class="card-footer text-muted small">
      <div class="d-flex justify-content-between">
        <div>
          <i class="fas fa-sync-alt me-1"></i> Actualizado: <?= date('d/m/Y H:i') ?>
        </div>
        <div>
          <i class="fas fa-file-export me-1"></i> 
          <a href="exportar.php" class="text-decoration-none">Exportar a Excel</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php 
$conexion->close();
include '../../includes/footer.php'; 
?>

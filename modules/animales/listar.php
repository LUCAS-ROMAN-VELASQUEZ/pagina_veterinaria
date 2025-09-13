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

/* ==== Parámetros de filtro/búsqueda ==== */
$busqueda        = isset($_GET['busqueda']) ? limpiar_input($_GET['busqueda']) : '';
$filtro_ganadero = (isset($_GET['ganadero']) && is_numeric($_GET['ganadero'])) ? (int)$_GET['ganadero'] : null;
$filtro_especie  = isset($_GET['especie']) ? limpiar_input($_GET['especie']) : '';

/* ==== Construcción de consulta ==== */
$condiciones = " WHERE 1=1 ";
if ($filtro_ganadero)  { $condiciones .= " AND a.id_ganadero = {$filtro_ganadero} "; }
if ($filtro_especie !== '') { $condiciones .= " AND a.especie = '{$filtro_especie}' "; }
if ($busqueda !== '')  { $condiciones .= " AND (a.nombre LIKE '%{$busqueda}%' OR a.codigo_identificacion LIKE '%{$busqueda}%') "; }

$sql = "SELECT
          a.id_animal,
          a.nombre,
          a.especie,
          a.raza,
          a.sexo,
          a.codigo_identificacion,
          a.fecha_nacimiento,
          DATE_FORMAT(a.fecha_nacimiento, '%d/%m/%Y') AS fecha_nacimiento_formateada,
          TIMESTAMPDIFF(YEAR, a.fecha_nacimiento, CURDATE()) AS edad_anios,
          MOD(TIMESTAMPDIFF(MONTH, a.fecha_nacimiento, CURDATE()), 12) AS edad_meses,
          g.nombre AS nombre_ganadero
        FROM animal a
        LEFT JOIN ganaderos g ON a.id_ganadero = g.id
        $condiciones
        ORDER BY a.fecha_alta_registro DESC";

$resultado = $conexion->query($sql);
if (!$resultado) { die("Error en la consulta: " . $conexion->error); }

/* ==== Ganaderos para el filtro ==== */
$ganaderos = $conexion->query("SELECT id, nombre FROM ganaderos ORDER BY nombre ASC");
?>

<div class="container mt-4">
  <div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
      <h3 class="mb-0"><i class="fas fa-list me-2"></i>Listado de Animales</h3>
      <div class="d-flex gap-2">
        <a href="<?= htmlspecialchars($panelUrl) ?>" class="btn btn-outline-light btn-sm">
          <i class="fas fa-home me-1"></i> Volver al panel
        </a>
        <a href="registrar.php" class="btn btn-success btn-sm">
          <i class="fas fa-plus me-1"></i> Nuevo Animal
        </a>
      </div>
    </div>

    <div class="card-body">
      <!-- Alertas de acciones -->
      <?php if (isset($_GET['exito'])): ?>
        <div class="alert alert-success">Animal registrado correctamente.</div>
      <?php elseif (isset($_GET['exito_editar'])): ?>
        <div class="alert alert-success">Animal actualizado correctamente.</div>
      <?php elseif (isset($_GET['exito_eliminar'])): ?>
        <div class="alert alert-success">Animal eliminado correctamente.</div>
      <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger">Ocurrió un error: <?= htmlspecialchars($_GET['error']) ?></div>
      <?php endif; ?>

      <!-- Filtros y búsqueda -->
      <form method="GET" class="row g-3 mb-4">
        <div class="col-lg-4">
          <label class="form-label">Buscar</label>
          <div class="input-group">
            <input type="text" class="form-control" name="busqueda"
                   placeholder="Nombre o Microchip..." value="<?= htmlspecialchars($busqueda) ?>">
            <button class="btn btn-outline-secondary" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>

        <div class="col-lg-4">
          <label class="form-label">Ganadero</label>
          <select name="ganadero" class="form-select">
            <option value="">Todos</option>
            <?php while($g = $ganaderos->fetch_assoc()): ?>
              <option value="<?= $g['id'] ?>" <?= $filtro_ganadero==$g['id']?'selected':''; ?>>
                <?= htmlspecialchars($g['nombre']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-lg-2">
          <label class="form-label">Especie</label>
          <select name="especie" class="form-select">
            <option value="">Todas</option>
            <option value="CANINA" <?= $filtro_especie=='CANINA'?'selected':''; ?>>Canina</option>
            <option value="FELINA" <?= $filtro_especie=='FELINA'?'selected':''; ?>>Felina</option>
          </select>
        </div>

        <div class="col-lg-2 d-flex align-items-end">
          <div class="w-100 d-flex gap-2">
            <button class="btn btn-primary w-100" type="submit">
              <i class="fas fa-filter me-1"></i> Filtrar
            </button>
            <a href="listar.php" class="btn btn-secondary" title="Quitar filtros">
              <i class="fas fa-sync-alt"></i>
            </a>
          </div>
        </div>
      </form>

      <div class="d-flex justify-content-end mb-2">
        <span class="badge bg-info text-dark">Total registros: <?= $resultado->num_rows ?></span>
      </div>

      <!-- Tabla -->
      <div class="table-responsive">
        <table class="table table-hover table-striped align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Especie / Raza</th>
              <th>Sexo</th>
              <th>Ganadero</th>
              <th>Microchip</th>
              <th>Nacimiento</th>
              <th>Edad</th>
              <th width="280">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($resultado->num_rows > 0): ?>
              <?php while($row = $resultado->fetch_assoc()): ?>
                <tr>
                  <td><span class="badge bg-primary"><?= $row['id_animal'] ?></span></td>
                  <td><strong><?= htmlspecialchars($row['nombre']) ?></strong></td>
                  <td>
                    <?= htmlspecialchars($row['especie']) ?>
                    <?php if(!empty($row['raza'])): ?>
                      <br><small class="text-muted"><?= htmlspecialchars($row['raza']) ?></small>
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars($row['sexo']) ?></td>
                  <td><?= $row['nombre_ganadero'] ? htmlspecialchars($row['nombre_ganadero']) : '--' ?></td>
                  <td><?= htmlspecialchars($row['codigo_identificacion']) ?></td>
                  <td><?= $row['fecha_nacimiento_formateada'] ?></td>
                  <td>
                    <?php
                      $anios = (int)$row['edad_anios'];
                      $meses = (int)$row['edad_meses'];
                      echo $anios.'a '.$meses.'m';
                    ?>
                  </td>
                  <td>
                    <div class="d-flex flex-wrap gap-2">
                      <a class="btn btn-info btn-sm action-btn"
                         href="detalles.php?id=<?= $row['id_animal'] ?>"
                         data-bs-toggle="tooltip" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                      </a>
                      <a class="btn btn-success btn-sm action-btn"
                         href="../historicos/vacunaciones_listar.php?id_animal=<?= $row['id_animal'] ?>"
                         data-bs-toggle="tooltip" title="Vacunas">
                        <i class="fas fa-syringe"></i>
                      </a>
                      <a class="btn btn-warning btn-sm action-btn"
                         href="../historicos/desparasitaciones_listar.php?id_animal=<?= $row['id_animal'] ?>"
                         data-bs-toggle="tooltip" title="Desparasitaciones">
                        <i class="fas fa-bug"></i>
                      </a>
                      <a class="btn btn-warning btn-sm action-btn" href="editar.php?id=<?= $row['id_animal'] ?>"
                         data-bs-toggle="tooltip" title="Editar">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a class="btn btn-danger btn-sm action-btn"
                         href="eliminar.php?id=<?= $row['id_animal'] ?>"
                         onclick="return confirm('¿Eliminar este animal?');"
                         data-bs-toggle="tooltip" title="Eliminar">
                        <i class="fas fa-trash-alt"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="9" class="text-center py-5">
                  <div class="mb-3 text-muted">
                    <i class="fas fa-database fa-2x mb-2"></i><br>
                    No se encontraron animales con los filtros aplicados.
                  </div>
                  <a href="registrar.php" class="btn btn-success">
                    <i class="fas fa-plus me-1"></i> Registrar el primer animal
                  </a>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card-footer text-muted small">
      <div class="d-flex justify-content-between">
        <div><i class="fas fa-sync-alt me-1"></i> Actualizado: <?= date('d/m/Y H:i') ?></div>
        <div><i class="fas fa-file-export me-1"></i></div>
      </div>
    </div>
  </div>
</div>

<?php
$conexion->close();
include '../../includes/footer.php';

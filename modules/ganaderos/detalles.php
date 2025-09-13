<?php
// modules/ganaderos/detalles.php
require_once __DIR__ . '/../../includes/auth.php';
require_login();                 // requiere sesión
require_once __DIR__ . '/../../database/conexion.php';
include __DIR__ . '/../../includes/header.php';

// 1) Validar ID
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
  header('Location: listar.php?error=id_invalido'); exit;
}
$id = (int)$_GET['id'];

// 2) Obtener ganadero
$stmt = $conexion->prepare("SELECT * FROM ganaderos WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$ganadero = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ganadero) {
  header('Location: listar.php?error=ganadero_no_encontrado'); exit;
}

// 3) Especies del ganadero (si usas la tabla especies)
$especies = $conexion->prepare("SELECT descripcion, numero_animales FROM especies WHERE ganadero_id = ? ORDER BY descripcion");
$especies->bind_param("i", $id);
$especies->execute();
$rs_especies = $especies->get_result();

// 4) Animales asociados
$animales_stmt = $conexion->prepare("
  SELECT id_animal, nombre, especie, raza, codigo_identificacion, sexo, DATE_FORMAT(fecha_nacimiento,'%d/%m/%Y') nac
  FROM animal WHERE id_ganadero = ? ORDER BY nombre ASC
");
$animales_stmt->bind_param("i", $id);
$animales_stmt->execute();
$rs_animales = $animales_stmt->get_result();
$animales_total = $rs_animales->num_rows;
?>
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"><i class="fas fa-user-cowboy me-2"></i>Detalles del Ganadero</h3>
    <div class="d-flex gap-2">
      <a href="editar.php?id=<?= $ganadero['id'] ?>" class="btn btn-warning"><i class="fas fa-edit me-1"></i>Editar</a>
      <a href="eliminar.php?id=<?= $ganadero['id'] ?>" class="btn btn-danger"
         onclick="return confirm('¿Seguro que deseas eliminar este ganadero?');">
         <i class="fas fa-trash-alt me-1"></i>Eliminar
      </a>
      <a href="listar.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Volver</a>
    </div>
  </div>

  <!-- FICHA PRINCIPAL -->
  <div class="card ganadero-card mb-4">
    <div class="card-header">
      <div class="d-flex justify-content-between align-items-center">
        <div class="fw-bold">
          <?= htmlspecialchars($ganadero['nombre']) ?>
          <?php if (!empty($ganadero['mote'])): ?>
            <span class="badge bg-info text-dark ms-2">Mote: <?= htmlspecialchars($ganadero['mote']) ?></span>
          <?php endif; ?>
        </div>
        <?php if (!empty($ganadero['numero_explotacion'])): ?>
          <span class="badge bg-primary">Nº Explotación: <?= htmlspecialchars($ganadero['numero_explotacion']) ?></span>
        <?php endif; ?>
      </div>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <h6 class="text-uppercase text-muted">Identificación</h6>
          <ul class="list-unstyled mb-0">
            <li><strong>CIF/NIF:</strong> <?= htmlspecialchars($ganadero['cif_nif']) ?></li>
            <li><strong>Veterinario:</strong> <?= htmlspecialchars($ganadero['veterinario']) ?></li>
            <li><strong>Entidad / Delegación:</strong>
              <?= htmlspecialchars($ganadero['entidad']) ?><?= $ganadero['delegacion'] ? ' · '.htmlspecialchars($ganadero['delegacion']) : '' ?>
            </li>
          </ul>
        </div>
        <div class="col-md-6">
          <h6 class="text-uppercase text-muted">Contacto</h6>
          <ul class="list-unstyled mb-0">
            <li><strong>Teléfono:</strong>
              <?php if (!empty($ganadero['telefono'])): ?>
                <a href="tel:<?= htmlspecialchars($ganadero['telefono']) ?>"><?= htmlspecialchars($ganadero['telefono']) ?></a>
              <?php else: ?>—<?php endif; ?>
            </li>
            <li><strong>Móvil:</strong>
              <?php if (!empty($ganadero['movil'])): ?>
                <a href="tel:<?= htmlspecialchars($ganadero['movil']) ?>"><?= htmlspecialchars($ganadero['movil']) ?></a>
              <?php else: ?>—<?php endif; ?>
            </li>
            <li><strong>Email:</strong>
              <?php if (!empty($ganadero['email'])): ?>
                <a href="mailto:<?= htmlspecialchars($ganadero['email']) ?>"><?= htmlspecialchars($ganadero['email']) ?></a>
              <?php else: ?>—<?php endif; ?>
            </li>
            <li><strong>Email Recetas:</strong> <?= htmlspecialchars($ganadero['email_receta'] ?: '—') ?></li>
          </ul>
        </div>
        <div class="col-12">
          <h6 class="text-uppercase text-muted">Dirección</h6>
          <div>
            <?= htmlspecialchars($ganadero['direccion'] ?: '—') ?><br>
            <?= htmlspecialchars($ganadero['codigo_postal'] ?: '') ?>
            <?= htmlspecialchars($ganadero['localidad'] ?: '') ?>
            <?= $ganadero['provincia'] ? ' ('.htmlspecialchars($ganadero['provincia']).')' : '' ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ESPECIES (si existe info) -->
  <div class="card mb-4">
    <div class="card-header"><strong><i class="fas fa-list-ul me-2"></i>Especies declaradas</strong></div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0 table-striped">
          <thead class="table-light">
            <tr><th>Descripción</th><th style="width:160px">Nº Animales</th></tr>
          </thead>
          <tbody>
          <?php if ($rs_especies && $rs_especies->num_rows): ?>
            <?php while ($e = $rs_especies->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($e['descripcion']) ?></td>
                <td><span class="badge bg-primary"><?= (int)$e['numero_animales'] ?></span></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="2" class="text-center text-muted py-3">Sin especies registradas</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ANIMALES DEL GANADERO -->
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <strong><i class="fas fa-paw me-2"></i>Animales del ganadero</strong>
      <span class="badge bg-info text-dark">Total: <?= $animales_total ?></span>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-dark">
            <tr>
              <th>ID</th><th>Nombre</th><th>Especie/Raza</th><th>Sexo</th><th>Microchip</th><th>Nacimiento</th><th style="width:120px">Acciones</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($animales_total): ?>
            <?php while ($a = $rs_animales->fetch_assoc()): ?>
              <tr>
                <td><?= (int)$a['id_animal'] ?></td>
                <td><strong><?= htmlspecialchars($a['nombre']) ?></strong></td>
                <td><?= htmlspecialchars($a['especie']) ?><?= $a['raza'] ? '<br><small class="text-muted">'.htmlspecialchars($a['raza']).'</small>' : '' ?></td>
                <td><?= htmlspecialchars($a['sexo']) ?></td>
                <td><code><?= htmlspecialchars($a['codigo_identificacion'] ?: '—') ?></code></td>
                <td><?= htmlspecialchars($a['nac'] ?: '—') ?></td>
                <td class="d-flex gap-1">
                  <a class="btn btn-sm btn-outline-primary" href="../animales/editar.php?id=<?= (int)$a['id_animal'] ?>"><i class="fas fa-edit"></i></a>
                  <a class="btn btn-sm btn-outline-danger" href="../animales/eliminar.php?id=<?= (int)$a['id_animal'] ?>" onclick="return confirm('¿Eliminar animal?')"><i class="fas fa-trash"></i></a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Este ganadero aún no tiene animales asociados.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php
$especies->close();
$animales_stmt->close();
$conexion->close();
include __DIR__ . '/../../includes/footer.php';

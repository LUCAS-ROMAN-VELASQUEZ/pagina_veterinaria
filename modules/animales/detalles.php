<?php
// modules/animales/detalles.php
require_once __DIR__ . '/../../includes/auth.php';
require_login();                         // requiere sesión
require_role(['gestor','veterinario']);  // ambos pueden ver

require_once __DIR__ . '/../../database/conexion.php';

// --- helpers de salida ---
function h($v){ return htmlspecialchars((string)$v ?? '', ENT_QUOTES, 'UTF-8'); }
function dash($v){ return $v === null || $v === '' ? '—' : h($v); }
function fdate($v){
  if (!$v || $v === '0000-00-00') return '—';
  $ts = strtotime($v); if (!$ts) return '—';
  return date('d/m/Y', $ts);
}

// --- validar ID ---
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
  header('Location: listar.php?error=id_invalido'); exit;
}
$id = (int)$_GET['id'];

// --- obtener animal + ganadero ---
$sql = "
  SELECT a.*,
         g.nombre  AS nombre_ganadero,
         g.id      AS id_ganadero,
         TIMESTAMPDIFF(YEAR, a.fecha_nacimiento, CURDATE()) AS anios,
         TIMESTAMPDIFF(MONTH,a.fecha_nacimiento, CURDATE()) % 12 AS meses
  FROM animal a
  LEFT JOIN ganaderos g ON g.id = a.id_ganadero
  WHERE a.id_animal = ? LIMIT 1
";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$animal = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$animal) {
  header('Location: listar.php?error=animal_no_encontrado'); exit;
}

// --- propietario actual (si tienes esa relación) ---
$prop = null;
if ($res = $conexion->prepare("
      SELECT p.nombre_completo, p.dni, p.direccion_calle, p.direccion_localidad, p.direccion_provincia, p.email, p.telefono, ap.fecha_desde
      FROM animal_propietario ap
      INNER JOIN propietario p ON p.dni = ap.dni_propietario
      WHERE ap.id_animal = ?
      ORDER BY ap.fecha_desde DESC
      LIMIT 1
")) {
  $res->bind_param("i", $id);
  $res->execute();
  $prop = $res->get_result()->fetch_assoc();
  $res->close();
}

// --- historicos: vacunaciones rabicas ---
$vacunas = [];
if ($q = $conexion->prepare("
      SELECT vr.fecha_vacunacion, vr.pasaporte_doc, vr.producto_marca_lote, vr.observaciones,
             v.nombre_completo AS veterinario, v.numero_colegiado
      FROM vacunaciones_rabicas vr
      LEFT JOIN veterinario v ON v.numero_colegiado = vr.numero_colegiado_veterinario
      WHERE vr.id_animal = ?
      ORDER BY vr.fecha_vacunacion DESC
      LIMIT 20
")) {
  $q->bind_param("i", $id);
  $q->execute();
  $vacunas = $q->get_result();
}

// --- historicos: desparasitaciones ---
$desparas = [];
if ($q2 = $conexion->prepare("
      SELECT d.fecha_desparasitacion, d.producto, d.observaciones,
             v.nombre_completo AS veterinario, v.numero_colegiado
      FROM desparasitaciones d
      LEFT JOIN veterinario v ON v.numero_colegiado = d.numero_colegiado_veterinario
      WHERE d.id_animal = ?
      ORDER BY d.fecha_desparasitacion DESC
      LIMIT 20
")) {
  $q2->bind_param("i", $id);
  $q2->execute();
  $desparas = $q2->get_result();
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">
      <i class="fas fa-paw me-2"></i>Detalles del Animal
      <span class="badge bg-secondary ms-2"><?= h($animal['id_animal']) ?></span>
    </h3>
    <div class="d-flex gap-2">
      <a href="editar.php?id=<?= $animal['id_animal'] ?>" class="btn btn-warning">
        <i class="fas fa-edit me-1"></i>Editar
      </a>
      <a href="eliminar.php?id=<?= $animal['id_animal'] ?>" class="btn btn-danger"
         onclick="return confirm('¿Seguro que deseas eliminar este animal?');">
        <i class="fas fa-trash-alt me-1"></i>Eliminar
      </a>
      <a href="listar.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
      </a>
    </div>
  </div>

  <!-- Ficha básica -->
  <div class="card mb-4">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
      <strong class="fs-5"><?= h($animal['nombre']) ?></strong>
      <span class="badge bg-info text-dark"><?= h($animal['especie']) ?><?= $animal['raza'] ? ' · '.h($animal['raza']) : '' ?></span>
      <span class="badge bg-light text-dark"><?= h($animal['sexo']) ?></span>
      <span class="badge bg-<?= $animal['animal_peligroso']==='SI' ? 'danger' : 'success' ?>">
        <?= $animal['animal_peligroso']==='SI' ? 'Peligroso' : 'No peligroso' ?>
      </span>
      <span class="badge bg-dark"><?= h($animal['situacion'] ?: 'NORMAL') ?></span>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <h6 class="text-uppercase text-muted">Identificación</h6>
          <ul class="list-unstyled mb-0">
            <li><strong>Microchip:</strong> <code><?= dash($animal['codigo_identificacion']) ?></code></li>
            <li><strong>Nº Pasaporte:</strong> <?= dash($animal['num_pasaporte']) ?></li>
            <li><strong>Aptitud:</strong> <?= dash($animal['aptitud']) ?></li>
            <li><strong>Licencia federativa:</strong> <?= dash($animal['licencia_federativa']) ?></li>
          </ul>
        </div>

        <div class="col-md-6">
          <h6 class="text-uppercase text-muted">Fechas</h6>
          <ul class="list-unstyled mb-0">
            <li><strong>Nacimiento:</strong> <?= fdate($animal['fecha_nacimiento']) ?> 
              <?php if($animal['anios'] !== null): ?>
                <small class="text-muted">(<?= (int)$animal['anios'] ?> a <?= (int)$animal['meses'] ?> m)</small>
              <?php endif; ?>
            </li>
            <li><strong>Implantación microchip:</strong> <?= fdate($animal['fecha_implantacion_microchip']) ?></li>
            <li><strong>Alta registro:</strong> <?= fdate($animal['fecha_alta_registro']) ?></li>
            <li><strong>Últ. vacunación rabia:</strong> <?= fdate($animal['fecha_ultima_vacunacion_rabica']) ?></li>
            <li><strong>Últ. desparasitación:</strong> <?= fdate($animal['fecha_ultima_desparasitacion']) ?></li>
          </ul>
        </div>

        <div class="col-md-12">
          <h6 class="text-uppercase text-muted">Características</h6>
          <div class="row">
            <div class="col-md-3"><strong>Color/Capa:</strong> <?= dash($animal['color_capa']) ?></div>
            <div class="col-md-3"><strong>Tipo de pelo:</strong> <?= dash($animal['tipo_pelo']) ?></div>
            <div class="col-md-6"><strong>Dirección del animal:</strong> <?= dash($animal['direccion_animal']) ?></div>
          </div>
        </div>

        <div class="col-md-12">
          <h6 class="text-uppercase text-muted">Ganadero asociado</h6>
          <?php if ($animal['id_ganadero']): ?>
            <a href="../ganaderos/detalles.php?id=<?= (int)$animal['id_ganadero'] ?>">
              <?= h($animal['nombre_ganadero']) ?>
            </a>
          <?php else: ?>
            <span class="text-muted">Sin ganadero</span>
          <?php endif; ?>
        </div>

        <?php if ($prop): ?>
        <div class="col-md-12">
          <h6 class="text-uppercase text-muted">Propietario actual</h6>
          <div>
            <strong><?= h($prop['nombre_completo']) ?></strong>
            <small class="text-muted ms-2">DNI: <?= h($prop['dni']) ?> · Desde: <?= fdate($prop['fecha_desde']) ?></small><br>
            <?= dash($prop['direccion_calle']) ?>, <?= dash($prop['direccion_localidad']) ?> (<?= dash($prop['direccion_provincia']) ?>)
            <?php if (!empty($prop['email'])): ?> · <a href="mailto:<?= h($prop['email']) ?>"><?= h($prop['email']) ?></a><?php endif; ?>
          </div>
        </div>
        <?php endif; ?>

        <div class="col-12">
          <h6 class="text-uppercase text-muted">Observaciones</h6>
          <div class="border rounded p-2 bg-light"><?= nl2br(h($animal['observaciones'] ?: '—')) ?></div>
        </div>

        <!-- Campos extra SIACYL si existen -->
        <div class="col-12">
          <h6 class="text-uppercase text-muted">Datos complementarios</h6>
          <div class="row">
            <div class="col-md-3"><strong>LOE:</strong> <?= dash($animal['loe'] ?? null) ?></div>
            <div class="col-md-3"><strong>Centro de cría:</strong> <?= dash($animal['centro_cria'] ?? null) ?></div>
            <div class="col-md-3"><strong>Centro de adiestramiento:</strong> <?= dash($animal['centro_adiestramiento'] ?? null) ?></div>
            <div class="col-md-3"><strong>Últ. revisión anual:</strong> <?= fdate($animal['ultima_revision_anual'] ?? null) ?></div>
            <div class="col-md-3 mt-2"><strong>Esterilizado:</strong> <?= dash($animal['esterilizado'] ?? null) ?></div>
            <div class="col-md-3 mt-2"><strong>Fecha esterilización:</strong> <?= fdate($animal['fecha_esterilizacion'] ?? null) ?></div>
            <div class="col-md-3 mt-2"><strong>Fecha muerte/traslado:</strong> <?= fdate($animal['fecha_muerte_traslado'] ?? null) ?></div>
            <div class="col-md-3 mt-2"><strong>Causa baja:</strong> <?= dash($animal['causa_baja'] ?? null) ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Vacunaciones -->
  <div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <strong><i class="fas fa-syringe me-2"></i>Vacunaciones antirrábicas</strong>
      <a href="../historicos/vacunaciones_registrar.php?id_animal=<?= $animal['id_animal'] ?>" class="btn btn-sm btn-success">
        <i class="fas fa-plus me-1"></i> Registrar
      </a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-striped mb-0">
          <thead class="table-light">
            <tr>
              <th>Fecha</th><th>Producto / Marca / Lote</th><th>Pasaporte/Doc</th><th>Veterinario</th><th>Obs.</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($vacunas && $vacunas->num_rows): ?>
            <?php while($v = $vacunas->fetch_assoc()): ?>
              <tr>
                <td><?= fdate($v['fecha_vacunacion']) ?></td>
                <td><?= dash($v['producto_marca_lote']) ?></td>
                <td><?= dash($v['pasaporte_doc']) ?></td>
                <td><?= dash($v['veterinario']) ?> <?= $v['numero_colegiado'] ? '<small class="text-muted">('.h($v['numero_colegiado']).')</small>' : '' ?></td>
                <td><?= dash($v['observaciones']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5" class="text-center text-muted py-3">No hay vacunaciones registradas</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Desparasitaciones -->
  <div class="card mb-5">
    <div class="card-header d-flex justify-content-between align-items-center">
      <strong><i class="fas fa-prescription-bottle-alt me-2"></i>Desparasitaciones</strong>
      <a href="../historicos/desparasitaciones_registrar.php?id_animal=<?= $animal['id_animal'] ?>" class="btn btn-sm btn-success">
        <i class="fas fa-plus me-1"></i> Registrar
      </a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-striped mb-0">
          <thead class="table-light">
            <tr>
              <th>Fecha</th><th>Producto</th><th>Veterinario</th><th>Obs.</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($desparas && $desparas->num_rows): ?>
            <?php while($d = $desparas->fetch_assoc()): ?>
              <tr>
                <td><?= fdate($d['fecha_desparasitacion']) ?></td>
                <td><?= dash($d['producto']) ?></td>
                <td><?= dash($d['veterinario']) ?> <?= $d['numero_colegiado'] ? '<small class="text-muted">('.h($d['numero_colegiado']).')</small>' : '' ?></td>
                <td><?= dash($d['observaciones']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center text-muted py-3">No hay desparasitaciones registradas</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php
if ($vacunas instanceof mysqli_result) $vacunas->free();
if ($desparas instanceof mysqli_result) $desparas->free();
$conexion->close();
include __DIR__ . '/../../includes/footer.php';

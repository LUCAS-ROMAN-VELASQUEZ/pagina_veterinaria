<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_role('veterinario');

require_once __DIR__ . '/../database/conexion.php';
include __DIR__ . '/../includes/header.php';

/* Totales */
$animales_total  = (int)($conexion->query("SELECT COUNT(*) c FROM animal")->fetch_assoc()['c'] ?? 0);
$ganaderos_total = (int)($conexion->query("SELECT COUNT(*) c FROM ganaderos")->fetch_assoc()['c'] ?? 0);

/* Últimos animales */
$ultimos = $conexion->query("
  SELECT id_animal, nombre, especie, raza, sexo, codigo_identificacion,
         DATE_FORMAT(fecha_alta_registro, '%d/%m/%Y') alta
  FROM animal
  ORDER BY fecha_alta_registro DESC
  LIMIT 6
");
?>
<style>
  :root{
    --mint:#B8E0D2; --sky:#C3DDFD; --rose:#FDE2E4; --cream:#FFF1DB;
    --ink:#2E3A46; --primary:#7AA5F7; --accent:#7CB8A4;
  }
  .panel-hero{
    background: linear-gradient(135deg, rgba(25,135,84,.35), rgba(13,110,253,.25));
    border-radius:16px; padding:22px; box-shadow:0 12px 30px rgba(0,0,0,.08);
    position:relative; overflow:hidden;
  }
  .panel-hero:after{
    content:""; position:absolute; inset:-20px -60px auto auto;
    width:220px; height:220px; border-radius:50%;
    background: radial-gradient(closest-side, #fff8, #fff0 70%);
    filter: blur(6px); pointer-events:none; z-index:0;
  }
  .hero-title{color:#eaeef2; font-weight:800; margin:0}
  .hero-sub{color:#cfe0ea; margin:0}
  .chip{background:#fff;border:1px solid #e7eef6;border-radius:999px;padding:.4rem .8rem}
  .hero-actions{ position:relative; z-index:2; display:flex; gap:.5rem; align-items:center; }

  .stat-card{
    border:1px solid #eef3fb; border-radius:16px; padding:18px; background:#fff;
    box-shadow:0 8px 20px rgba(0,0,0,.05); transition:transform .08s, box-shadow .2s;
  }
  .stat-card:hover{ transform:translateY(-2px); box-shadow:0 12px 26px rgba(0,0,0,.08); }
  .stat-number{font-size:2.2rem; font-weight:800; line-height:1}

  .quick-card{transition:transform .08s; border-radius:16px; border:1px solid #edf2fb}
  .quick-card:hover{transform:translateY(-2px)}
  .avatar-badge{
    width:42px; height:42px; border-radius:50%; display:grid; place-items:center;
    background:linear-gradient(135deg, var(--accent), var(--primary)); color:#fff;
    box-shadow:0 8px 20px rgba(122,165,247,.25);
  }
  .btn-soft{background:#fff; border:1px solid #e7eef6}
  .btn-soft:hover{background:#f8fbff}
  .small-muted{color:#6b8393}
</style>

<!-- Héroe con chips -->
<div class="panel-hero mb-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
      <h3 class="hero-title"><i class="fas fa-stethoscope me-2"></i> Panel del Veterinario</h3>
      <p class="hero-sub mb-0">Bienvenido, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>. ¿Qué te gustaría hacer hoy?</p>
    </div>
    <div class="hero-actions">
      <span class="chip"><i class="fas fa-paw me-1"></i> <?= $animales_total ?> animales</span>
      <span class="chip"><i class="fas fa-tractor me-1"></i> <?= $ganaderos_total ?> ganaderos</span>
      <a class="btn btn-outline-danger btn-sm" href="<?= htmlspecialchars(logout_path()) ?>">
        <i class="fas fa-sign-out-alt"></i> Salir
      </a>
    </div>
  </div>
</div>

<!-- Tarjetas de métricas y acciones -->
<div class="row g-3">
  <!-- Animales -->
  <div class="col-sm-6 col-lg-4">
    <div class="stat-card h-100">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="text-muted">Animales</div>
          <div class="stat-number"><?= $animales_total ?></div>
        </div>
        <div class="avatar-badge"><i class="fas fa-paw"></i></div>
      </div>
      <div class="mt-3 d-flex gap-2">
        <a class="btn btn-primary btn-sm" href="<?= htmlspecialchars(app_path('/modules/animales/listar.php')) ?>">
          <i class="fas fa-list me-1"></i> Ver
        </a>
        <a class="btn btn-success btn-sm" href="<?= htmlspecialchars(app_path('/modules/animales/registrar.php')) ?>">
          <i class="fas fa-plus me-1"></i> Nuevo
        </a>
      </div>
    </div>
  </div>

  <!-- Ganaderos -->
  <div class="col-sm-6 col-lg-4">
    <div class="stat-card h-100">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="text-muted">Ganaderos</div>
          <div class="stat-number"><?= $ganaderos_total ?></div>
        </div>
        <div class="avatar-badge"><i class="fas fa-tractor"></i></div>
      </div>
      <div class="mt-3">
        <a class="btn btn-outline-primary btn-sm" href="<?= htmlspecialchars(app_path('/modules/ganaderos/listar.php')) ?>">
          <i class="fas fa-users me-1"></i> Ver
        </a>
      </div>
    </div>
  </div>

  <!-- Acciones rápidas -->
  <div class="col-sm-12 col-lg-4">
    <div class="stat-card h-100">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="text-muted">Acciones rápidas</div>
          <div class="small-muted">Atajos que usas a menudo</div>
        </div>
        <div class="avatar-badge"><i class="fas fa-bolt"></i></div>
      </div>
      <div class="mt-3 d-flex flex-wrap gap-2">
        <a class="btn btn-soft btn-sm" href="<?= htmlspecialchars(app_path('/modules/animales/registrar.php')) ?>">
          <i class="fas fa-plus me-1"></i> Registrar animal
        </a>
        <a class="btn btn-soft btn-sm" href="<?= htmlspecialchars(app_path('/modules/ganaderos/listar.php')) ?>">
          <i class="fas fa-search me-1"></i> Buscar ganadero
        </a>
        <a class="btn btn-soft btn-sm" href="<?= htmlspecialchars(app_path('/modules/animales/listar.php')) ?>">
          <i class="fas fa-database me-1"></i> Listar animales
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Últimos animales -->
<h5 class="mt-4 mb-2">Últimos animales</h5>
<div class="row g-3">
<?php if ($ultimos && $ultimos->num_rows): while ($a=$ultimos->fetch_assoc()): ?>
  <div class="col-md-4">
    <div class="card quick-card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div class="d-flex align-items-center gap-2">
            <span class="avatar-badge" style="width:36px;height:36px;"><i class="fas fa-paw"></i></span>
            <strong class="fs-6 mb-0"><?= htmlspecialchars($a['nombre']) ?></strong>
          </div>
          <span class="badge bg-light text-dark"><?= htmlspecialchars($a['alta']) ?></span>
        </div>
        <div class="small-muted mt-2">
          <?= htmlspecialchars($a['especie']) ?><?= $a['raza'] ? ' · '.htmlspecialchars($a['raza']) : '' ?>
          · <?= htmlspecialchars($a['sexo']) ?>
        </div>
        <div class="small mt-2">
          Chip: <code><?= htmlspecialchars($a['codigo_identificacion'] ?? '—') ?></code>
        </div>
      </div>
      <div class="card-footer bg-transparent d-flex justify-content-end gap-2">
        <a class="btn btn-sm btn-outline-primary" href="<?= htmlspecialchars(app_path('/modules/animales/editar.php')) . '?id=' . (int)$a['id_animal'] ?>">
          <i class="fas fa-edit"></i> Editar
        </a>
        <a class="btn btn-sm btn-outline-secondary" href="<?= htmlspecialchars(app_path('/modules/animales/listar.php')) ?>">
          <i class="fas fa-list"></i> Ver lista
        </a>
      </div>
    </div>
  </div>
<?php endwhile; else: ?>
  <div class="col-12">
    <div class="alert alert-info">No hay animales recientes.</div>
  </div>
<?php endif; ?>
</div>

<?php
$conexion->close();
include __DIR__ . '/../includes/footer.php';

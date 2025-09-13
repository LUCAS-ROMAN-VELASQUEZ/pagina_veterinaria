<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_role('gestor');

require_once __DIR__ . '/../database/conexion.php';
include __DIR__ . '/../includes/header.php';

/* ================== Contadores globales ================== */
$ganaderos_total = (int)($conexion->query("SELECT COUNT(*) c FROM ganaderos")->fetch_assoc()['c'] ?? 0);
$animales_total  = (int)($conexion->query("SELECT COUNT(*) c FROM animal")->fetch_assoc()['c'] ?? 0);
$usuarios_total  = (int)($conexion->query("SELECT COUNT(*) c FROM usuarios")->fetch_assoc()['c'] ?? 0);
$vacunas_total   = (int)($conexion->query("SELECT COUNT(*) c FROM vacunaciones_rabicas")->fetch_assoc()['c'] ?? 0);
$desparas_total  = (int)($conexion->query("SELECT COUNT(*) c FROM desparasitaciones")->fetch_assoc()['c'] ?? 0);

/* ================== Métricas de la última semana ================== */
$hace7  = date('Y-m-d', strtotime('-7 days'));
$anim_sem = (int)($conexion->query("SELECT COUNT(*) c FROM animal WHERE DATE(fecha_alta_registro) >= '$hace7'")->fetch_assoc()['c'] ?? 0);
$vac_sem  = (int)($conexion->query("SELECT COUNT(*) c FROM vacunaciones_rabicas WHERE fecha_vacunacion >= '$hace7'")->fetch_assoc()['c'] ?? 0);
$desp_sem = (int)($conexion->query("SELECT COUNT(*) c FROM desparasitaciones WHERE fecha_desparasitacion >= '$hace7'")->fetch_assoc()['c'] ?? 0);

/* ================== Últimos animales ================== */
$ultimos_animales = $conexion->query("
  SELECT a.id_animal, a.nombre, a.especie, a.raza, a.sexo,
         a.codigo_identificacion, DATE_FORMAT(a.fecha_alta_registro, '%d/%m/%Y %H:%i') alta,
         g.nombre AS ganadero
  FROM animal a
  LEFT JOIN ganaderos g ON g.id = a.id_ganadero
  ORDER BY a.fecha_alta_registro DESC
  LIMIT 8
");
?>
<style>
  :root{
    --mint:#B8E0D2; --sky:#C3DDFD; --rose:#FDE2E4; --cream:#FFF1DB;
    --ink:#2E3A46; --primary:#7AA5F7; --accent:#7CB8A4;
  }
  .hero{
    background:linear-gradient(135deg,var(--sky),var(--mint));
    border-radius:16px; padding:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
    position:relative; overflow:hidden;
  }
  .hero:after{
    content:""; position:absolute; right:-60px; top:-40px;
    width:220px; height:220px; border-radius:50%;
    background:radial-gradient(closest-side,#fff8,#fff0 70%);
    filter:blur(6px);
    pointer-events:none;     /* <- no bloquea clics */
    z-index:0;               /* detrás del contenido */
  }
  .hero h3{margin:0;font-weight:800;color:#163140}
  .hero-actions{ position:relative; z-index:2; } /* <- botones por encima */

  .chip{background:#fff;border:1px solid #e7eef6;border-radius:999px;padding:.375rem .75rem}

  .stat-card{border:none;border-radius:16px;box-shadow:0 8px 20px rgba(0,0,0,.06);overflow:hidden}
  .stat-top{padding:16px;color:#fff}
  .stat-num{font-size:2.1rem;font-weight:800;line-height:1}
  .stat-label{opacity:.9;font-weight:600}
  .delta{font-weight:700}.delta.up{color:#0ca678}.delta.down{color:#fa5252}

  .quick-card{transition:transform .08s;border-radius:16px;border:1px solid #edf2fb}
  .quick-card:hover{transform:translateY(-2px)}
  .btn-soft{background:#fff;border:1px solid #e7eef6}.btn-soft:hover{background:#f8fbff}
</style>

<!-- Cabecera -->
<div class="hero mb-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
      <h3><i class="fas fa-user-shield me-2"></i> Panel del Gestor</h3>
      <div class="text-dark-50">Hola, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>. ¡Que tengas buen día!</div>
    </div>

    <!-- Acciones (con z-index para que el fondo no tape clicks) -->
    <div class="d-flex align-items-center gap-2 hero-actions">
      <span class="chip"><i class="fas fa-dog me-1"></i> <?= $animales_total ?> animales</span>
      <span class="chip"><i class="fas fa-tractor me-1"></i> <?= $ganaderos_total ?> ganaderos</span>
      <a class="btn btn-outline-danger btn-sm" href="<?= htmlspecialchars(logout_path()) ?>">
        <i class="fas fa-sign-out-alt"></i> Salir
      </a>
    </div>
  </div>
</div>

<!-- Tarjetas principales -->
<div class="row g-3">
  <div class="col-md-4">
    <div class="card stat-card">
      <div class="stat-top" style="background:linear-gradient(135deg,#7CB8A4,#7AA5F7)">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="stat-num"><?= $ganaderos_total ?></div>
            <div class="stat-label">Ganaderos</div>
            <div class="small mt-1 delta up"><i class="fas fa-arrow-up me-1"></i><?= $ganaderos_total ? 'Activos' : '—' ?></div>
          </div>
          <i class="fas fa-tractor fa-2x"></i>
        </div>
      </div>
      <div class="card-body">
        <a class="btn btn-primary btn-sm" href="<?= htmlspecialchars(app_path('/modules/ganaderos/listar.php')) ?>">Ver listado</a>
        <a class="btn btn-success  btn-sm" href="<?= htmlspecialchars(app_path('/modules/ganaderos/registrar.php')) ?>">Nuevo</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card stat-card">
      <div class="stat-top" style="background:linear-gradient(135deg,#C3DDFD,#B8E0D2)">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="stat-num"><?= $animales_total ?></div>
            <div class="stat-label">Animales</div>
            <div class="small mt-1 delta up"><i class="fas fa-arrow-up me-1"></i>+<?= $anim_sem ?> esta semana</div>
          </div>
          <i class="fas fa-paw fa-2x"></i>
        </div>
      </div>
      <div class="card-body">
        <a class="btn btn-primary btn-sm" href="<?= htmlspecialchars(app_path('/modules/animales/listar.php')) ?>">Ver listado</a>
        <a class="btn btn-success  btn-sm" href="<?= htmlspecialchars(app_path('/modules/animales/registrar.php')) ?>">Nuevo</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card stat-card">
      <div class="stat-top" style="background:linear-gradient(135deg,#FDE2E4,#FFF1DB);color:#2E3A46">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="stat-num"><?= $usuarios_total ?></div>
            <div class="stat-label">Usuarios</div>
            <div class="small mt-1">Gestión básica</div>
          </div>
          <i class="fas fa-users-cog fa-2x"></i>
        </div>
      </div>
      <div class="card-body">
        <a class="btn btn-soft btn-sm" href="<?= htmlspecialchars(app_path('/auth/solicitar_reset.php')) ?>">
          <i class="fas fa-key me-1"></i> Recuperar contraseña
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Históricos -->
<div class="row g-3 mt-1">
  <div class="col-md-6">
    <div class="card stat-card">
      <div class="stat-top" style="background:linear-gradient(135deg,#89CFF0,#6BB9F0)">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="stat-num"><?= $vacunas_total ?></div>
            <div class="stat-label">Vacunaciones</div>
            <div class="small mt-1 delta up"><i class="fas fa-arrow-up me-1"></i>+<?= $vac_sem ?> esta semana</div>
          </div>
          <i class="fas fa-syringe fa-2x"></i>
        </div>
      </div>
      <div class="card-body">
        <a class="btn btn-primary btn-sm" href="<?= htmlspecialchars(app_path('/modules/historicos/vacunaciones_listar.php')) ?>">Ver</a>
        <a class="btn btn-success btn-sm" href="<?= htmlspecialchars(app_path('/modules/historicos/vacunaciones_registrar.php')) ?>">Registrar</a>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card stat-card">
      <div class="stat-top" style="background:linear-gradient(135deg,#B8E0D2,#7CB8A4)">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="stat-num"><?= $desparas_total ?></div>
            <div class="stat-label">Desparasitaciones</div>
            <div class="small mt-1 delta up"><i class="fas fa-arrow-up me-1"></i>+<?= $desp_sem ?> esta semana</div>
          </div>
          <i class="fas fa-bug fa-2x"></i>
        </div>
      </div>
      <div class="card-body">
        <a class="btn btn-primary btn-sm" href="<?= htmlspecialchars(app_path('/modules/historicos/desparasitaciones_listar.php')) ?>">Ver</a>
        <a class="btn btn-success btn-sm" href="<?= htmlspecialchars(app_path('/modules/historicos/desparasitaciones_registrar.php')) ?>">Registrar</a>
      </div>
    </div>
  </div>
</div>

<!-- Acciones rápidas -->
<div class="card mt-4 quick-card">
  <div class="card-header bg-light">
    <strong><i class="fas fa-bolt me-2"></i>Acciones rápidas</strong>
  </div>
  <div class="card-body d-flex flex-wrap gap-2">
    <a class="btn btn-soft btn-sm" href="<?= htmlspecialchars(app_path('/modules/animales/registrar.php')) ?>"><i class="fas fa-plus me-1"></i> Registrar animal</a>
    <a class="btn btn-soft btn-sm" href="<?= htmlspecialchars(app_path('/modules/ganaderos/listar.php')) ?>"><i class="fas fa-users me-1"></i> Ver ganaderos</a>
    <a class="btn btn-soft btn-sm" href="<?= htmlspecialchars(app_path('/modules/animales/listar.php')) ?>"><i class="fas fa-database me-1"></i> Listar animales</a>
    <a class="btn btn-soft btn-sm" href="<?= htmlspecialchars(app_path('/modules/historicos/vacunaciones_listar.php')) ?>"><i class="fas fa-syringe me-1"></i> Todas las vacunas</a>
    <a class="btn btn-soft btn-sm" href="<?= htmlspecialchars(app_path('/modules/historicos/desparasitaciones_listar.php')) ?>"><i class="fas fa-bug me-1"></i> Todas las desparasitaciones</a>
  </div>
</div>

<!-- Últimos animales -->
<div class="card mt-4">
  <div class="card-header bg-primary text-white d-flex justify-content-between">
    <h6 class="mb-0"><i class="fas fa-clock me-2"></i>Últimos animales registrados</h6>
    <a class="btn btn-outline-light btn-sm" href="<?= htmlspecialchars(app_path('/modules/animales/listar.php')) ?>">
      <i class="fas fa-list me-1"></i> Ver todos
    </a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>ID</th><th>Nombre</th><th>Especie/Raza</th><th>Sexo</th>
            <th>Ganadero</th><th>Microchip</th><th>Alta</th><th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($ultimos_animales && $ultimos_animales->num_rows): while ($a=$ultimos_animales->fetch_assoc()): ?>
          <tr>
            <td><?= (int)$a['id_animal'] ?></td>
            <td><strong><?= htmlspecialchars($a['nombre']) ?></strong></td>
            <td><?= htmlspecialchars($a['especie']) ?><?= $a['raza']?' <small class="text-muted">/ '.htmlspecialchars($a['raza']).'</small>':'' ?></td>
            <td><?= htmlspecialchars($a['sexo']) ?></td>
            <td><?= htmlspecialchars($a['ganadero'] ?? '--') ?></td>
            <td><?= htmlspecialchars($a['codigo_identificacion'] ?? '') ?></td>
            <td><span class="badge bg-light text-dark"><?= htmlspecialchars($a['alta']) ?></span></td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a class="btn btn-outline-primary" href="<?= htmlspecialchars(app_path('/modules/animales/editar.php')) . '?id=' . (int)$a['id_animal'] ?>" data-bs-toggle="tooltip" title="Editar"><i class="fas fa-edit"></i></a>
                <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(app_path('/modules/historicos/vacunaciones_listar.php')) . '?id_animal=' . (int)$a['id_animal'] ?>" data-bs-toggle="tooltip" title="Vacunas"><i class="fas fa-syringe"></i></a>
                <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(app_path('/modules/historicos/desparasitaciones_listar.php')) . '?id_animal=' . (int)$a['id_animal'] ?>" data-bs-toggle="tooltip" title="Desparas."><i class="fas fa-bug"></i></a>
              </div>
            </td>
          </tr>
        <?php endwhile; else: ?>
          <tr><td colspan="8" class="text-center py-4 text-muted">No hay registros recientes</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Tooltips
  const tts = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tts.map(el => new bootstrap.Tooltip(el));

  // Toast/aviso de bienvenida
  const alert = document.createElement('div');
  alert.className = 'alert alert-info position-fixed top-0 start-50 translate-middle-x mt-3 shadow';
  alert.style.zIndex = 1080;
  alert.textContent = 'Bienvenido al panel del gestor';
  document.body.appendChild(alert);
  setTimeout(() => alert.remove(), 2200);
});
</script>

<?php
$conexion->close();
include __DIR__ . '/../includes/footer.php';

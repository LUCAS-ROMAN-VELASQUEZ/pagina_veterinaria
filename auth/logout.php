<?php
// auth/logout.php
session_start();
require_once __DIR__ . '/../includes/header.php';

// Si confirman por POST, cerramos sesión y redirigimos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirm'] ?? '') === 'si') {
    session_unset();
    session_destroy();
    header('Location: ../index.php?logout=1');
    exit;
}

// Si no hay sesión, vuelve al inicio
if (empty($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$rol    = $_SESSION['user_rol']  ?? null;
$nombre = $_SESSION['user_name'] ?? 'usuario';
$volver = $rol === 'gestor'
    ? '../panel/gestor.php'
    : ($rol === 'veterinario' ? '../panel/veterinario.php' : '../index.php');
?>
<div class="container mt-5" style="max-width:520px;">
  <div class="card shadow">
    <div class="card-header bg-warning text-dark">
      <h5 class="mb-0"><i class="fas fa-sign-out-alt me-2"></i>¿Cerrar sesión?</h5>
    </div>
    <div class="card-body">
      <p class="mb-4">
        Se cerrará la sesión de <strong><?= htmlspecialchars($nombre) ?></strong>.
        ¿Estás seguro/a que quieres salir?
      </p>

      <form method="POST" class="d-flex gap-2">
        <input type="hidden" name="confirm" value="si">
        <button class="btn btn-danger">
          <i class="fas fa-power-off me-1"></i> Sí, cerrar sesión
        </button>
        <a class="btn btn-secondary" href="<?= $volver ?>">
          <i class="fas fa-undo me-1"></i> Cancelar
        </a>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

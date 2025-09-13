<?php
// auth/reset.php
require_once __DIR__ . '/../database/conexion.php';

$token = $_GET['token'] ?? ($_POST['token'] ?? '');
$uid   = isset($_GET['uid']) ? (int)$_GET['uid'] : (int)($_POST['uid'] ?? 0);
$valido = false;
$msg = '';

// Validar token (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  if ($token && $uid) {
    $stmt = $conexion->prepare("
      SELECT id FROM tokens_reset
       WHERE token=? AND usuario_id=? AND used=0 AND expires_at>NOW()
       LIMIT 1
    ");
    $stmt->bind_param("si", $token, $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    $valido = (bool)$res->num_rows;
    $stmt->close();
    if (!$valido) $msg = 'Enlace no válido o caducado.';
  } else {
    $msg = 'Parámetros incompletos.';
  }
}

// Guardar nueva contraseña (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nueva = $_POST['nueva_password'] ?? '';
  $conf  = $_POST['confirmar_password'] ?? '';

  if (!$token || !$uid) {
    $msg = 'Solicitud inválida.';
  } elseif ($nueva !== $conf) {
    $msg = 'Las contraseñas no coinciden.';
  } elseif (strlen($nueva) < 8) {
    $msg = 'Mínimo 8 caracteres.';
  } else {
    // Consumir token
    $stmt = $conexion->prepare("
      UPDATE tokens_reset SET used=1
       WHERE token=? AND usuario_id=? AND used=0 AND expires_at>NOW()
    ");
    $stmt->bind_param("si", $token, $uid);
    $stmt->execute();

    if ($stmt->affected_rows === 1) {
      $stmt->close();
      // Actualiza contraseña
      $hash = password_hash($nueva, PASSWORD_BCRYPT);
      $up = $conexion->prepare("UPDATE usuarios SET password_hash=? WHERE id=?");
      $up->bind_param("si", $hash, $uid);
      $up->execute();
      $up->close();

      $msg = 'Contraseña actualizada. Ya puedes iniciar sesión.';
      $valido = false; // ya no mostrar formulario
    } else {
      $msg = 'El enlace ya fue usado o ha caducado.';
    }
  }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="container mt-5" style="max-width:480px;">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Reiniciar contraseña</h5>
    </div>
    <div class="card-body">
      <?php if ($msg): ?>
        <div class="alert <?= strpos($msg,'actualizada')!==false ? 'alert-success' : 'alert-danger' ?>">
          <?= htmlspecialchars($msg) ?>
        </div>
      <?php endif; ?>

      <?php if ($valido): ?>
      <form method="POST">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        <input type="hidden" name="uid"   value="<?= (int)$uid ?>">
        <div class="mb-3">
          <label class="form-label">Nueva contraseña</label>
          <input type="password" name="nueva_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Confirmar contraseña</label>
          <input type="password" name="confirmar_password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Guardar</button>
      </form>
      <?php else: ?>
        <div class="text-center">
          <a href="solicitar_reset.php" class="btn btn-secondary">Solicitar nuevo enlace</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

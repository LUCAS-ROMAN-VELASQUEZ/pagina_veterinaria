<?php
// auth/solicitar_reset.php
require_once __DIR__ . '/../database/conexion.php';

$mensaje = '';
$link_debug = '';

// Autoloader (opcional) para enviar email con PHPMailer
$vendorPath = dirname(__DIR__) . '/vendor/autoload.php';
$vendor_ok  = file_exists($vendorPath);
if ($vendor_ok) { require_once $vendorPath; }

// ===== Config SMTP (Gmail oficial) =====
$MAIL_FROM      = 'gestorrveterinaria@gmail.com';
$MAIL_FROM_NAME = 'Clinica Veterinaria';

$SMTP_HOST      = 'smtp.gmail.com';
$SMTP_PORT      = 587;            // 465 si prefieres SSL
$SMTP_USER      = 'gestorrveterinaria@gmail.com';
$SMTP_PASS      = 'qfncktsbxujxcvtd'; // SIN espacios
$SMTP_SECURE    = 'tls';          // 'ssl' si usas puerto 465


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ident = limpiar_input($_POST['identificador'] ?? '');

  if ($ident === '') {
    $mensaje = 'Introduce tu usuario o email.';
  } else {
    // Buscar por usuario o email
    $stmt = $conexion->prepare("SELECT id, email, nombre_completo FROM usuarios WHERE usuario = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $ident, $ident);
    $stmt->execute();
    $res  = $stmt->get_result();
    $user = $res->fetch_assoc();
    $stmt->close();

    $mensaje = 'Si los datos son correctos, recibirás un correo con el enlace.';

    if ($user) {
      $uid   = (int)$user['id'];
      $email = $user['email'];
      $name  = $user['nombre_completo'] ?? '';

      // Borrar tokens anteriores
      $del = $conexion->prepare("DELETE FROM tokens_reset WHERE usuario_id = ?");
      $del->bind_param("i", $uid);
      $del->execute();
      $del->close();

      // Crear token (30 min)
      $tokenHex = bin2hex(random_bytes(32));
      $ins = $conexion->prepare("
        INSERT INTO tokens_reset (usuario_id, token, expires_at)
        VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))
      ");
      $ins->bind_param("is", $uid, $tokenHex);
      $ins->execute();
      $ins->close();

      // URL ABSOLUTA de reset, respetando subcarpeta del proyecto
      $scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
      $host     = $_SERVER['HTTP_HOST'];
      $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); // e.g. /PAGINA_VETERINARIA/auth
      $resetUrl = $scheme . '://' . $host . $basePath . '/reset.php?token=' . urlencode($tokenHex) . '&uid=' . $uid;

      // Enviar correo si hay vendor, si no mostrar enlace en pantalla
      if ($vendor_ok) {
        try {
          $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
          $mail->isSMTP();
          $mail->Host       = $SMTP_HOST;
          $mail->SMTPAuth   = true;
          $mail->Username   = $SMTP_USER;
          $mail->Password   = $SMTP_PASS;
          $mail->Port       = $SMTP_PORT;
          $mail->setFrom($MAIL_FROM, $MAIL_FROM_NAME);
          $mail->SMTPSecure = ($SMTP_SECURE === 'ssl')
            ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
            : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;

          $mail->addAddress($email, $name);
          $mail->isHTML(true);
          $mail->Subject = 'Retablecer Password';
          $mail->Body    = "<p>Hola <strong>".htmlspecialchars($name ?: $email)."</strong>,</p>
                            <p>Usa este enlace para poder restablecer tu password(válido 30 minutos):</p>
                            <p><a href='{$resetUrl}'>Reiniciar contraseña</a></p>";
          $mail->AltBody = "Enlace (30 min): $resetUrl";
          $mail->send();
        } catch (\PHPMailer\PHPMailer\Exception $e) {
          $link_debug = $resetUrl; // si falla, muestra el enlace
        }
      } else {
        $link_debug = $resetUrl;  // modo prueba sin vendor
      }
    }
  }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="container mt-5" style="max-width:480px;">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Recuperar contraseña</h5>
    </div>
    <div class="card-body">
      <?php if ($mensaje): ?>
        <div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div>
      <?php endif; ?>

      <?php if ($link_debug): ?>
        <div class="alert alert-warning">
          <div><strong>Modo prueba:</strong> copia este enlace para verificar el flujo:</div>
          <div><a href="<?= htmlspecialchars($link_debug) ?>"><?= htmlspecialchars($link_debug) ?></a></div>
        </div>
      <?php endif; ?>

      <form method="POST" class="needs-validation" novalidate>
        <label class="form-label">Usuario o Email</label>
        <input class="form-control mb-3" name="identificador" required>
        <button class="btn btn-primary w-100">Enviar enlace</button>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

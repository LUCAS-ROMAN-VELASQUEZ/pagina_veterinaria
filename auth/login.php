<?php
// auth/login.php
session_start();
require_once __DIR__ . '/../database/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: ../index.php");
  exit;
}

$usuario = limpiar_input($_POST['usuario'] ?? '');
$pass    = $_POST['password'] ?? '';

if ($usuario === '' || $pass === '') {
  header("Location: ../index.php?error=Faltan%20datos");
  exit;
}

$sql = "SELECT id, usuario, email, nombre_completo, password_hash, rol
        FROM usuarios
        WHERE usuario = ? OR email = ?
        LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $usuario, $usuario);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($pass, $user['password_hash'])) {
  header("Location: ../index.php?error=Credenciales%20inv%C3%A1lidas");
  exit;
}

$_SESSION['user_id']   = (int)$user['id'];
$_SESSION['user_name'] = $user['nombre_completo'] ?: $user['usuario'];
$_SESSION['user_rol']  = $user['rol']; // 'gestor' | 'veterinario'

if ($user['rol'] === 'gestor') {
  header("Location: ../panel/gestor.php");
} else {
  header("Location: ../panel/veterinario.php");
}
exit;

<?php
require_once '../../database/conexion.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
  $id = (int)$_GET['id'];
  $stmt = $conexion->prepare("DELETE FROM animal WHERE id_animal=?");
  $stmt->bind_param("i", $id);
  if ($stmt->execute()) {
    header("Location: listar.php?exito_eliminar=1"); exit;
  } else {
    die("Error al eliminar: ".$stmt->error);
  }
}
$conexion->close();

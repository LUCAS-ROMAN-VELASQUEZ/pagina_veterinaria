<?php
require_once '../../database/conexion.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

if (isset($_GET['id'])) {
    $id = limpiar_input($_GET['id']);
    
    $stmt = $conexion->prepare("DELETE FROM ganaderos WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: listar.php?exito_eliminar=1");
    } else {
        die("Error al eliminar: " . $stmt->error);
    }
    
    $stmt->close();
}

$conexion->close();
?>
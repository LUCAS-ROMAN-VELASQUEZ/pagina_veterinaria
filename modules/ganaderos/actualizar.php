<?php
require_once '../../database/conexion.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = limpiar_input($_POST['id']);
    $datos = array_map('limpiar_input', $_POST);

    $stmt = $conexion->prepare("UPDATE ganaderos SET
        numero_explotacion = ?,
        nombre = ?,
        cif_nif = ?,
        direccion = ?,
        codigo_postal = ?,
        localidad = ?,
        provincia = ?,
        telefono = ?,
        movil = ?,
        fax = ?,
        email = ?,
        email_receta = ?,
        entidad = ?,
        delegacion = ?,
        veterinario = ?
        WHERE id = ?");

    // Asegúrate de que hay 16 "s" y 1 "i" (total 17 caracteres) para 17 variables
    $stmt->bind_param(
        "sssssssssssssssi",  // ← ¡Ahora son 16 "s" y 1 "i"!
        $datos['numero_explotacion'],
        $datos['nombre'],
        $datos['cif_nif'],
        $datos['direccion'],
        $datos['codigo_postal'],
        $datos['localidad'],
        $datos['provincia'],
        $datos['telefono'],
        $datos['movil'],
        $datos['fax'],
        $datos['email'],
        $datos['email_receta'],
        $datos['entidad'],
        $datos['delegacion'],
        $datos['veterinario'],
        $id
    );

    if ($stmt->execute()) {
        header("Location: listar.php?exito_editar=1");
        exit();
    } else {
        die("Error al actualizar: " . $stmt->error);
    }

    $stmt->close();
}

$conexion->close();
?>
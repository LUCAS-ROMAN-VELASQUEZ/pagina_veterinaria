<?php
require_once '../../database/conexion.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = array_map('limpiar_input', $_POST);

    $stmt = $conexion->prepare("INSERT INTO ganaderos (
        numero_explotacion, nombre, mote, cif_nif, direccion, codigo_postal, 
        localidad, provincia, telefono, movil, fax, email, email_receta,
        entidad, delegacion, veterinario
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "ssssssssssssssss",
        $datos['numero_explotacion'],
        $datos['nombre'],
        $datos['mote'],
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
        $datos['veterinario']
    );

    if ($stmt->execute()) {
        header("Location: listar.php?exito=1");
        exit();
    } else {
        die("Error al guardar: " . $stmt->error);
    }

    $stmt->close();
}

$conexion->close();
?>

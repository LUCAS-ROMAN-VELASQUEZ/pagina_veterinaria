<?php
require_once '../../database/conexion.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // helper: vacío => NULL
    function n($v){
        $v = isset($v) ? trim($v) : '';
        return $v === '' ? null : $v;
    }

    // 1) Recoger datos
    $id_animal        = (int) $_POST['id_animal'];
    $fec_desp         = limpiar_input($_POST['fecha_desparasitacion']);
    $fec_reg          = n($_POST['fecha_registro']);
    $producto         = n($_POST['producto']);
    $num_colegiado    = n($_POST['numero_colegiado_veterinario']);
    $observaciones    = n($_POST['observaciones']);

    // 2) Insert
    $sql = "INSERT INTO desparasitaciones
            (id_animal, fecha_desparasitacion, fecha_registro, producto, numero_colegiado_veterinario, observaciones)
            VALUES (?,?,?,?,?,?)";
    $stmt = $conexion->prepare($sql);
    if (!$stmt) { die("Error prepare: " . $conexion->error); }

    // i + 5 s
    $stmt->bind_param(
        "isssss",
        $id_animal,
        $fec_desp,
        $fec_reg,
        $producto,
        $num_colegiado,
        $observaciones
    );

    if ($stmt->execute()) {
        // 3) (Opcional) Actualizar última desparasitación en animal
        $up = $conexion->prepare("UPDATE animal SET fecha_ultima_desparasitacion=? WHERE id_animal=?");
        if ($up) {
            $up->bind_param("si", $fec_desp, $id_animal);
            $up->execute();
            $up->close();
        }

        header("Location: desparasitaciones_listar.php?id_animal={$id_animal}&ok=1");
        exit;
    } else {
        die("Error al guardar desparasitación: " . $stmt->error);
    }
}

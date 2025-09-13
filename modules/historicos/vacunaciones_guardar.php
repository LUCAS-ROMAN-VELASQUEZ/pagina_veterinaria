<?php
// modules/historicos/vacunaciones_guardar.php
require_once '../../database/conexion.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // helper: limpiar + vacío => null
    function n($v) {
        $v = isset($v) ? trim($v) : '';
        return $v === '' ? null : $v;
    }

    // 1) Recoger y sanear
    $id_animal                  = (int) $_POST['id_animal'];
    $fecha_vacunacion           = limpiar_input($_POST['fecha_vacunacion']);
    $fecha_registro             = n($_POST['fecha_registro']);
    $pasaporte_doc              = n($_POST['pasaporte_doc']);
    $producto_marca_lote        = n($_POST['producto_marca_lote']);
    $numero_colegiado_veterinario = n($_POST['numero_colegiado_veterinario']);
    $observaciones              = n($_POST['observaciones']);

    // 2) Insert
    $sql = "INSERT INTO vacunaciones_rabicas
            (id_animal, fecha_vacunacion, fecha_registro, pasaporte_doc, producto_marca_lote, numero_colegiado_veterinario, observaciones)
            VALUES (?,?,?,?,?,?,?)";
    $stmt = $conexion->prepare($sql);
    if (!$stmt) { die("Error prepare: ".$conexion->error); }

    // tipos: i (int) + 6 s (strings que pueden ser NULL)
    $stmt->bind_param(
        "issssss",
        $id_animal,
        $fecha_vacunacion,
        $fecha_registro,
        $pasaporte_doc,
        $producto_marca_lote,
        $numero_colegiado_veterinario,
        $observaciones
    );

    if ($stmt->execute()) {
        // 3) (Opcional) Actualizar campo en ANIMAL
        $up = $conexion->prepare("UPDATE animal SET fecha_ultima_vacunacion_rabica=? WHERE id_animal=?");
        if ($up) {
            $up->bind_param("si", $fecha_vacunacion, $id_animal);
            $up->execute();
            $up->close();
        }

        header("Location: vacunaciones_listar.php?id_animal={$id_animal}&ok=1");
        exit;
    } else {
        die("Error al guardar vacuna: ".$stmt->error);
    }
}

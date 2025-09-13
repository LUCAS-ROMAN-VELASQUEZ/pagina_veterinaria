<?php
require_once '../../database/conexion.php';
include '../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);

// Verificar si se recibió el ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: listar.php?error=id_invalido");
    exit();
}

$id = limpiar_input($_GET['id']);

// Obtener datos del ganadero
$sql = "SELECT * FROM ganaderos WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$ganadero = $resultado->fetch_assoc();
$stmt->close();

// Si no existe el ganadero
if (!$ganadero) {
    header("Location: listar.php?error=ganadero_no_encontrado");
    exit();
}
?>

<div class="container">
    <h2 class="my-4">Editar Ganadero</h2>
    
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id" value="<?= $ganadero['id'] ?>">
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Número de Explotación</label>
                    <input type="text" class="form-control" name="numero_explotacion" 
                           value="<?= htmlspecialchars($ganadero['numero_explotacion']) ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" class="form-control" name="nombre" 
                           value="<?= htmlspecialchars($ganadero['nombre']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mote</label>
                    <input type="text" class="form-control" name="mote" 
                           value="<?= htmlspecialchars($ganadero['mote']) ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">CIF/NIF *</label>
                    <input type="text" class="form-control" name="cif_nif" 
                           value="<?= htmlspecialchars($ganadero['cif_nif']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control" name="direccion" 
                           value="<?= htmlspecialchars($ganadero['direccion']) ?>">
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Código Postal</label>
                            <input type="text" class="form-control" name="codigo_postal" 
                                   value="<?= htmlspecialchars($ganadero['codigo_postal']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Localidad</label>
                            <input type="text" class="form-control" name="localidad" 
                                   value="<?= htmlspecialchars($ganadero['localidad']) ?>">
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Provincia</label>
                    <input type="text" class="form-control" name="provincia" 
                           value="<?= htmlspecialchars($ganadero['provincia']) ?>">
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="telefono" 
                                   value="<?= htmlspecialchars($ganadero['telefono']) ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Móvil</label>
                            <input type="text" class="form-control" name="movil" 
                                   value="<?= htmlspecialchars($ganadero['movil']) ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Fax</label>
                            <input type="text" class="form-control" name="fax" 
                                   value="<?= htmlspecialchars($ganadero['fax']) ?>">
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" 
                           value="<?= htmlspecialchars($ganadero['email']) ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email para Recetas</label>
                    <input type="email" class="form-control" name="email_receta" 
                           value="<?= htmlspecialchars($ganadero['email_receta']) ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Entidad</label>
                    <input type="text" class="form-control" name="entidad" 
                           value="<?= htmlspecialchars($ganadero['entidad']) ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Delegación</label>
                    <input type="text" class="form-control" name="delegacion" 
                           value="<?= htmlspecialchars($ganadero['delegacion']) ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Veterinario</label>
                    <input type="text" class="form-control" name="veterinario" 
                           value="<?= htmlspecialchars($ganadero['veterinario']) ?>">
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-between mt-4">
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </div>
    </form>
</div>

<?php 
$conexion->close();
include '../../includes/footer.php'; 
?>

<?php 
require_once '../../database/conexion.php';
include '../../includes/header.php'; 
require_once __DIR__ . '/../../includes/auth.php';
require_login();
require_role(['gestor','veterinario']);
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0"><i class="fas fa-user-plus me-2"></i> Registrar Nuevo Ganadero</h3>
        </div>

        <div class="card-body">
            <form action="guardar.php" method="POST">
                <!-- Datos básicos -->
                <h5 class="text-primary mb-3"><i class="fas fa-id-card"></i> Datos Básicos</h5>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">N° Explotación</label>
                        <input type="text" name="numero_explotacion" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mote</label>
                        <input type="text" name="mote" class="form-control">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">CIF/NIF *</label>
                        <input type="text" name="cif_nif" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="direccion" class="form-control">
                    </div>
                </div>

                <hr>

                <!-- Ubicación -->
                <h5 class="text-primary mb-3"><i class="fas fa-map-marker-alt"></i> Ubicación</h5>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Código Postal</label>
                        <input type="text" name="codigo_postal" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Localidad</label>
                        <input type="text" name="localidad" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Provincia</label>
                        <input type="text" name="provincia" class="form-control">
                    </div>
                </div>

                <hr>

                <!-- Contacto -->
                <h5 class="text-primary mb-3"><i class="fas fa-phone"></i> Contacto</h5>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Móvil</label>
                        <input type="text" name="movil" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fax</label>
                        <input type="text" name="fax" class="form-control">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email para Recetas</label>
                        <input type="email" name="email_receta" class="form-control">
                    </div>
                </div>

                <hr>

                <!-- Información adicional -->
                <h5 class="text-primary mb-3"><i class="fas fa-briefcase"></i> Información Adicional</h5>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Entidad</label>
                        <input type="text" name="entidad" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Delegación</label>
                        <input type="text" name="delegacion" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Veterinario</label>
                        <input type="text" name="veterinario" class="form-control">
                    </div>
                </div>

                <!-- Botones -->
                <div class="d-flex justify-content-end mt-4">
                    <a href="listar.php" class="btn btn-secondary me-2">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Ganadero
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

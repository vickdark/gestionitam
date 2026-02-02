<div class="container-fluid p-0">
    <div class="stack-mobile mb-4">
        <div>
            <nav aria-label="breadcrumb" class="hide-mobile">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= url('roles') ?>">Roles</a></li>
                    <li class="breadcrumb-item active">Permisos</li>
                </ol>
            </nav>
            <h4 class="fw-bold m-0">Permisos: <span class="text-primary"><?= $role['nombre'] ?></span></h4>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url('roles') ?>" class="btn btn-light border flex-grow-1">
                <i class="fa fa-arrow-left"></i> <span class="hide-mobile">Volver</span>
            </a>
            <button class="btn btn-primary px-4 flex-grow-1" id="btnGuardar">
                <i class="fa fa-save me-2"></i> Guardar <span class="hide-mobile">Cambios</span>
            </button>
        </div>
    </div>

    <!-- Barra de Herramientas Superior -->
    <div class="card border-0 shadow-sm mb-4 bg-primary text-white">
        <div class="card-body stack-mobile py-3">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-shield-alt fa-2x opacity-50 hide-mobile"></i>
                <div>
                    <h6 class="m-0 fw-bold">Configuración Maestra</h6>
                    <small class="opacity-75 hide-mobile">Habilita o deshabilita todos los permisos de una vez.</small>
                </div>
            </div>
            <div class="form-check form-switch form-switch-xl">
                <input class="form-check-input" type="checkbox" id="toggleAll">
                <label class="form-check-label fw-bold cursor-pointer" for="toggleAll">Seleccionar Todo</label>
            </div>
        </div>
    </div>

    <form id="permisosForm">
        <input type="hidden" name="role_id" value="<?= $role['id'] ?>">
        
        <div class="row">
            <?php foreach ($permisosAgrupados as $modulo => $permisos): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden">
                        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold m-0">
                                <i class="fas fa-folder text-warning me-2"></i>
                                Módulo <?= $modulo ?>
                            </h6>
                            <div class="form-check form-switch">
                                <input class="form-check-input toggle-modulo" type="checkbox" data-modulo="<?= $modulo ?>">
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                <?php foreach ($permisos as $p): ?>
                                    <label class="list-group-item list-group-item-action d-flex align-items-start gap-3 py-3 cursor-pointer border-0">
                                        <div class="form-check">
                                            <input class="form-check-input permiso-check" type="checkbox" 
                                                   name="permisos[]" value="<?= $p['id'] ?>" 
                                                   data-modulo="<?= $modulo ?>"
                                                   <?= in_array($p['id'], $asignados) ? 'checked' : '' ?>>
                                        </div>
                                        <div>
                                            <div class="fw-bold small text-dark"><?= str_replace($modulo.': ', '', $p['nombre']) ?></div>
                                            <div class="text-muted" style="font-size: 0.75rem;"><?= $p['descripcion'] ?></div>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </form>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .form-switch-xl .form-check-input {
        width: 3rem;
        height: 1.5rem;
    }
    .card-header { position: relative; }
    .card-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 1.5rem;
        right: 1.5rem;
        height: 1px;
        background: #f1f5f9;
    }
    .permiso-check:checked + div .fw-bold {
        color: var(--primary-color) !important;
    }
    .list-group-item:hover {
        background-color: #f8fafc;
    }
</style>

<?php ob_start(); ?>
<script>
    $(document).ready(function() {
        // Lógica de "Seleccionar Todo"
        $('#toggleAll').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.permiso-check').prop('checked', isChecked);
            $('.toggle-modulo').prop('checked', isChecked);
        });

        // Lógica de "Toggle Módulo"
        $('.toggle-modulo').on('change', function() {
            const modulo = $(this).data('modulo');
            const isChecked = $(this).is(':checked');
            $(`.permiso-check[data-modulo="${modulo}"]`).prop('checked', isChecked);
            updateToggleAll();
        });

        // Al cambiar un checkbox individual
        $('.permiso-check').on('change', function() {
            const modulo = $(this).data('modulo');
            checkModuloStatus(modulo);
            updateToggleAll();
        });

        // Función para verificar si un módulo completo está seleccionado
        function checkModuloStatus(modulo) {
            const allChecked = $(`.permiso-check[data-modulo="${modulo}"]:not(:checked)`).length === 0;
            $(`.toggle-modulo[data-modulo="${modulo}"]`).prop('checked', allChecked);
        }

        // Función para verificar el "Toggle All"
        function updateToggleAll() {
            const allChecked = $('.permiso-check:not(:checked)').length === 0;
            $('#toggleAll').prop('checked', allChecked);
        }

        // Inicializar estados de los toggles de módulo
        <?php foreach ($permisosAgrupados as $modulo => $perms): ?>
            checkModuloStatus("<?= $modulo ?>");
        <?php endforeach; ?>
        updateToggleAll();

        // Guardar cambios
        $('#btnGuardar').on('click', function() {
            const btn = $(this);
            const permisos = [];
            $('.permiso-check:checked').each(function() {
                permisos.push($(this).val());
            });

            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Guardando...');

            axios.post("<?= url('api/roles') ?>/<?= $role['id'] ?>/permisos", {
                permisos: permisos
            })
            .then(response => {
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: response.data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "<?= url('roles') ?>";
                });
            })
            .catch(error => {
                btn.prop('disabled', false).html('<i class="fa fa-save me-2"></i> Guardar Cambios');
                Swal.fire('Error', 'No se pudieron guardar los cambios', 'error');
            });
        });
    });
</script>
<?php $scripts = ob_get_clean(); ?>

<?php
$pageTitle = "Configuración de Activos";
$pageSubtitle = "Gestione los catálogos auxiliares para la clasificación de activos.";
?>

<div class="row">
    <!-- Configuración de Categorías -->
    <div class="col-md-6 mb-4">
        <div class="card card-app border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-tags text-primary me-2"></i>Categorías</h5>
                    <p class="text-muted small mb-0">Tipos de dispositivos (PC, Impresora...)</p>
                </div>
                <button class="btn btn-sm btn-primary shadow-sm" onclick="modalCategoria()">
                    <i class="fas fa-plus"></i> Nueva
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive p-3">
                    <table id="tablaCategorias" class="table table-hover align-middle w-100">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 rounded-start">Nombre</th>
                                <th class="border-0">Icono</th>
                                <th class="border-0 rounded-end text-end" style="width: 100px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Configuración de Ubicaciones -->
    <div class="col-md-6 mb-4">
        <div class="card card-app border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-map-marker-alt text-danger me-2"></i>Ubicaciones</h5>
                    <p class="text-muted small mb-0">Sedes y áreas físicas</p>
                </div>
                <button class="btn btn-sm btn-primary shadow-sm" onclick="modalUbicacion()">
                    <i class="fas fa-plus"></i> Nueva
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive p-3">
                    <table id="tablaUbicaciones" class="table table-hover align-middle w-100">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 rounded-start">Nombre</th>
                                <th class="border-0 rounded-end text-end" style="width: 100px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Catálogo de Especificaciones -->
    <div class="col-12 mb-4">
        <div class="card card-app border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-list-ul text-success me-2"></i>Catálogo de Especificaciones</h5>
                    <p class="text-muted small mb-0">Defina los campos técnicos personalizados (RAM, Procesador, Disco...)</p>
                </div>
                <button class="btn btn-success shadow-sm" id="btnGestionarCatalogo">
                    <i class="fas fa-cogs me-2"></i> Gestionar Campos
                </button>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-light border mb-0 d-flex align-items-center">
                    <i class="fas fa-info-circle text-primary fs-4 me-3"></i>
                    <div>
                        <strong>¿Cómo funciona?</strong>
                        <p class="mb-0 small text-muted">Estos campos aparecerán dinámicamente al registrar cualquier activo, permitiendo capturar detalles técnicos específicos.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        cargarCategorias();
        cargarUbicaciones();
    });

    // ==========================================
    // LOGICA CATEGORIAS
    // ==========================================
    function cargarCategorias() {
        if ($.fn.DataTable.isDataTable('#tablaCategorias')) {
            $('#tablaCategorias').DataTable().destroy();
        }

        $('#tablaCategorias').DataTable({
            ajax: { url: '<?= url('api/categorias') ?>', dataSrc: '' },
            columns: [
                { data: 'nombre', className: 'fw-bold' },
                { 
                    data: 'icono',
                    render: (data) => `<i class="${data || 'fas fa-box'} text-muted fs-5"></i> <span class="small text-muted ms-2">${data || ''}</span>`
                },
                {
                    data: 'id',
                    className: 'text-end',
                    render: (id, type, row) => `
                        <button class="btn btn-sm btn-light border" onclick='modalCategoria(${JSON.stringify(row)})'><i class="fas fa-edit text-warning"></i></button>
                        <button class="btn btn-sm btn-light border" onclick="eliminarCategoria(${id})"><i class="fas fa-trash text-danger"></i></button>
                    `
                }
            ],
            dom: 't',
            pageLength: -1,
            language: { url: '<?= url('public/i18n/es-ES.json') ?>' }
        });
    }

    window.modalCategoria = (data = null) => {
        Swal.fire({
            title: data ? 'Editar Categoría' : 'Nueva Categoría',
            html: `
                <div class="text-start">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nombre</label>
                        <input type="text" id="cat_nombre" class="form-control" value="${data?.nombre || ''}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Clase de Icono (FontAwesome)</label>
                        <input type="text" id="cat_icono" class="form-control" value="${data?.icono || 'fas fa-box'}" placeholder="ej. fas fa-laptop">
                        <div class="mt-2 text-center">
                            <i id="preview_icon" class="${data?.icono || 'fas fa-box'} fs-2 text-primary"></i>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Descripción</label>
                        <textarea id="cat_desc" class="form-control" rows="2">${data?.descripcion || ''}</textarea>
                    </div>
                </div>
            `,
            didOpen: () => {
                const input = Swal.getPopup().querySelector('#cat_icono');
                const preview = Swal.getPopup().querySelector('#preview_icon');
                input.addEventListener('input', (e) => preview.className = e.target.value + " fs-2 text-primary");
            },
            showCancelButton: true,
            confirmButtonText: 'Guardar',
            preConfirm: () => {
                const nombre = Swal.getPopup().querySelector('#cat_nombre').value;
                if (!nombre) return Swal.showValidationMessage('El nombre es obligatorio');
                return {
                    nombre: nombre,
                    icono: Swal.getPopup().querySelector('#cat_icono').value,
                    descripcion: Swal.getPopup().querySelector('#cat_desc').value
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const url = data ? `<?= url('api/categorias') ?>/${data.id}` : `<?= url('api/categorias') ?>`;
                const method = data ? 'put' : 'post';
                axios[method](url, result.value)
                    .then(() => {
                        Swal.fire('Guardado', 'Categoría actualizada correctamente', 'success');
                        cargarCategorias();
                    })
                    .catch(err => Swal.fire('Error', 'No se pudo guardar', 'error'));
            }
        });
    }

    window.eliminarCategoria = (id) => {
        Swal.fire({
            title: '¿Eliminar Categoría?',
            text: "No podrás eliminarla si tiene activos asignados.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'Sí, eliminar'
        }).then((result) => {
            if (result.isConfirmed) {
                axios.delete(`<?= url('api/categorias') ?>/${id}`)
                    .then(() => {
                        Swal.fire('Eliminado', 'Categoría eliminada', 'success');
                        cargarCategorias();
                    })
                    .catch(err => Swal.fire('Error', 'No se puede eliminar (probablemente en uso)', 'error'));
            }
        });
    }

    // ==========================================
    // LOGICA UBICACIONES
    // ==========================================
    function cargarUbicaciones() {
        if ($.fn.DataTable.isDataTable('#tablaUbicaciones')) {
            $('#tablaUbicaciones').DataTable().destroy();
        }

        $('#tablaUbicaciones').DataTable({
            ajax: { url: '<?= url('api/ubicaciones') ?>', dataSrc: '' },
            columns: [
                { data: 'nombre', className: 'fw-bold' },
                {
                    data: 'id',
                    className: 'text-end',
                    render: (id, type, row) => `
                        <button class="btn btn-sm btn-light border" onclick='modalUbicacion(${JSON.stringify(row)})'><i class="fas fa-edit text-warning"></i></button>
                        <button class="btn btn-sm btn-light border" onclick="eliminarUbicacion(${id})"><i class="fas fa-trash text-danger"></i></button>
                    `
                }
            ],
            dom: 't',
            pageLength: -1,
            language: { url: '<?= url('public/i18n/es-ES.json') ?>' }
        });
    }

    window.modalUbicacion = (data = null) => {
        Swal.fire({
            title: data ? 'Editar Ubicación' : 'Nueva Ubicación',
            html: `
                <div class="text-start">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nombre</label>
                        <input type="text" id="ubi_nombre" class="form-control" value="${data?.nombre || ''}">
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Guardar',
            preConfirm: () => {
                const nombre = Swal.getPopup().querySelector('#ubi_nombre').value;
                if (!nombre) return Swal.showValidationMessage('El nombre es obligatorio');
                return { nombre: nombre };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const url = data ? `<?= url('api/ubicaciones') ?>/${data.id}` : `<?= url('api/ubicaciones') ?>`;
                const method = data ? 'put' : 'post';
                axios[method](url, result.value)
                    .then(() => {
                        Swal.fire('Guardado', 'Ubicación actualizada correctamente', 'success');
                        cargarUbicaciones();
                    })
                    .catch(err => Swal.fire('Error', 'No se pudo guardar', 'error'));
            }
        });
    }

    window.eliminarUbicacion = (id) => {
        Swal.fire({
            title: '¿Eliminar Ubicación?',
            text: "No podrás eliminarla si tiene activos asignados.",
            icon: 'warning',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                axios.delete(`<?= url('api/ubicaciones') ?>/${id}`)
                    .then(() => {
                        Swal.fire('Eliminado', 'Ubicación eliminada', 'success');
                        cargarUbicaciones();
                    })
                    .catch(err => Swal.fire('Error', 'No se puede eliminar (probablemente en uso)', 'error'));
            }
        });
    }
    // LOGICA CATALOGO ESPECIFICACIONES (NUEVO)
    // ==========================================
    const catalogoSpecsGlobal = <?= json_encode($catalogo_specs ?? []) ?>;

    document.getElementById("btnGestionarCatalogo")?.addEventListener("click", function() {
        Swal.fire({
            title: 'Configurar Campos Personalizados',
            width: '700px',
            html: `
                <div class="text-start mb-3">
                    <p class="small text-muted mb-3">Defina los atributos técnicos que desea registrar para cada activo (ej. Procesador, RAM, Disco).</p>
                    <button class="btn btn-sm btn-primary mb-3" id="addSpecField">
                        <i class="fas fa-plus me-1"></i> Añadir Nuevo Campo
                    </button>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-striped table-hover mb-0" id="specTable">
                            <thead class="bg-light small fw-bold text-uppercase">
                                <tr>
                                    <th class="ps-3 border-0">Nombre del Campo</th>
                                    <th class="border-0">Tipo de Dato</th>
                                    <th class="border-0 text-end pe-3">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${catalogoSpecsGlobal.map(s => `
                                    <tr data-id="${s.id}">
                                        <td class="ps-3"><input class="form-control form-control-sm spec-name fw-bold" value="${s.campo}"></td>
                                        <td>
                                            <select class="form-select form-select-sm spec-type">
                                                <option value="texto" ${s.tipo == 'texto' ? 'selected' : ''}>Texto Libre</option>
                                                <option value="boolean" ${s.tipo == 'boolean' ? 'selected' : ''}>Sí/No (Checkbox)</option>
                                            </select>
                                        </td>
                                        <td class="text-end pe-3">
                                            <button class="btn btn-sm btn-outline-danger border-0 del-spec" data-id="${s.id}"><i class="fas fa-trash-alt"></i></button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-save me-2"></i> Guardar Cambios',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#10b981',
            didOpen: () => {
                // Añadir nueva fila
                const tbody = document.querySelector("#specTable tbody");
                document.getElementById("addSpecField").addEventListener("click", () => {
                    const row = document.createElement("tr");
                    row.setAttribute("data-id", "new");
                    row.innerHTML = `
                        <td class="ps-3"><input class="form-control form-control-sm spec-name" placeholder="Ej. Memoria RAM"></td>
                        <td>
                            <select class="form-select form-select-sm spec-type">
                                <option value="texto">Texto Libre</option>
                                <option value="boolean">Sí/No (Checkbox)</option>
                            </select>
                        </td>
                        <td class="text-end pe-3"><button class="btn btn-sm btn-outline-danger border-0 del-line"><i class="fas fa-times"></i></button></td>
                    `;
                    tbody.insertBefore(row, tbody.firstChild); // Añadir al principio
                });

                // Eliminar filas nuevas (no guardadas)
                tbody.addEventListener("click", (e) => {
                    if (e.target.closest(".del-line")) {
                        e.target.closest("tr").remove();
                    }
                });

                // Eliminar filas existentes
                tbody.addEventListener("click", (e) => {
                    const btn = e.target.closest(".del-spec");
                    if (btn) {
                        const id = btn.getAttribute("data-id");
                        const row = btn.closest("tr");
                        Swal.fire({
                            title: '¿Archivar campo?',
                            text: 'Se dejará de pedir este campo en nuevos activos.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444',
                            confirmButtonText: 'Sí, eliminar'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                axios.delete(`<?= url('api/catalogo-specs') ?>/${id}`)
                                    .then(() => row.remove())
                                    .catch(() => Swal.fire('Error', 'No se pudo eliminar', 'error'));
                            }
                        });
                    }
                });
            },
            preConfirm: () => {
                const changes = [];
                const rows = document.querySelectorAll("#specTable tbody tr");
                
                rows.forEach(row => {
                    const id = row.getAttribute("data-id");
                    const campo = row.querySelector('.spec-name').value.trim();
                    const tipo = row.querySelector('.spec-type').value;
                    
                    if (campo) {
                        changes.push({ id: id === 'new' ? undefined : id, campo, tipo });
                    }
                });
                
                return changes;
            }
        }).then(result => {
            if (result.isConfirmed) {
                // Guardar cambios en lote (o secuencialmente)
                Swal.fire({ title: 'Guardando...', didOpen: () => Swal.showLoading() });
                
                Promise.all(result.value.map(c => axios.post("<?= url('api/catalogo-specs') ?>", c)))
                    .then(() => {
                        Swal.fire({
                            icon: 'success', 
                            title: 'Configuración Actualizada',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    })
                    .catch(err => Swal.fire('Error', 'Hubo un problema al guardar los cambios', 'error'));
            }
        });
    });
</script>
<?php $scripts = ob_get_clean(); ?>

<?php
$pageTitle = "Gestión de Roles";
$pageSubtitle = "Administra los roles del sistema y sus descripciones.";
?>

<div class="card card-app border-0 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold m-0">Listado de Roles</h5>
        <div class="d-flex gap-2">
            <button class="btn btn-light border" id="btnSync" title="Sincronizar Rutas">
                <i class="fa fa-sync text-primary"></i>
            </button>
            <button class="btn btn-primary" id="btnNuevo">
                <i class="fa fa-plus me-2"></i> Nuevo Rol
            </button>
        </div>
    </div>
    <div class="table-card-container">
        <table id="tabla" class="table table-hover align-middle responsive" style="width:100%">
            <thead class="bg-light">
                <tr>
                    <th class="border-0">ID</th>
                    <th class="border-0">Nombre del Rol</th>
                    <th class="border-0">Descripción</th>
                    <th class="border-0">Fecha Creación</th>
                    <th class="border-0 text-end">Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<?php ob_start(); ?>
<script>
    $(document).ready(function() {
        const table = initDataTable("#tabla", {
            ajax: { url: "<?= url('api/roles') ?>" },
            serverSide: true,
            columns: [
                { data: "id" },
                { 
                    data: "nombre",
                    render: (data) => `<span class="badge bg-primary fs-6">${data}</span>`
                },
                { data: "descripcion" },
                { 
                    data: "created_at",
                    render: (data) => new Date(data).toLocaleDateString()
                },
                {
                    data: "id",
                    className: "text-end",
                    render: (id) => {
                        return `
                            <div class="d-flex justify-content-end gap-1">
                                <a href="<?= url('roles') ?>/${id}/permisos" class="btn btn-sm btn-light border" title="Gestionar Permisos">
                                    <i class="fa fa-shield-alt text-primary"></i>
                                </a>
                                ${dtActionButtons(id, ['edit', 'delete'])}
                            </div>
                        `;
                    }
                }
            ]
        });

        // Eliminar Rol
        $("#tabla").on("click", ".eliminar", function() {
            const id = $(this).data("id");
            deleteRecord("<?= url('api/roles') ?>", table, id);
        });

        // Editar Rol
        $("#tabla").on("click", ".editar", function() {
            const id = $(this).data("id");
            
            // Obtener datos actuales
            axios.get(`<?= url('api/roles') ?>/${id}`)
                .then(response => {
                    const role = response.data.data;
                    
                    Swal.fire({
                        title: "Editar Rol",
                        html: `
                            <div class="mb-3 text-start">
                                <label class="form-label small fw-bold">Nombre del Rol</label>
                                <input id="edit_nombre" class="form-control" value="${role.nombre}" placeholder="Ej. Supervisor">
                            </div>
                            <div class="mb-3 text-start">
                                <label class="form-label small fw-bold">Descripción</label>
                                <textarea id="edit_descripcion" class="form-control" rows="3" placeholder="Descripción breve">${role.descripcion || ''}</textarea>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: "Guardar Cambios",
                        cancelButtonText: "Cancelar",
                        confirmButtonColor: "#4f46e5",
                        preConfirm: () => {
                            const nombre = document.getElementById("edit_nombre").value;
                            const descripcion = document.getElementById("edit_descripcion").value;
                            if (!nombre) {
                                Swal.showValidationMessage("El nombre es obligatorio");
                                return false;
                            }
                            return { nombre, descripcion };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.put(`<?= url('api/roles') ?>/${id}`, result.value)
                                .then(response => {
                                    Swal.fire({ icon: 'success', title: '¡Actualizado!', text: response.data.message, timer: 2000, showConfirmButton: false });
                                    table.ajax.reload();
                                })
                                .catch(error => {
                                    Swal.fire("Error", error.response?.data?.message || "Error al actualizar", "error");
                                });
                        }
                    });
                })
                .catch(error => {
                    Swal.fire("Error", "No se pudo obtener la información del rol", "error");
                });
        });

        // Sincronizar Permisos
        $("#btnSync").click(function() {
            Swal.fire({
                title: '¿Sincronizar Rutas?',
                text: "Se escanearán las rutas del sistema para actualizar el catálogo de permisos.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, sincronizar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: "#4f46e5"
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.post("<?= url('api/roles/sincronizar') ?>")
                        .then(response => {
                            Swal.fire('Éxito', response.data.message, 'success').then(() => {
                                window.location.reload();
                            });
                        })
                        .catch(error => {
                            Swal.fire('Error', 'No se pudo sincronizar', 'error');
                        });
                }
            });
        });

        // Nuevo Rol
        $("#btnNuevo").click(function() {
            Swal.fire({
                title: "Nuevo Rol",
                html: `
                    <div class="mb-3 text-start">
                        <label class="form-label small fw-bold">Nombre del Rol</label>
                        <input id="nombre" class="form-control" placeholder="Ej. Supervisor">
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label small fw-bold">Descripción</label>
                        <textarea id="descripcion" class="form-control" rows="3" placeholder="Descripción breve de los permisos"></textarea>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: "Crear Rol",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#4f46e5",
                preConfirm: () => {
                    const nombre = document.getElementById("nombre").value;
                    const descripcion = document.getElementById("descripcion").value;
                    if (!nombre) {
                        Swal.showValidationMessage("El nombre es obligatorio");
                        return false;
                    }
                    return { nombre, descripcion };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.post("<?= url('api/roles') ?>", result.value)
                        .then(response => {
                            Swal.fire({ icon: 'success', title: '¡Creado!', text: response.data.message, timer: 2000, showConfirmButton: false });
                            table.ajax.reload();
                        })
                        .catch(error => {
                            Swal.fire("Error", error.response?.data?.message || "Error al crear", "error");
                        });
                }
            });
        });
    });
</script>
<?php $scripts = ob_get_clean(); ?>

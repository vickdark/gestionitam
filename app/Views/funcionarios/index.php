<?php
$pageTitle = "Gestión de Funcionarios";
$pageSubtitle = "Administra el personal que tiene asignados los activos tecnológicos.";
?>

<div class="card card-app border-0 p-4 bg-white shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-800 m-0">Listado de Personal</h5>
        <button class="btn btn-primary shadow-sm" id="btnNuevoFuncionario">
            <i class="fas fa-user-plus me-2"></i> Nuevo Funcionario
        </button>
    </div>

    <div class="table-card-container">
        <table id="tablaFuncionarios" class="table table-hover align-middle responsive" style="width:100%">
            <thead class="bg-light">
                <tr>
                    <th class="border-0">Identificación</th>
                    <th class="border-0">Nombre</th>
                    <th class="border-0">Cargo / Dependencia</th>
                    <th class="border-0">Contacto / Ingreso</th>
                    <th class="border-0">Estado</th>
                    <th class="border-0 text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- DataTables Server-Side -->
            </tbody>
        </table>
    </div>
</div>

<?php ob_start(); ?>
<script>
    $(document).ready(function() {
        const table = initDataTable("#tablaFuncionarios", {
            ajax: { url: "<?= url('api/funcionarios') ?>" },
            serverSide: true,
            columns: [
                { data: "identificacion", render: (data) => `<span class="fw-bold">${data}</span>` },
                { data: "nombre" },
                { 
                    data: "cargo",
                    render: (data, type, row) => `
                        <div class="small fw-bold">${data || 'N/A'}</div>
                        <div class="text-muted small">${row.dependencia || ''}</div>
                    `
                },
                { 
                    data: "fecha_ingreso",
                    render: (data) => `<span class="small text-primary fw-bold"><i class="fas fa-calendar-alt me-1"></i> ${data || 'No reg.'}</span>`
                },
                { 
                    data: "estado",
                    render: (data) => `<span class="badge ${data === 'Activo' ? 'bg-success' : 'bg-danger'}">${data}</span>`
                },
                {
                    data: "id",
                    render: (id, type, row) => `
                        <div class="d-flex justify-content-end gap-2">
                            <button class="btn btn-sm btn-outline-primary shadow-none editar" 
                                    data-id="${id}" 
                                    data-json='${JSON.stringify(row)}'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger shadow-none eliminar" data-id="${id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `
                }
            ]
        });

        // Modal Handler Centralizado
        const openModal = (id = null, data = null) => {
            Swal.fire({
                title: id ? "Editar Funcionario" : "Nuevo Funcionario",
                width: '700px',
                html: `
                    <div class="row text-start g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Identificación / Cédula</label>
                            <input id="f_identificacion" class="form-control" value="${data?.identificacion || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nombre Completo</label>
                            <input id="f_nombre" class="form-control" value="${data?.nombre || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Cargo</label>
                            <input id="f_cargo" class="form-control" value="${data?.cargo || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Dependencia / Área</label>
                            <input id="f_dependencia" class="form-control" value="${data?.dependencia || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Teléfono Contacto</label>
                            <input id="f_telefono" class="form-control" value="${data?.telefono || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Fecha de Ingreso</label>
                            <input id="f_fecha_ingreso" type="date" class="form-control" value="${data?.fecha_ingreso || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Estado</label>
                            <select id="f_estado" class="form-select">
                                <option value="Activo" ${data?.estado === 'Activo' ? 'selected' : ''}>Activo</option>
                                <option value="Inactivo" ${data?.estado === 'Inactivo' ? 'selected' : ''}>Inactivo</option>
                            </select>
                        </div>
                    </div>
                `,
                didOpen: () => {
                    // Inicializar select2 dentro del swal si se desea (opcional)
                },
                showCancelButton: true,
                confirmButtonText: id ? "Actualizar" : "Registrar",
                confirmButtonColor: "#4f46e5",
                preConfirm: () => {
                    const payload = {
                        identificacion: document.getElementById('f_identificacion').value,
                        nombre: document.getElementById('f_nombre').value,
                        cargo: document.getElementById('f_cargo').value,
                        dependencia: document.getElementById('f_dependencia').value,
                        telefono: document.getElementById('f_telefono').value,
                        fecha_ingreso: document.getElementById('f_fecha_ingreso').value,
                        estado: document.getElementById('f_estado').value
                    };
                    if(!payload.identificacion || !payload.nombre) {
                        Swal.showValidationMessage("Nombre e Identificación son obligatorios");
                        return false;
                    }
                    return payload;
                }
            }).then((result) => {
                if(result.isConfirmed) {
                    const request = id 
                        ? axios.put(`<?= url('api/funcionarios') ?>/${id}`, result.value)
                        : axios.post("<?= url('api/funcionarios') ?>", result.value);
                    
                    request.then(res => {
                        Swal.fire('Éxito', res.data.message, 'success');
                        table.ajax.reload();
                    }).catch(err => {
                        Swal.fire('Error', err.response?.data?.message || 'Error en la operación', 'error');
                    });
                }
            });
        };

        $("#btnNuevoFuncionario").click(() => openModal());

        $("#tablaFuncionarios").on("click", ".editar", function() {
            const data = $(this).data('json');
            openModal(data.id, data);
        });

        $("#tablaFuncionarios").on("click", ".eliminar", function() {
            const id = $(this).data("id");
            Swal.fire({
                title: '¿Eliminar funcionario?',
                text: "Se eliminará el registro del sistema.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if(result.isConfirmed) {
                    axios.delete(`<?= url('api/funcionarios') ?>/${id}`)
                        .then(res => {
                            Swal.fire('Eliminado', res.data.message, 'success');
                            table.ajax.reload();
                        })
                        .catch(err => {
                            Swal.fire('Error', err.response?.data?.message || 'No se pudo eliminar', 'error');
                        });
                }
            });
        });
    });
</script>
<?php $scripts = ob_get_clean(); ?>

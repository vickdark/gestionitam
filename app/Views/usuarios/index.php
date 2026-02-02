<?php
$pageTitle = "Gestión de Usuarios";
$pageSubtitle = "Administra los usuarios del sistema, sus roles y permisos.";
?>

<div class="card card-app border-0 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold m-0">Listado de Usuarios</h5>
        <button class="btn btn-primary" id="btnNuevo">
            <i class="fa fa-plus me-2"></i> Nuevo Usuario
        </button>
    </div>

    <div class="table-card-container">
        <table id="tabla" class="table table-hover align-middle responsive" style="width:100%">
            <thead class="bg-light">
                <tr>
                    <th class="border-0">ID</th>
                    <th class="border-0">Usuario</th>
                    <th class="border-0">Nickname</th>
                    <th class="border-0">Email</th>
                    <th class="border-0">Teléfono</th>
                    <th class="border-0">Rol</th>
                    <th class="border-0">Vinculación</th>
                    <th class="border-0 text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- DataTables cargará los datos vía AJAX -->
            </tbody>
        </table>
    </div>
</div>

<?php ob_start(); ?>
<script>
    $(document).ready(function() {
        // Inicializar DataTable usando el Helper Global
        const table = initDataTable("#tabla", {
            ajax: { url: "<?= url('api/usuarios') ?>" },
            serverSide: true, // Habilitar procesamiento del lado del servidor
            columns: [
                { data: "id" },
                { 
                    data: null,
                    render: (data, type, row) => {
                        const nameClass = row.activo == 0 ? 'text-muted text-decoration-line-through' : 'fw-bold';
                        const badge = row.activo == 0 ? '<span class="badge bg-secondary ms-2">Inactivo</span>' : '';
                        return `<div class="${nameClass}">${row.nombre}${badge}</div>`;
                    }
                },
                { data: "nickname" },
                { data: "email" },
                { data: "telefono" },
                { 
                    data: "rol",
                    render: (data) => {
                        const style = data === 'Admin' ? 'bg-primary' : 'bg-secondary';
                        return `<span class="badge ${style}">${data}</span>`;
                    }
                },
                {
                    data: "funcionario_nombre",
                    render: (data, type, row) => data 
                        ? `<div class="small fw-bold text-success"><i class="fas fa-id-card me-1"></i> ${data}</div>`
                        : `<span class="text-muted small">Sin vincular</span>`
                },
                {
                    data: null,
                    orderable: false,
                    className: 'text-end',
                    render: (data, type, row) => {
                        const toggleBtn = row.activo == 1 
                            ? `<button class="btn btn-sm btn-warning toggle-status" data-id="${row.id}" data-status="0" title="Deshabilitar usuario"><i class="fas fa-ban me-1"></i> Deshabilitar</button>`
                            : `<button class="btn btn-sm btn-success toggle-status" data-id="${row.id}" data-status="1" title="Habilitar usuario"><i class="fas fa-check me-1"></i> Habilitar</button>`;
                        
                        return `
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-info ver" data-id="${row.id}" title="Ver detalle"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-primary editar" data-id="${row.id}" title="Editar"><i class="fas fa-edit"></i></button>
                                ${toggleBtn}
                            </div>
                        `;
                    }
                }
            ]
        });

        // Evento Ver Detalle
        $("#tabla").on("click", ".ver", function() {
            const row = table.row($(this).closest('tr')).data();
            Swal.fire({
                title: '<span class="fw-bold">Detalle del Usuario</span>',
                html: `
                    <div class="text-start p-2">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="text-xs text-uppercase opacity-50 fw-bold d-block mb-1">Nombre Completo</label>
                                <div class="bg-light p-2 rounded fw-bold text-dark border-start border-primary border-4">${row.nombre}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-xs text-uppercase opacity-50 fw-bold d-block mb-1">Nickname</label>
                                <div class="bg-light p-2 rounded">${row.nickname}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-xs text-uppercase opacity-50 fw-bold d-block mb-1">Rol</label>
                                <div><span class="badge ${row.rol === 'Admin' ? 'bg-primary' : 'bg-secondary'}">${row.rol}</span></div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-xs text-uppercase opacity-50 fw-bold d-block mb-1">Correo Electrónico</label>
                                <div class="bg-light p-2 rounded small">${row.email}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-xs text-uppercase opacity-50 fw-bold d-block mb-1">Teléfono</label>
                                <div class="bg-light p-2 rounded">${row.telefono || 'N/A'}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-xs text-uppercase opacity-50 fw-bold d-block mb-1">Fecha Nacimiento</label>
                                <div class="bg-light p-2 rounded">${row.fecha_nacimiento || 'N/A'}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-xs text-uppercase opacity-50 fw-bold d-block mb-1 text-success">Funcionario Vinculado</label>
                                <div class="bg-light p-2 rounded fw-bold text-success border-start border-success border-4">${row.funcionario_nombre || 'Sin vinculación'}</div>
                            </div>
                        </div>
                    </div>
                `,
                confirmButtonText: "Cerrar",
                confirmButtonColor: "#64748b"
            });
        });

        // Evento Eliminar centralizado
        $("#tabla").on("click", ".eliminar", function() {
            const id = $(this).data("id");
            deleteRecord("<?= url('api/usuarios') ?>", table, id);
        });

        // Evento Editar
        $("#tabla").on("click", ".editar", function() {
            const row = table.row($(this).closest('tr')).data();
            Swal.fire({
                title: '<i class="fas fa-user-edit me-2"></i> Editar Usuario',
                width: '850px',
                padding: '2rem',
                html: `
                    <div class="row text-start g-3" style="min-height: 480px; padding-bottom: 20px;">
                        <div class="col-12 mb-2">
                            <h6 class="border-bottom pb-2 fw-bold text-muted small uppercase"><i class="fas fa-info-circle me-1"></i> Información Básica</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nombre Completo</label>
                            <input id="e_nombre" class="form-control" value="${row.nombre}" placeholder="Nombre del usuario">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nickname</label>
                            <input id="e_nickname" class="form-control" value="${row.nickname}" placeholder="Nombre de acceso">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Correo Electrónico</label>
                            <input id="e_email" class="form-control" type="email" value="${row.email}" placeholder="ejemplo@correo.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nueva Contraseña (Opcional)</label>
                            <input id="e_password" class="form-control" type="password" placeholder="Dejar vacío para no cambiar">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Teléfono</label>
                            <input id="e_telefono" class="form-control" value="${row.telefono || ''}" placeholder="Número de contacto">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Rol</label>
                            <select id="e_role_id" class="form-select">
                                <?php foreach($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>" ${row.rol === '<?= $role['nombre'] ?>' ? 'selected' : ''}><?= $role['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-12 mt-4 mb-2">
                            <h6 class="border-bottom pb-2 fw-bold text-success small uppercase"><i class="fas fa-link me-1"></i> Vinculación de Personal</h6>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-success">Funcionario Vinculado</label>
                            <div class="select2-container-premium">
                                <select id="e_funcionario_id" class="form-select select2-funcionario" style="width: 100%">
                                    <option value="">-- No vincular / Desvincular --</option>
                                </select>
                            </div>
                            <small class="text-muted mt-1 d-block" style="font-size: 0.75rem">Al vincular un funcionario, este podrá firmar documentos y tener activos asignados.</small>
                        </div>
                    </div>
                `,
                didOpen: () => {
                    const select = $('#e_funcionario_id');
                    select.select2({
                        dropdownParent: Swal.getPopup(),
                        theme: 'bootstrap-5',
                        placeholder: 'Buscar funcionario...',
                        allowClear: true,
                        dropdownAutoWidth: true,
                        ajax: {
                            url: "<?= url('api/funcionarios/buscar') ?>",
                            dataType: 'json',
                            delay: 250,
                            cache: true,
                            data: params => ({ 
                                term: params.term || '',
                                exclude_user_id: row.id
                            }),
                            processResults: data => {
                                if (data.error) {
                                    console.error("Select2 Search Error:", data.error);
                                    return { results: [] };
                                }
                                return {
                                    results: Array.isArray(data) ? data.map(f => ({ 
                                        id: f.id, 
                                        text: `${f.nombre} (${f.info})` 
                                    })) : []
                                };
                            }
                        }
                    });

                    // Pre-cargar funcionario actual si existe
                    if (row.funcionario_id) {
                        const option = new Option(row.funcionario_nombre, row.funcionario_id, true, true);
                        select.append(option).trigger('change');
                    }
                },
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-save me-1"></i> Guardar Cambios',
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#4f46e5",
                cancelButtonColor: "#64748b",
                focusConfirm: false,
                preConfirm: () => {
                    return {
                        nombre: document.getElementById('e_nombre').value,
                        nickname: document.getElementById('e_nickname').value,
                        email: document.getElementById('e_email').value,
                        password: document.getElementById('e_password').value,
                        telefono: document.getElementById('e_telefono').value,
                        role_id: document.getElementById('e_role_id').value,
                        funcionario_id: document.getElementById('e_funcionario_id').value
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.put("<?= url('api/usuarios') ?>/" + row.id, result.value)
                        .then(res => {
                            Swal.fire("Éxito", res.data.message, "success");
                            table.ajax.reload();
                        })
                        .catch(err => Swal.fire("Error", err.response?.data?.message || "Error", "error"));
                }
            });
        });

        // Evento Toggle Status (Deshabilitar/Habilitar)
        $("#tabla").on("click", ".toggle-status", function() {
            const id = $(this).data('id');
            const newStatus = $(this).data('status');
            const action = newStatus == 0 ? 'deshabilitar' : 'habilitar';
            const actionCap = newStatus == 0 ? 'Deshabilitar' : 'Habilitar';

            Swal.fire({
                title: `¿${actionCap} usuario?`,
                html: `¿Estás seguro de que deseas <strong>${action}</strong> este usuario?<br><small class="text-muted">Los datos se conservarán en el sistema.</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: `Sí, ${action}`,
                cancelButtonText: 'Cancelar',
                confirmButtonColor: newStatus == 0 ? '#f59e0b' : '#10b981',
                cancelButtonColor: '#64748b'
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.delete("<?= url('api/usuarios') ?>/" + id)
                        .then(res => {
                            Swal.fire("Éxito", res.data.message, "success");
                            table.ajax.reload();
                        })
                        .catch(err => Swal.fire("Error", err.response?.data?.message || "Error al cambiar estado", "error"));
                }
            });
        });

        $("#btnNuevo").click(function() {
            Swal.fire({
                title: '<i class="fas fa-user-plus me-2"></i> Nuevo Usuario',
                width: '850px',
                padding: '2rem',
                html: `
                    <div class="row text-start g-3" style="min-height: 480px; padding-bottom: 20px;">
                        <div class="col-12 mb-2">
                            <h6 class="border-bottom pb-2 fw-bold text-muted small uppercase"><i class="fas fa-info-circle me-1"></i> Información Básica</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nombre Completo</label>
                            <input id="nombre" class="form-control" placeholder="Ej. Juan Pérez">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nickname</label>
                            <input id="nickname" class="form-control" placeholder="Ej. juanito">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Correo Electrónico</label>
                            <input id="email" class="form-control" type="email" placeholder="juan@mail.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Contraseña</label>
                            <input id="password" class="form-control" type="password" placeholder="********">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Teléfono</label>
                            <input id="telefono" class="form-control" placeholder="Ej. 123456789">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Fecha de Nacimiento</label>
                            <input id="fecha_nacimiento" class="form-control" type="date">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Rol del Usuario</label>
                            <select id="role_id" class="form-select">
                                <option value="" selected disabled>Seleccione un rol...</option>
                                <?php foreach($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>"><?= $role['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 mt-4 mb-2">
                            <h6 class="border-bottom pb-2 fw-bold text-success small uppercase"><i class="fas fa-link me-1"></i> Vinculación de Personal</h6>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-success">Vincular a Funcionario (Opcional)</label>
                            <div class="select2-container-premium">
                                <select id="funcionario_id" class="form-select select2-funcionario" style="width: 100%">
                                    <option value="">-- No vincular --</option>
                                </select>
                            </div>
                            <small class="text-muted mt-1 d-block" style="font-size: 0.75rem">Permite asociar este usuario con un empleado físico para gestión de activos.</small>
                        </div>
                    </div>
                `,
                didOpen: () => {
                    $('#funcionario_id').select2({
                        dropdownParent: Swal.getPopup(),
                        theme: 'bootstrap-5',
                        placeholder: 'Buscar por nombre o identificación...',
                        allowClear: true,
                        ajax: {
                            url: "<?= url('api/funcionarios/buscar') ?>",
                            dataType: 'json',
                            delay: 250,
                            cache: true,
                            data: params => ({ term: params.term || '' }),
                            processResults: data => {
                                if (data.error) {
                                    console.error("Select2 Search Error:", data.error);
                                    return { results: [] };
                                }
                                return {
                                    results: Array.isArray(data) ? data.map(f => ({ 
                                        id: f.id, 
                                        text: `${f.nombre} (${f.info})` 
                                    })) : []
                                };
                            }
                        }
                    });
                },
                showCancelButton: true,
                confirmButtonText: "Crear Usuario",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#4f46e5",
                focusConfirm: false,
                preConfirm: () => {
                    const data = {
                        nombre: document.getElementById('nombre').value,
                        nickname: document.getElementById('nickname').value,
                        email: document.getElementById('email').value,
                        password: document.getElementById('password').value,
                        telefono: document.getElementById('telefono').value,
                        fecha_nacimiento: document.getElementById('fecha_nacimiento').value,
                        role_id: document.getElementById('role_id').value,
                        funcionario_id: document.getElementById('funcionario_id').value
                    };

                    if(!data.nombre || !data.nickname || !data.email || !data.password || !data.role_id) {
                        Swal.showValidationMessage("Por favor rellena los campos obligatorios");
                        return false;
                    }

                    return data;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.post("<?= url('api/usuarios') ?>", result.value)
                        .then(response => {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Creado!',
                                text: response.data.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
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

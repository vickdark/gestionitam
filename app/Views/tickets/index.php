<?php
$pageTitle = "Bandeja de Mesa de Ayuda";
$pageSubtitle = "Gestiona y resuelve las solicitudes técnicas de los funcionarios.";
?>

<div class="card card-app border-0 p-4 bg-white shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold m-0 text-dark">Tickets Pendientes</h5>
            <p class="text-muted small mb-0">Gestión de solicitudes y cumplimiento de SLAs.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-secondary" onclick="abrirConfigSLA()">
                <i class="fas fa-clock me-1"></i> Configurar SLAs
            </button>
            <select id="filtroEstado" class="form-select form-select-sm" style="width: 150px;">
                <option value="">Todos los estados</option>
                <option value="Abierto" selected>Abierto</option>
                <option value="En Proceso">En Proceso</option>
                <option value="Resuelto">Resuelto</option>
                <option value="Cerrado">Cerrado</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table id="tablaTickets" class="table table-hover align-middle" style="width:100%">
            <thead class="bg-light">
                <tr>
                    <th>ID</th>
                    <th>Funcionario</th>
                    <th>Asunto</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Técnico</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<?php ob_start(); ?>
<script>
$(document).ready(function() {
    const table = initDataTable('#tablaTickets', {
        ajax: { 
            url: "<?= url('api/tickets') ?>",
            data: function(d) {
                d.estado = $('#filtroEstado').val();
            }
        },
        serverSide: true,
        columns: [
            { data: "id" },
            { 
                data: "funcionario_nombre",
                render: data => `<div class="fw-bold">${data}</div>`
            },
            { 
                data: "asunto",
                render: (data, type, row) => `
                    <div class="fw-bold text-primary">${data}</div>
                    <div class="small text-muted">${row.activo_nombre ? '<i class=\"fas fa-laptop me-1\"></i> '+row.activo_nombre : 'General'}</div>
                `
            },
            { 
                data: "prioridad",
                render: data => {
                    const colors = {
                        'Baja': 'text-info',
                        'Media': 'text-primary',
                        'Alta': 'text-warning',
                        'Crítica': 'text-danger'
                    };
                    return `<span class="fw-bold small ${colors[data]}"><i class="fas fa-circle me-1" style="font-size: 0.5rem"></i> ${data}</span>`;
                }
            },
            { 
                data: "estado",
                render: data => {
                    const badges = {
                        'Abierto': 'bg-info',
                        'En Proceso': 'bg-warning',
                        'Resuelto': 'bg-success',
                        'Cerrado': 'bg-secondary'
                    };
                    return `<span class="badge ${badges[data]}">${data}</span>`;
                }
            },
            { 
                data: "tecnico_nombre",
                render: (data, type, row) => data ? `<span class="small fw-bold text-muted"><i class="fas fa-user-check me-1"></i> ${data}</span>` : `<span class="badge bg-light text-dark border small">Sin asignar</span>`
            },
            {
                data: "id",
                render: id => `
                    <div class="text-end">
                        <button class="btn btn-sm btn-primary gestionar" data-id="${id}">
                            <i class="fas fa-tools me-1"></i> Gestionar
                        </button>
                    </div>
                `
            }
        ]
    });

    $('#filtroEstado').change(() => table.ajax.reload());

    $('#tablaTickets').on('click', '.gestionar', function() {
        const row = table.row($(this).closest('tr')).data();
        
        Swal.fire({
            title: 'Gestionar Ticket #' + row.id,
            width: '700px',
            html: `
                <div class="text-start p-2">
                    <div class="bg-light p-3 rounded mb-3 border-start border-4 border-primary shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="mb-0 small fw-bold text-muted">Solicitado por: ${row.funcionario_nombre}</p>
                            <span class="small text-muted">${new Date(row.created_at).toLocaleDateString()}</span>
                        </div>
                        <h6 class="fw-bold mb-2 text-dark">${row.asunto}</h6>
                        <p class="mb-0 small text-secondary" style="white-space: pre-wrap;">${row.descripcion}</p>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase opacity-75">Responsable / Técnico Asignado</label>
                        <div class="d-flex gap-2 align-items-center mb-1">
                            <select id="sw_usuario_asignado_id" class="form-select select2-tecnicos">
                                ${row.usuario_asignado_id ? `<option value="${row.usuario_asignado_id}" selected>${row.tecnico_nombre}</option>` : '<option value="">-- Sin asignar / Seleccionar técnico --</option>'}
                            </select>
                            ${!row.usuario_asignado_id ? 
                                `<button type="button" class="btn btn-sm btn-success text-nowrap" id="btnAutoAsignar">
                                    <i class="fas fa-hand-pointer me-1"></i> Asignarme a mí
                                </button>` : ''}
                        </div>
                        <div class="small text-muted italic">Cambia el responsable seleccionando otro usuario de la lista.</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Prioridad</label>
                            <select id="sw_prioridad" class="form-select">
                                <option value="Baja" ${row.prioridad === 'Baja' ? 'selected' : ''}>Baja</option>
                                <option value="Media" ${row.prioridad === 'Media' ? 'selected' : ''}>Media</option>
                                <option value="Alta" ${row.prioridad === 'Alta' ? 'selected' : ''}>Alta</option>
                                <option value="Crítica" ${row.prioridad === 'Crítica' ? 'selected' : ''}>Crítica</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Estado</label>
                            <select id="sw_estado" class="form-select">
                                <option value="Abierto" ${row.estado === 'Abierto' ? 'selected' : ''}>Abierto</option>
                                <option value="En Proceso" ${row.estado === 'En Proceso' ? 'selected' : ''}>En Proceso</option>
                                <option value="Resuelto" ${row.estado === 'Resuelto' ? 'selected' : ''}>Resuelto</option>
                                <option value="Cerrado" ${row.estado === 'Cerrado' ? 'selected' : ''}>Cerrado</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p class="mb-1 small fw-bold text-muted">Evidencia del Funcionario</p>
                        ${row.evidencia_funcionario ? 
                            `<a href="<?= url('') ?>/${row.evidencia_funcionario}" target="_blank" class="btn btn-sm btn-outline-primary border-dashed w-100">
                                <i class="fas fa-file-image me-1"></i> Ver archivo enviado por funcionario
                            </a>` : 
                            '<div class="p-2 border rounded small text-muted text-center italic bg-light">No se adjuntó evidencia inicial</div>'}
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-primary">Respuesta Técnica / Solución</label>
                        <textarea id="sw_respuesta" class="form-control" rows="4" placeholder="Escribe aquí la respuesta para el funcionario...">${row.respuesta_tecnica || ''}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Adjuntar Evidencia Técnica (Opcional)</label>
                        <input type="file" id="sw_evidencia_tecnico" class="form-control form-control-sm" accept="image/*,.pdf,.zip">
                        ${row.evidencia_tecnico ? `<div class="mt-1 small"><a href="<?= url('') ?>/${row.evidencia_tecnico}" target="_blank" class="text-success fw-bold"><i class="fas fa-check-circle"></i> Ya existe un archivo adjunto (Ver)</a></div>` : ''}
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-save me-1"></i> Guardar cambios',
            confirmButtonColor: '#4f46e5',
            didOpen: () => {
                // Inicializar Select2 para búsqueda de técnicos
                $('.select2-tecnicos').select2({
                    theme: 'bootstrap-5',
                    dropdownParent: $('.swal2-container'),
                    ajax: {
                        url: "<?= url('api/usuarios/buscar') ?>",
                        dataType: 'json',
                        delay: 250,
                        data: params => ({ q: params.term }),
                        processResults: data => ({
                            results: data.map(u => ({ id: u.id, text: `${u.nombre} (${u.rol})` }))
                        })
                    }
                });

                const btn = document.getElementById('btnAutoAsignar');
                if(btn) {
                    btn.onclick = () => {
                        const myId = "<?= $_SESSION['user_id'] ?>";
                        const myName = "<?= $_SESSION['user_name'] ?>";
                        
                        // Actualizar visualmente el select2 antes de guardar
                        const newOption = new Option(myName, myId, true, true);
                        $('.select2-tecnicos').append(newOption).trigger('change');
                        $('#sw_estado').val('En Proceso');
                        
                        btn.disabled = true;
                        btn.innerHTML = '<i class="fas fa-check"></i> Asignado';
                    };
                }
            },
            preConfirm: () => {
                return {
                    usuario_asignado_id: document.getElementById('sw_usuario_asignado_id').value,
                    prioridad: document.getElementById('sw_prioridad').value,
                    estado: document.getElementById('sw_estado').value,
                    respuesta_tecnica: document.getElementById('sw_respuesta').value,
                    evidencia_tecnico: document.getElementById('sw_evidencia_tecnico').files[0],
                    responder: true
                };
            }
        }).then(result => {
            if (result.isConfirmed) {
                const fd = new FormData();
                fd.append('usuario_asignado_id', result.value.usuario_asignado_id);
                fd.append('prioridad', result.value.prioridad);
                fd.append('estado', result.value.estado);
                fd.append('respuesta_tecnica', result.value.respuesta_tecnica);
                fd.append('responder', result.value.responder);
                if (result.value.evidencia_tecnico) {
                    fd.append('evidencia_tecnico', result.value.evidencia_tecnico);
                }

                Swal.fire({
                    title: 'Actualizando...',
                    didOpen: () => Swal.showLoading(),
                    allowOutsideClick: false
                });

                axios.post("<?= url('api/tickets') ?>/" + row.id, fd, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                })
                    .then(res => {
                        Swal.fire('¡Éxito!', res.data.message, 'success');
                        table.ajax.reload();
                    })
                    .catch(err => Swal.fire('Error', 'No se pudo actualizar', 'error'));
            }
        });
    });
});

/**
 * Abre el panel de configuración de SLAs
 */
async function abrirConfigSLA() {
    try {
        const res = await axios.get("<?= url('api/tickets-sla') ?>");
        const slas = res.data;

        let html = `
            <div class="table-responsive">
                <table class="table table-sm small align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Prioridad</th>
                            <th>T. Respuesta (h)</th>
                            <th>T. Resolución (h)</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        slas.forEach(sla => {
            html += `
                <tr>
                    <td class="fw-bold fw-bold" style="color: ${sla.color}">${sla.prioridad}</td>
                    <td><input type="number" id="tr_${sla.prioridad}" class="form-control form-control-sm" value="${sla.tiempo_respuesta_horas}"></td>
                    <td><input type="number" id="tres_${sla.prioridad}" class="form-control form-control-sm" value="${sla.tiempo_resolucion_horas}"></td>
                    <td>
                        <button class="btn btn-xs btn-primary" onclick="guardarSLA('${sla.prioridad}')">
                            <i class="fas fa-save"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        html += `</tbody></table></div>`;

        Swal.fire({
            title: 'Configuración de Tiempos (SLA)',
            html: html,
            width: '600px',
            showConfirmButton: false,
            showCloseButton: true
        });

    } catch (e) {
        Swal.fire('Error', 'No se pudieron cargar los SLAs', 'error');
    }
}

async function guardarSLA(prioridad) {
    const tr = document.getElementById('tr_' + prioridad).value;
    const tres = document.getElementById('tres_' + prioridad).value;

    try {
        await axios.post("<?= url('api/tickets-sla') ?>", {
            prioridad: prioridad,
            tiempo_respuesta_horas: tr,
            tiempo_resolucion_horas: tres
        });
        Swal.fire({
            toast: true, position: 'top-end', icon: 'success', title: 'SLA de ' + prioridad + ' actualizado', showConfirmButton: false, timer: 3000
        });
    } catch (e) {
        Swal.fire('Error', 'No se pudo guardar', 'error');
    }
}
</script>
<?php $scripts = ob_get_clean(); ?>

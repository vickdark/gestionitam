<?php
$pageTitle = "Mis Solicitudes de Soporte";
$pageSubtitle = "Genera y revisa el estado de tus requerimientos técnicos.";
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-app border-0 p-4 bg-white shadow-sm h-100">
            <h5 class="fw-bold mb-4">Nueva Solicitud</h5>
            <form id="formTicket">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Asunto</label>
                    <input type="text" id="asunto" class="form-control" placeholder="Ej: Problemas con mi laptop" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-primary"><i class="fas fa-laptop me-1"></i> Activo Relacionado</label>
                    <select id="activo_id" class="form-select border-primary-light">
                        <option value="">-- No aplica / Otro --</option>
                        <?php foreach($activosAsignados as $activo): ?>
                            <option value="<?= $activo['id'] ?>"><?= $activo['nombre'] ?> (<?= $activo['codigo_inventario'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Prioridad Estimada</label>
                    <select id="prioridad" class="form-select">
                        <option value="Baja">Baja - Puede esperar</option>
                        <option value="Media" selected>Media - Normal</option>
                        <option value="Alta">Alta - Afecta mi trabajo</option>
                        <option value="Crítica">Crítica - No puedo trabajar</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Descripción del Problema</label>
                    <textarea id="descripcion" class="form-control" rows="4" placeholder="Describe detalladamente qué sucede..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-primary"><i class="fas fa-camera me-1"></i> Adjuntar Evidencia</label>
                    <input type="file" id="evidencia_funcionario" class="form-control form-control-sm" accept="image/*,.pdf">
                    <div class="small text-muted mt-1" style="font-size: 0.7rem;">Opcional: Captura de pantalla o documento.</div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                    <i class="fas fa-paper-plane me-2"></i> Enviar Solicitud
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-app border-0 p-4 bg-white shadow-sm h-100">
            <h5 class="fw-bold mb-4">Mis Tickets Recientes</h5>
            <div class="table-responsive">
                <table id="tablaMisTickets" class="table table-hover align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Asunto</th>
                            <th>Estado</th>
                            <th>Prioridad</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
$(document).ready(function() {

    const table = initDataTable('#tablaMisTickets', {
        ajax: { url: "<?= url('api/tickets/propios') ?>" },
        serverSide: true,
        columns: [
            { 
                data: "created_at",
                render: data => `<span class="small text-muted">${new Date(data).toLocaleDateString()}</span>`
            },
            { 
                data: "asunto",
                render: (data, type, row) => `
                    <div class="fw-bold">${data}</div>
                    <div class="small text-muted text-truncate" style="max-width: 200px;">${row.descripcion}</div>
                `
            },
            { 
                data: "estado",
                render: data => {
                    const colors = {
                        'Abierto': 'bg-info',
                        'En Proceso': 'bg-warning',
                        'Resuelto': 'bg-success',
                        'Cerrado': 'bg-secondary'
                    };
                    return `<span class="badge ${colors[data] || 'bg-secondary'}">${data}</span>`;
                }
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
                data: "id",
                render: id => `
                    <div class="text-end">
                        <button class="btn btn-sm btn-light border ver-detalle" data-id="${id}">
                            <i class="fas fa-eye text-primary"></i>
                        </button>
                    </div>
                `
            }
        ]
    });

    $('#formTicket').submit(function(e) {
        e.preventDefault();
        
        const fd = new FormData();
        fd.append('asunto', $('#asunto').val());
        fd.append('activo_id', $('#activo_id').val() || '');
        fd.append('prioridad', $('#prioridad').val());
        fd.append('descripcion', $('#descripcion').val());
        
        const file = $('#evidencia_funcionario')[0].files[0];
        if (file) fd.append('evidencia_funcionario', file);

        Swal.fire({
            title: 'Enviando solicitud...',
            didOpen: () => Swal.showLoading(),
            allowOutsideClick: false
        });

        axios.post("<?= url('api/tickets') ?>", fd, {
            headers: { 'Content-Type': 'multipart/form-data' }
        })
            .then(res => {
                Swal.fire('¡Enviado!', res.data.message, 'success');
                $('#formTicket')[0].reset();
                $('.select2-activos').val(null).trigger('change');
                table.ajax.reload();
            })
            .catch(err => Swal.fire('Error', err.response?.data?.message || 'Error al enviar', 'error'));
    });

    $('#tablaMisTickets').on('click', '.ver-detalle', function() {
        const data = table.row($(this).closest('tr')).data();
        
        const statusBadges = {
            'Abierto': 'bg-info',
            'En Proceso': 'bg-warning',
            'Resuelto': 'bg-success',
            'Cerrado': 'bg-secondary'
        };

        const getUrl = path => "<?= url('') ?>/" + path;

        Swal.fire({
            title: '<i class="fas fa-ticket-alt me-2 text-primary"></i> Detalle de Solicitud',
            width: '600px',
            html: `
                <div class="text-start p-2">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge ${statusBadges[data.estado]} fs-6">${data.estado}</span>
                        <span class="text-muted small">${new Date(data.created_at).toLocaleString()}</span>
                    </div>
                    
                    <h6 class="fw-bold border-bottom pb-2">Información del Ticket</h6>
                    <div class="mb-3">
                        <label class="text-xs text-uppercase opacity-50 fw-bold d-block mb-1">Asunto</label>
                        <div class="p-2 bg-light rounded">${data.asunto}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-xs text-uppercase opacity-50 fw-bold d-block mb-1">Descripción</label>
                        <div class="p-2 bg-light rounded" style="white-space: pre-wrap;">${data.descripcion}</div>
                        ${data.evidencia_funcionario ? `
                            <div class="mt-2 text-end">
                                <a href="${getUrl(data.evidencia_funcionario)}" target="_blank" class="btn btn-sm btn-outline-primary border-dashed">
                                    <i class="fas fa-paperclip me-1"></i> Ver evidencia enviada
                                </a>
                            </div>
                        ` : ''}
                    </div>

                    <h6 class="fw-bold border-bottom pb-2 mt-4 text-primary">Respuesta de Soporte Técnico</h6>
                    <div class="p-3 bg-primary-light rounded border-start border-primary border-4 shadow-sm">
                        ${data.respuesta_tecnica 
                            ? `<div>${data.respuesta_tecnica}</div>
                               ${data.evidencia_tecnico ? `
                                   <div class="mt-3 text-end">
                                       <a href="${getUrl(data.evidencia_tecnico)}" target="_blank" class="btn btn-xs btn-primary">
                                           <i class="fas fa-file-download me-1"></i> Descargar anexo técnico
                                       </a>
                                   </div>
                               ` : ''}
                               <div class="mt-2 small text-muted text-end border-top pt-1 mt-3" style="font-size: 0.7rem">
                                    Atendido por: <b>${data.tecnico_nombre || 'Soporte Técnico'}</b>
                               </div>` 
                            : '<i class="text-muted italic">Tu solicitud está en lista de espera. Pronto un técnico te dará una respuesta.</i>'}
                    </div>
                    
                    ${data.fecha_cierre ? `
                    <div class="mt-4 text-end opacity-50" style="font-size: 0.65rem">
                        <i class="fas fa-check-double text-success me-1"></i> CASO CERRADO EL: ${new Date(data.fecha_cierre).toLocaleString()}
                    </div>` : ''}
                </div>
            `,
            confirmButtonText: "Cerrar",
            confirmButtonColor: "#64748b"
        });
    });
});
</script>
<?php $scripts = ob_get_clean(); ?>

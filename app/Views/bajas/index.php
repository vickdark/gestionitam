<?php 
$pageTitle = "Gestión de Bajas";
$pageSubtitle = "Administra los activos retirados definitivamente del inventario.";
?>

<div class="card card-app border-0 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold m-0">Listado de Bajas Definitivas</h5>
        <button class="btn btn-danger" onclick="showNewBajaModal()">
            <i class="fas fa-minus-circle me-2"></i> Procesar Nueva Baja
        </button>
    </div>

    <div class="table-card-container">
        <table id="bajasTable" class="table table-hover align-middle mb-0" style="width:100%">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Activo</th>
                    <th>Cód. Inventario</th>
                    <th>Fecha Baja</th>
                    <th>Motivo</th>
                    <th>Responsable</th>
                    <th class="text-end pe-4">Acciones</th>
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
const isPureUser = <?= isset($isPureUser) && $isPureUser ? 'true' : 'false' ?>;

$(document).ready(function() {
    const table = initDataTable("#bajasTable", {
        ajax: { url: "<?= url('api/bajas') ?>" },
        serverSide: true,
        columns: [
            { 
                data: 'activo_nombre',
                render: function(data, type, row) {
                    return `<div class="fw-bold">${data}</div>`;
                }
            },
            { 
                data: 'codigo_inventario',
                render: function(data) {
                    return `<span class="badge bg-light text-dark border">${data}</span>`;
                }
            },
            { 
                data: 'fecha_baja',
                render: function(data) {
                    return moment(data).format('DD/MM/YYYY HH:mm');
                }
            },
            { 
                data: 'motivo',
                render: function(data) {
                    let color = 'bg-secondary';
                    if (data === 'Daño Irreparable') color = 'bg-danger';
                    if (data === 'Robo') color = 'bg-dark';
                    if (data === 'Obsolescencia') color = 'bg-warning text-dark';
                    return `<span class="badge ${color} rounded-pill">${data}</span>`;
                }
            },
            { data: 'usuario_nombre' },
            {
                data: null,
                className: 'text-end pe-4',
                orderable: false,
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-sm btn-light rounded-circle hover-lift" onclick="viewBajaDetails(${row.id})" title="Ver Detalles">
                            <i class="fas fa-eye text-primary"></i>
                        </button>
                        ${row.acta_pdf ? 
                            `<a href="<?= url('') ?>${row.acta_pdf}" target="_blank" class="btn btn-sm btn-light rounded-circle hover-lift" title="Ver Acta PDF">
                                <i class="fas fa-file-pdf text-danger"></i>
                            </a>` : 
                            (isPureUser ? `<a href="<?= url('bajas/firmar') ?>/${row.id}" class="btn btn-sm btn-light rounded-circle hover-lift" title="Firmar Acta">
                                <i class="fas fa-signature text-success"></i>
                            </a>` : '')
                        }
                    `;
                }
            }
        ]
    });

    window.refreshBajasTable = () => table.ajax.reload();
});

function viewBajaDetails(id) {
    const table = $('#bajasTable').DataTable();
    const data = table.rows().data().toArray().find(r => r.id == id);
    
    if (data) {
        Swal.fire({
            title: 'Detalles de Baja',
            html: `
                <div class="text-start">
                    <div class="row mb-3">
                        <div class="col-6">
                            <p class="mb-1 fw-bold small text-muted">ACTIVO</p>
                            <p class="mb-0">${data.activo_nombre}</p>
                            <p class="small text-muted">${data.codigo_inventario}</p>
                        </div>
                        <div class="col-6">
                            <p class="mb-1 fw-bold small text-muted">FECHA BAJA</p>
                            <p class="mb-0">${moment(data.fecha_baja).format('DD/MM/YYYY HH:mm')}</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <p class="mb-1 fw-bold small text-muted">MOTIVO Y RESPONSABLE</p>
                        <span class="badge bg-danger mb-2">${data.motivo}</span>
                        <p class="mb-0 small">Procesado por: <b>${data.usuario_nombre}</b></p>
                    </div>
                    ${data.evidencia_url ? `
                    <div class="mb-3">
                        <p class="mb-1 fw-bold small text-muted">EVIDENCIA</p>
                        <a href="${data.evidencia_url}" target="_blank" class="btn btn-sm btn-outline-primary py-1">
                            <i class="fas fa-external-link-alt me-1"></i> Ver Documento / Link
                        </a>
                    </div>` : ''}
                    <div class="mb-3">
                        <p class="mb-1 fw-bold small text-muted">MOTIVACIÓN / DESCRIPCIÓN</p>
                        <div class="bg-light p-2 rounded small border">${data.descripcion || 'Sin observaciones adicionales.'}</div>
                    </div>
                    <div class="text-center mt-4">
                        <p class="mb-1 fw-bold small text-muted">FIRMA TÉCNICA</p>
                        ${data.firma_tecnico ? `<img src="${data.firma_tecnico}" class="img-fluid border rounded bg-white shadow-sm" style="max-height: 120px;">` : '<p class="text-muted small italic">Pendiente de firma</p>'}
                    </div>
                </div>
            `,
            icon: 'info'
        });
    }
}

function showNewBajaModal() {
    Swal.fire({
        title: '<i class="fas fa-minus-circle text-danger me-2"></i> Procesar Baja Definitiva',
        width: '650px',
        html: `
            <div class="text-start p-2">
                <div class="alert alert-warning small py-2 mb-4">
                    <i class="fas fa-exclamation-triangle me-2"></i> 
                    Esta acción marcará el equipo como <b>Inactivo</b>.
                </div>
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Seleccionar Activo</label>
                        <select id="b_activo_id" class="form-select select2-activo" style="width: 100%"></select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Motivo de la Baja</label>
                        <select id="b_motivo" class="form-select">
                            <option value="">-- Seleccionar --</option>
                            <option value="Daño Irreparable">Daño Irreparable</option>
                            <option value="Obsolescencia">Obsolescencia</option>
                            <option value="Robo">Robo / Pérdida</option>
                            <option value="Venta">Venta</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Evidencia / Link Documento (Opcional)</label>
                    <input type="text" id="b_evidencia" class="form-control form-control-sm" placeholder="URL de la denuncia, foto o documento técnico...">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Observaciones</label>
                    <textarea id="b_descripcion" class="form-control" rows="2" placeholder="Detalles adicionales..."></textarea>
                </div>
            </div>
        `,
        didOpen: () => {
            // Select2
            $('#b_activo_id').select2({
                dropdownParent: Swal.getPopup(),
                theme: 'bootstrap-5',
                placeholder: 'Buscar activo...',
                ajax: {
                    url: "<?= url('api/activos') ?>",
                    dataType: 'json',
                    delay: 250,
                    data: params => ({ search: { value: params.term }, start: 0, length: 20 }),
                    processResults: data => ({
                        results: data.data.filter(a => a.estado !== 'Baja').map(a => ({
                            id: a.id,
                            text: `${a.codigo_inventario} - ${a.nombre}`
                        }))
                    })
                }
            });
        },
        showCancelButton: true,
        confirmButtonText: 'Confirmar Baja y Guardar',
        confirmButtonColor: '#dc3545',
        showLoaderOnConfirm: true,
        preConfirm: () => {
            const activo_id = $('#b_activo_id').val();
            const motivo = document.getElementById('b_motivo').value;
            const descripcion = document.getElementById('b_descripcion').value;
            const evidencia_url = document.getElementById('b_evidencia').value;
            
            if (!activo_id || !motivo) {
                Swal.showValidationMessage('Activo y motivo son obligatorios');
                return false;
            }

            return axios.post("<?= url('api/bajas') ?>", { 
                activo_id, motivo, descripcion, evidencia_url
            })
                .then(res => res.data)
                .catch(err => {
                    Swal.showValidationMessage(err.response?.data?.message || 'Error al procesar');
                });
        }
    }).then(result => {
        if (result.isConfirmed) {
            const data = result.value;
            Swal.fire({
                title: '¡Éxito!',
                text: 'El activo ha sido dado de baja. ¿Deseas generar el acta de baja firmada ahora?',
                icon: 'success',
                showCancelButton: true,
                confirmButtonText: 'Sí, generar acta',
                cancelButtonText: 'Después',
                confirmButtonColor: '#198754'
            }).then((r) => {
                if (r.isConfirmed && isPureUser) {
                    window.location.href = "<?= url('bajas/firmar') ?>/" + data.id;
                } else {
                    refreshBajasTable();
                }
            });
        }
    });
}

function clearActaPad() {
    if (window.actaPad) window.actaPad.clear();
}
</script>

<style>
    .select2-container { z-index: 10000 !important; }
    #bajasTable td { padding: 1rem 0.5rem; }
    .bg-info-light { background-color: rgba(13, 202, 240, 0.1); }
</style>

<?php $scripts = ob_get_clean(); ?>

<?php
$pageTitle = "Auditoría de Mantenimientos";
$pageSubtitle = "Historial completo de intervenciones técnicas, preventivas y correctivas.";
?>

<div class="card card-app border-0 p-4 bg-white shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-800 m-0">Bitácora de Soporte Técnico</h5>
        <div class="d-flex gap-2">
            <a href="<?= url('mantenimientos/calendario') ?>" class="btn btn-outline-primary shadow-sm">
                <i class="fas fa-calendar-alt me-2"></i>Ver Calendario
            </a>
            <button class="btn btn-dark shadow-sm" id="btnNuevoManto">
                <i class="fas fa-tools me-2"></i> Registrar Intervención
            </button>
        </div>
    </div>

    <div class="table-card-container">
        <table id="tablaManto" class="table table-hover align-middle responsive" style="width:100%">
            <thead class="bg-light">
                <tr>
                    <th class="border-0">Fecha</th>
                    <th class="border-0">Activo / Código</th>
                    <th class="border-0">Tipo</th>
                    <th class="border-0">Estado</th>
                    <th class="border-0">Técnico</th>
                    <th class="border-0">Descripción</th>
                    <th class="border-0 text-end">Costo</th>
                    <th class="border-0 text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- Carga vía DataTables Server-Side -->
            </tbody>
        </table>
    </div>
</div>

<?php ob_start(); ?>
<script>
    $(document).ready(function() {
        const table = initDataTable("#tablaManto", {
            ajax: { url: "<?= url('api/mantenimientos') ?>" },
            serverSide: true,
            columns: [
                { 
                    data: "fecha_mantenimiento",
                    render: (data) => `<span class="small fw-bold text-muted">${data}</span>`
                },
                { 
                    data: "activo_nombre",
                    render: (data, type, row) => `
                        <div>
                            <div class="fw-bold mb-0">${data}</div>
                            <small class="badge bg-light text-dark border">${row.codigo_inventario}</small>
                        </div>
                    `
                },
                { 
                    data: "tipo",
                    render: (data) => {
                        let badge = 'bg-info';
                        if(data === 'Correctivo') badge = 'bg-danger';
                        if(data === 'Auditoría') badge = 'bg-dark';
                        return `<span class="badge ${badge}">${data}</span>`;
                    }
                },
                { 
                    data: "estado",
                    render: (data, type, row) => {
                        let badge = 'bg-success';
                        let icon = 'fa-check-circle';
                        if(data === 'Pendiente') {
                            badge = 'bg-primary';
                            icon = 'fa-clock';
                        } else if(data === 'Cancelado') {
                            badge = 'bg-secondary';
                            icon = 'fa-times-circle';
                        }
                        
                        let html = `<span class="badge ${badge}"><i class="fas ${icon} me-1"></i>${data}</span>`;
                        
                        // Validar si faltan firmas (si es Realizado y no tiene PDF)
                        if(data === 'Realizado' && !row.acta_pdf) {
                            html += `<div class="mt-1"><span class="badge bg-warning text-dark border border-warning" style="font-size:0.6rem"><i class="fas fa-file-signature me-1"></i>Firma Pendiente</span></div>`;
                        }
                        return html;
                    }
                },
                { data: "tecnico_nombre", className: "small" },
                { 
                    data: "descripcion",
                    className: "small",
                    render: (data) => data.length > 50 ? data.substr(0, 50) + '...' : data
                },
                { 
                    data: "costo", 
                    className: "text-end fw-bold text-success",
                    render: (data) => `$${parseFloat(data).toLocaleString(undefined, {minimumFractionDigits: 2})}`
                },
                {
                    data: "id",
                    className: "text-end",
                    render: (id, type, row) => `
                        <div class="d-flex justify-content-end gap-2">
                            ${row.acta_pdf ? `
                                <a href="<?= url('') ?>${row.acta_pdf}" target="_blank" class="btn btn-sm btn-outline-danger shadow-none" title="Ver Acta PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            ` : `
                                <a href="<?= url('mantenimientos/firmar') ?>/${id}" target="_blank" class="btn btn-sm btn-outline-dark shadow-none" title="Firmar Acta">
                                    <i class="fas fa-pen-nib"></i>
                                </a>
                            `}
                            <button class="btn btn-sm btn-outline-info shadow-none ver-detalles" data-json='${JSON.stringify(row).replace(/'/g, "&apos;")}' title="Ver Detalles">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-primary shadow-none editar" data-json='${JSON.stringify(row).replace(/'/g, "&apos;")}' title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger shadow-none eliminar" data-id="${id}" title="Eliminar">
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
                title: id ? `<i class="fas fa-edit me-2"></i>Editar Intervención` : "Registrar Intervención Técnica",
                width: '700px',
                html: `
                    <div class="text-start p-2">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Activo Tecnológico</label>
                            <select id="m_activo" class="form-select select2-swal" style="width: 100%">
                                <?php foreach($activos as $a): ?>
                                    <option value="<?= $a['id'] ?>" ${data?.activo_id == <?= $a['id'] ?> ? 'selected' : '' }>
                                        <?= $a['codigo_inventario'] ?> - <?= $a['nombre'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Tipo de Trabajo</label>
                                <select id="m_tipo" class="form-select">
                                    <option value="Preventivo" ${data?.tipo === 'Preventivo' ? 'selected' : ''}>Preventivo</option>
                                    <option value="Correctivo" ${data?.tipo === 'Correctivo' ? 'selected' : ''}>Correctivo</option>
                                    <option value="Auditoría" ${data?.tipo === 'Auditoría' ? 'selected' : ''}>Auditoría</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Estado</label>
                                <select id="m_estado_reg" class="form-select">
                                    <option value="Realizado" ${!data || data?.estado === 'Realizado' ? 'selected' : ''}>Realizado</option>
                                    <option value="Pendiente" ${data?.estado === 'Pendiente' ? 'selected' : ''}>Pendiente</option>
                                    <option value="Cancelado" ${data?.estado === 'Cancelado' ? 'selected' : ''}>Cancelado</option>
                                </select>
                                <small class="text-muted" style="font-size: 0.65rem">Pendiente = Programado a futuro</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Nuevo Estado del Activo</label>
                                <select id="m_estado" class="form-select">
                                    <option value="">No cambiar</option>
                                    <option value="Excelente">Excelente</option>
                                    <option value="Bueno">Bueno</option>
                                    <option value="Regular">Regular</option>
                                    <option value="Mantenimiento">En Mantenimiento</option>
                                    <option value="Dañado">Dañado / Fuera de Servicio</option>
                                </select>
                                <small class="text-muted" style="font-size: 0.65rem">Esta acción actualizará el estado actual del equipo.</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Descripción del Hallazgo / Trabajo Realizado</label>
                            <textarea id="m_desc" class="form-control" rows="4" placeholder="Detalla lo realizado...">${data?.descripcion || ''}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Fecha Realizado</label>
                                <input id="m_fecha" type="date" class="form-control" value="${data?.fecha_mantenimiento || '<?= date('Y-m-d') ?>'}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold text-primary">Próxima Visita</label>
                                <input id="m_proximo" type="date" class="form-control border-primary" value="${data?.proximo_mantenimiento || ''}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Costo Inversión</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input id="m_costo" type="number" step="0.01" class="form-control" value="${data?.costo || '0.00'}">
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label small fw-bold">Evidencia Fotográfica / Documento</label>
                                <input class="form-control" type="file" id="m_evidencia" accept="image/*,.pdf">
                                ${data?.evidencia_url ? `<div class="mt-2"><button type="button" onclick="verEvidencia('${data.evidencia_url}')" class="btn btn-sm btn-light border text-primary"><i class="fas fa-eye me-1"></i>Ver evidencia actual</button></div>` : ''}
                            </div>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: id ? "Guardar Cambios" : "Registrar Intervención",
                confirmButtonColor: "#1e293b",
                didOpen: () => {
                    $('.select2-swal').select2({ dropdownParent: Swal.getHtmlContainer() });
                },
                preConfirm: () => {
                    const formData = new FormData();
                    formData.append('activo_id', document.getElementById('m_activo').value);
                    formData.append('tipo', document.getElementById('m_tipo').value);
                    formData.append('estado', document.getElementById('m_estado_reg').value);
                    formData.append('nuevo_estado', document.getElementById('m_estado').value);
                    formData.append('descripcion', document.getElementById('m_desc').value);
                    formData.append('costo', document.getElementById('m_costo').value);
                    formData.append('fecha_mantenimiento', document.getElementById('m_fecha').value);
                    formData.append('proximo_mantenimiento', document.getElementById('m_proximo').value);
                    
                    const fileInput = document.getElementById('m_evidencia');
                    if(fileInput.files[0]) {
                        formData.append('evidencia', fileInput.files[0]);
                    }

                    if(!document.getElementById('m_desc').value) {
                        Swal.showValidationMessage("La descripción es obligatoria");
                        return false;
                    }
                    return formData;
                }
            }).then((result) => {
                if(result.isConfirmed) {
                    const url = id ? `<?= url('api/mantenimientos') ?>/${id}` : "<?= url('api/mantenimientos') ?>";
                    // Usar POST siempre para soportar archivos, incluso en actualización
                    axios.post(url, result.value, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    }).then(res => {
                        Swal.fire('¡Éxito!', res.data.message, 'success');
                        table.ajax.reload();
                    }).catch(err => {
                        Swal.fire('Error', err.response?.data?.message || 'No se pudo procesar la solicitud', 'error');
                    });
                }
            });
        };

        // Eventos
        $("#btnNuevoManto").click(() => openModal());

        $("#tablaManto").on("click", ".editar", function() {
            const data = $(this).data("json");
            openModal(data.id, data);
        });

        $("#tablaManto").on("click", ".ver-detalles", function() {
            const data = $(this).data("json");
            Swal.fire({
                title: `<i class="fas fa-info-circle me-2 text-info"></i>Detalle de Intervención`,
                width: '600px',
                html: `
                    <div class="text-start p-3 bg-light rounded-4 border">
                        <div class="row g-3">
                            <div class="col-6"><small class="text-muted d-block">Fecha:</small><span class="fw-bold">${data.fecha_mantenimiento}</span></div>
                            <div class="col-6 text-end"><small class="text-muted d-block">Tipo:</small><span class="badge ${data.tipo === 'Correctivo' ? 'bg-danger' : 'bg-info'}">${data.tipo}</span></div>
                            <div class="col-12 border-top pt-2"><small class="text-muted d-block">Activo:</small><span class="fw-bold">${data.activo_nombre}</span> <small class="text-muted">(${data.codigo_inventario})</small></div>
                            <div class="col-12 border-top pt-2"><small class="text-muted d-block">Técnico Responsable:</small><span class="fw-bold">${data.tecnico_nombre}</span></div>
                            <div class="col-12 border-top pt-2"><small class="text-muted d-block">Descripción / Resultados:</small><p class="mb-0 mt-1" style="white-space: pre-wrap">${data.descripcion}</p></div>
                            ${data.evidencia_url ? `<div class="col-12 border-top pt-2"><small class="text-muted d-block">Evidencia:</small><button onclick="verEvidencia('${data.evidencia_url}')" class="btn btn-sm btn-outline-primary mt-1"><i class="fas fa-eye me-2"></i>Ver Archivo Adjunto</button></div>` : ''}
                            <div class="col-12 border-top pt-2 text-end"><small class="text-muted d-block">Inversión:</small><span class="fw-bold fs-5 text-success">$ ${parseFloat(data.costo).toLocaleString(undefined, {minimumFractionDigits: 2})}</span></div>
                        </div>
                    </div>
                `,
                confirmButtonText: "Cerrar",
                confirmButtonColor: "#4f46e5"
            });
        });

        $("#tablaManto").on("click", ".eliminar", function() {
            const id = $(this).data("id");
            Swal.fire({
                title: '¿Eliminar registro?',
                text: "Esta acción no se puede deshacer y afectará el historial del activo.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.delete(`<?= url('api/mantenimientos') ?>/${id}`)
                        .then(res => {
                            Swal.fire('Eliminado', res.data.message, 'success');
                            table.ajax.reload();
                        }).catch(err => {
                            Swal.fire('Error', 'No se pudo eliminar el registro.', 'error');
                        });
                }
            });
        });

        // Helper para ver evidencia en Modal
        window.verEvidencia = (url) => {
            const ext = url.split('.').pop().toLowerCase();
            const fullUrl = `<?= url('public') ?>/${url}`;
            
            if(ext === 'pdf') {
                Swal.fire({
                    title: 'Documento Adjunto',
                    width: '90%',
                    html: `<iframe src="${fullUrl}" style="width:100%; height:80vh;" frameborder="0"></iframe>`,
                    confirmButtonText: 'Cerrar',
                    confirmButtonColor: '#333'
                });
            } else {
                Swal.fire({
                    imageUrl: fullUrl,
                    imageAlt: 'Evidencia Fotográfica',
                    width: 'auto',
                    showConfirmButton: false,
                    showCloseButton: true,
                    backdrop: `rgba(0,0,0,0.8)`
                });
            }
        };
    });
</script>
<?php $scripts = ob_get_clean(); ?>

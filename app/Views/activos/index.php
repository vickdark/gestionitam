<?php
$pageTitle = "Gestión de Activos IT";
$pageSubtitle = "Control de infraestructura, hardware y hojas de vida de equipos.";
?>

<div class="card card-app border-0 p-4 bg-white shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-800 m-0">Inventario de Infraestructura</h5>
        <div class="d-flex gap-2">
            <button class="btn btn-success text-white shadow-sm" id="btnImportar">
                <i class="fas fa-file-csv me-2"></i> Importar
            </button>
            <a href="<?= url('activos/configuracion') ?>" class="btn btn-outline-secondary shadow-none">
                <i class="fas fa-cogs me-2"></i> Configuración
            </a>
            <button class="btn btn-primary shadow-sm" id="btnNuevoActivo">
                <i class="fas fa-plus me-2"></i> Nuevo Activo
            </button>
        </div>
    </div>

    <div class="table-card-container">
        <table id="tablaActivos" class="table table-hover align-middle responsive" style="width:100%">
            <thead class="bg-light">
                <tr>
                    <th class="border-0">Código</th>
                    <th class="border-0">Activo / Especificaciones</th>
                    <th class="border-0">Categoría</th>
                    <th class="border-0">Ubicación</th>
                    <th class="border-0">Estado</th>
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
    // Inyectar catálogo desde PHP para mostrar specs en la tabla/modal
    const catalogoSpecsGlobal = <?= json_encode($catalogo_specs) ?>;

    $(document).ready(function() {
        // Inicialización de DataTables
        const table = initDataTable("#tablaActivos", {
            ajax: { url: "<?= url('api/activos') ?>" },
            serverSide: true,
            columns: [
                { 
                    data: "codigo_inventario",
                    render: (data) => `<span class="badge bg-light text-dark border fw-bold">${data}</span>`
                },
                { 
                    data: "nombre",
                    render: (data, type, row) => `
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle p-2 me-3 text-primary d-flex align-items-center justify-content-center" style="width:35px; height:35px">
                                <i class="${row.categoria_icono || 'fas fa-microchip'}"></i>
                            </div>
                            <div>
                                <div class="fw-bold mb-0 text-slate-800">${data}</div>
                                <div class="text-muted small">
                                    <span class="fw-bold text-dark">${row.marca || ''}</span> ${row.modelo || ''} 
                                    ${row.serial ? `<span class="ms-1 border-start ps-1 text-primary"><i class="fas fa-barcode me-1"></i>${row.serial}</span>` : ''}
                                </div>
                            </div>
                        </div>
                    `
                },
                { data: "categoria_nombre" },
                { data: "ubicacion_nombre" },
                { 
                    data: "estado",
                    render: (data, type, row) => {
                        let badgeClass = 'bg-success';
                        if(data === 'Mantenimiento') badgeClass = 'bg-warning text-dark';
                        if(data === 'Dañado' || data === 'Baja') badgeClass = 'bg-danger';
                        if(data === 'Regular') badgeClass = 'bg-info text-dark';
                        
                        let html = `<span class="badge ${badgeClass}">${data}</span>`;
                        if (!row.hoja_vida_pdf) {
                            html += '<div class="mt-1"><span class="badge bg-warning text-dark border border-warning" style="font-size: 0.6rem"><i class="fas fa-file-signature me-1"></i>HV No Firmada</span></div>';
                        }
                        return html;
                    }
                },
                {
                    data: "id",
                    render: (id, type, row) => `
                        <div class="d-flex justify-content-end gap-2">
                            <button class="btn btn-sm btn-outline-info shadow-none hoja-vida" data-id="${id}" title="Hoja de Vida">
                                <i class="fas fa-file-pdf"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-primary shadow-none editar" 
                                    data-id="${id}" 
                                    data-json='${JSON.stringify(row).replace(/'/g, "&apos;")}' 
                                    title="Editar">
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

        // Modal Handler Centralizado para Crear/Editar
        // Botón Importar CSV
        $("#btnImportar").click(function() {
            Swal.fire({
                title: 'Importación Masiva de Activos',
                width: '700px',
                html: `
                    <div class="text-start px-3">
                        <p class="text-muted mb-4">Sigue estos pasos para cargar múltiples activos al sistema:</p>
                        
                        <div class="row g-3 mb-4">
                            <!-- Paso 1: Descargar -->
                            <div class="col-md-6">
                                <div class="card h-100 border bg-light">
                                    <div class="card-body text-center p-3">
                                        <div class="mb-2 text-success"><i class="fas fa-file-excel fa-2x"></i></div>
                                        <h6 class="fw-bold text-dark">1. Obtener Plantilla</h6>
                                        <p class="small text-muted mb-3">Descarga el formato CSV requerido.</p>
                                        <a href="#" id="descargarTemplate" class="btn btn-sm btn-outline-success w-100">
                                            <i class="fas fa-download me-1"></i> Descargar CSV
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Paso 2: Subir -->
                            <div class="col-md-6">
                                <div class="card h-100 border bg-light">
                                    <div class="card-body text-center p-3">
                                        <div class="mb-2 text-primary"><i class="fas fa-cloud-upload-alt fa-2x"></i></div>
                                        <h6 class="fw-bold text-dark">2. Cargar Archivo</h6>
                                        <p class="small text-muted mb-3">Sube tu archivo diligenciado.</p>
                                        <label class="btn btn-sm btn-primary w-100 cursor-pointer">
                                            <i class="fas fa-folder-open me-1"></i> Seleccionar
                                            <input type="file" id="archivoCsv" class="d-none" accept=".csv">
                                        </label>
                                        <div id="fileName" class="small mt-2 text-truncate text-muted fst-italic"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info border-0 bg-blue-light">
                            <h6 class="fw-bold mb-2"><i class="fas fa-info-circle me-1"></i> Instrucciones de Llenado:</h6>
                            <ul class="small mb-0 ps-3">
                                <li class="text-danger fw-bold mb-1">NO modifiques ni elimines los encabezados de la primera fila.</li>
                                <li>El <b>Código Inventario</b> y <b>Nombre</b> son obligatorios.</li>
                                <li>En <b>Categoría</b> y <b>Ubicación</b> escribe el nombre exacto. Si no existen, se crearán.</li>
                                <li>El <b>Estado</b> debe ser uno de: <code>Excelente, Bueno, Regular, Mantenimiento, Dañado, Baja</code>.</li>
                                <li>Mantén el formato de fecha <code>AAAA-MM-DD</code>.</li>
                                <li>El precio debe ser numérico.</li>
                            </ul>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Procesar Carga',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#4f46e5',
                didOpen: () => {
                    // Handler descarga template con soporte UTF-8 (BOM)
                    document.getElementById('descargarTemplate').addEventListener('click', (e) => {
                        e.preventDefault();
                        // El \uFEFF es el BOM para que Excel reconozca UTF-8
                        const csvContent = "\uFEFFcodigo,nombre,marca,modelo,serial,categoria,ubicacion,estado,fecha_compra,precio,notas\nINV-001,Laptop Dell,Dell,Latitude 5420,ABC12345,Portátiles,Sede Principal,Bueno,2023-01-15,1200.00,Equipo nuevo (UTF-8: ñ, á, é)";
                        
                        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                        const url = URL.createObjectURL(blob);
                        
                        const link = document.createElement("a");
                        link.setAttribute("href", url);
                        link.setAttribute("download", "plantilla_carga_activos.csv");
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    });

                    // Handler cambio de archivo (nombre)
                    document.getElementById('archivoCsv').addEventListener('change', function() {
                        const name = this.files[0] ? this.files[0].name : '';
                        document.getElementById('fileName').textContent = name || '';
                    });
                },
                preConfirm: () => {
                    const fileInput = document.getElementById('archivoCsv');
                    if (!fileInput.files.length) {
                        Swal.showValidationMessage('Selecciona un archivo CSV para continuar');
                        return false;
                    }
                    return fileInput.files[0];
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('archivo_csv', result.value);

                    Swal.fire({
                        title: 'Procesando...',
                        text: 'Esto puede tomar unos momentos',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    axios.post('<?= url('api/activos/importar') ?>', formData, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    })
                    .then(res => {
                        let detailsHtml = '';
                        if (res.data.detalles && res.data.detalles.length > 0) {
                            detailsHtml = `<div class="mt-3 text-start small alert alert-warning" style="max-height: 200px; overflow-y: auto;">
                                <ul class="mb-0 ps-3">
                                    ${res.data.detalles.map(d => `<li>${d}</li>`).join('')}
                                </ul>
                            </div>`;
                        }
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Carga completada',
                            html: `${res.data.message} ${detailsHtml}`,
                            width: '600px'
                        });
                        table.ajax.reload();
                    })
                    .catch(err => {
                        Swal.fire('Error', err.response?.data?.message || 'Error en la carga', 'error');
                    });
                }
            });
        });

        const openModal = (id = null, data = null) => {
            // Parsear especificaciones actuales
            let currentSpecs = {};
            if (data?.especificaciones) {
                try {
                    currentSpecs = typeof data.especificaciones === 'string' 
                        ? JSON.parse(data.especificaciones) 
                        : data.especificaciones;
                } catch(e) { console.error("Error parse specs", e); }
            }

            // Generar HTML de especificaciones dinámicas
            const specsHtml = catalogoSpecsGlobal.map(spec => {
                const val = currentSpecs[spec.campo] || "";
                const isChecked = currentSpecs.hasOwnProperty(spec.campo);
                
                if (spec.tipo === 'boolean') {
                    return `
                        <div class="col-md-4 mb-2">
                            <div class="form-check form-switch p-0 ps-5 mt-1">
                                <input class="form-check-input spec-check-bool" type="checkbox" data-campo="${spec.campo}" ${isChecked ? 'checked' : ''}>
                                <label class="form-check-label fw-bold small">${spec.campo}</label>
                            </div>
                        </div>
                    `;
                } else {
                    return `
                        <div class="col-md-6 mb-2">
                            <div class="input-group input-group-sm">
                                <div class="input-group-text bg-light">
                                    <input class="form-check-input mt-0 spec-check-text" type="checkbox" data-target="v_spec_${spec.id}" ${isChecked ? 'checked' : ''}>
                                </div>
                                <span class="input-group-text small fw-bold" style="min-width: 120px">${spec.campo}</span>
                                <input id="v_spec_${spec.id}" class="form-control spec-input-text" data-campo="${spec.campo}" value="${val}" ${!isChecked ? 'disabled' : ''}>
                            </div>
                        </div>
                    `;
                }
            }).join('');

            Swal.fire({
                title: id ? `<i class="fas fa-edit me-2"></i>Editar Activo: ${data.codigo_inventario}` : "Registrar Nuevo Activo IT",
                width: '900px',
                html: `
                    <div class="row text-start g-3 p-2">
                        <!-- Campos Base -->
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Código Inventario</label>
                            <input id="v_codigo" class="form-control" value="${data?.codigo_inventario || ''}" placeholder="EXE-001">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Nombre del Activo</label>
                            <input id="v_nombre" class="form-control" value="${data?.nombre || ''}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Marca</label>
                            <input id="v_marca" class="form-control" value="${data?.marca || ''}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Modelo</label>
                            <input id="v_modelo" class="form-control" value="${data?.modelo || ''}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Serial / S/N</label>
                            <input id="v_serial" class="form-control fw-bold" value="${data?.serial || ''}">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Categoría</label>
                            <select id="v_categoria" class="form-select">
                                <?php foreach($categorias as $c): ?>
                                    <option value="<?= $c['id'] ?>" ${data?.categoria_id == <?= $c['id'] ?> ? 'selected' : ''}><?= $c['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Ubicación</label>
                            <select id="v_ubicacion" class="form-select">
                                <?php foreach($ubicaciones as $u): ?>
                                    <option value="<?= $u['id'] ?>" ${data?.ubicacion_id == <?= $u['id'] ?> ? 'selected' : ''}><?= $u['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Estado</label>
                            <select id="v_estado" class="form-select">
                                <option value="Excelente" ${data?.estado === 'Excelente' ? 'selected' : ''}>Excelente</option>
                                <option value="Bueno" ${data?.estado === 'Bueno' ? 'selected' : ''}>Bueno</option>
                                <option value="Mantenimiento" ${data?.estado === 'Mantenimiento' ? 'selected' : ''}>Mantenimiento</option>
                                <option value="Dañado" ${data?.estado === 'Dañado' ? 'selected' : ''}>Dañado</option>
                            </select>
                        </div>

                        <!-- Panel de Especificaciones Dinámicas -->
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold border-bottom pb-2">
                                <i class="fas fa-microchip me-2 text-primary"></i>Especificaciones Técnicas (Catálogo)
                            </h6>
                            <div class="row g-2 bg-light p-3 rounded-4 border">
                                ${specsHtml}
                            </div>
                        </div>

                        <!-- Otros Datos -->
                        <div class="col-md-6 mt-4">
                            <label class="form-label small fw-bold">Fecha Compra</label>
                            <input id="v_fecha_compra" type="date" class="form-control" value="${data?.fecha_compra || ''}">
                        </div>
                        <div class="col-md-6 mt-4">
                            <label class="form-label small fw-bold">Precio</label>
                            <input id="v_precio" type="number" step="0.01" class="form-control" value="${data?.precio || ''}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Notas Adicionales</label>
                            <textarea id="v_notas" class="form-control" rows="2">${data?.notas || ''}</textarea>
                        </div>
                    </div>
                `,
                didOpen: () => {
                    // Habilitar/Deshabilitar inputs de texto
                    $(".spec-check-text").change(function() {
                        const targetId = $(this).data('target');
                        $(`#${targetId}`).prop('disabled', !$(this).is(':checked'));
                    });
                },
                showCancelButton: true,
                confirmButtonText: id ? "Guardar Cambios" : "Registrar Activo",
                confirmButtonColor: "#4f46e5",
                preConfirm: () => {
                    const selectedSpecs = {};
                    
                    // Recoger Booleanos
                    $(".spec-check-bool:checked").each(function() {
                        selectedSpecs[$(this).data('campo')] = "Sí";
                    });

                    // Recoger Textos
                    $(".spec-check-text:checked").each(function() {
                        const input = $(this).closest('.input-group').find('.spec-input-text');
                        selectedSpecs[input.data('campo')] = input.val() || "Registrado";
                    });

                    const payload = {
                        codigo_inventario: document.getElementById('v_codigo').value,
                        nombre: document.getElementById('v_nombre').value,
                        categoria_id: document.getElementById('v_categoria').value,
                        ubicacion_id: document.getElementById('v_ubicacion').value,
                        estado: document.getElementById('v_estado').value,
                        marca: document.getElementById('v_marca').value,
                        modelo: document.getElementById('v_modelo').value,
                        serial: document.getElementById('v_serial').value,
                        fecha_compra: document.getElementById('v_fecha_compra').value,
                        precio: document.getElementById('v_precio').value,
                        especificaciones: selectedSpecs,
                        notas: document.getElementById('v_notas').value
                    };

                    if(!payload.codigo_inventario || !payload.nombre) {
                        Swal.showValidationMessage("El Código y el Nombre son obligatorios");
                        return false;
                    }
                    return payload;
                }
            }).then((result) => {
                if(result.isConfirmed) {
                    const req = id 
                        ? axios.put(`<?= url('api/activos') ?>/${id}`, result.value)
                        : axios.post("<?= url('api/activos') ?>", result.value);
                    
                    req.then(res => {
                        Swal.fire({ icon: 'success', title: 'Operación Exitosa', text: res.data.message, timer: 2000, showConfirmButton: false });
                        table.ajax.reload();
                    }).catch(err => {
                        Swal.fire('Error', err.response?.data?.message || 'Error en la operación', 'error');
                    });
                }
            });
        };

        // Eventos generales
        $("#btnNuevoActivo").click(() => openModal());

        $("#tablaActivos").on("click", ".editar", function() {
            const data = $(this).data("json");
            openModal(data.id, data);
        });

        $("#tablaActivos").on("click", ".eliminar", function() {
            const id = $(this).data("id");
            Swal.fire({
                title: '¿Eliminar Activo?',
                text: "Se eliminará permanentemente. Esta acción fallará si el equipo tiene historial de mantenimientos o custodias.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.delete(`<?= url('api/activos') ?>/${id}`)
                        .then(res => {
                            Swal.fire('Eliminado', res.data.message, 'success');
                            table.ajax.reload();
                        }).catch(err => {
                            Swal.fire('Error', err.response?.data?.message || 'No se puede eliminar el activo porque tiene registros asociados.', 'error');
                        });
                }
            });
        });

        // Hoja de Vida Dinámica
        $("#tablaActivos").on("click", ".hoja-vida", function() {
            const id = $(this).data("id");
            Swal.fire({ title: 'Cargando...', text: 'Obteniendo historial completo...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            axios.get(`<?= url('api/activos/hoja-vida') ?>/${id}`)
                .then(response => {
                    const data = response.data.data;
                    
                    // Parse de especificaciones para el reporte
                    let specsObj = {};
                    try { specsObj = typeof data.especificaciones === 'string' ? JSON.parse(data.especificaciones) : data.especificaciones; } catch(e) {}
                    
                    let specsHtml = "";
                    if (specsObj && typeof specsObj === 'object') {
                        specsHtml = Object.entries(specsObj).map(([k, v]) => `
                            <div class="col-md-6 border-bottom py-2">
                                <span class="small text-muted d-block text-uppercase" style="font-size: 0.65rem">${k}</span>
                                <span class="small fw-bold text-dark">${v}</span>
                            </div>
                        `).join('');
                    }

                    Swal.fire({
                        title: `<div class="d-flex align-items-center"><i class="fas fa-file-contract me-3 text-primary"></i>Hoja de Vida: ${data.codigo_inventario}</div>`,
                        width: '900px',
                        html: `
                            <div class="text-start">
                                <div class="row g-3 mb-4 bg-light p-4 rounded-4 border">
                                    <div class="col-md-3 text-center border-end">
                                        <div class="bg-white shadow-sm rounded-4 py-4 mb-3">
                                            <i class="${data.categoria_icono || 'fas fa-laptop'} fa-4x text-primary"></i>
                                        </div>
                                        <div class="badge bg-primary w-100 fs-6">${data.estado}</div>
                                        <div class="mt-3 small text-muted">ID Sistema: #${data.id}</div>
                                    </div>
                                    <div class="col-md-9 px-4">
                                        <div class="row g-3">
                                            <div class="col-md-6"><small class="text-muted d-block">Marca</small><span class="fw-bold">${data.marca || 'N/A'}</span></div>
                                            <div class="col-md-6"><small class="text-muted d-block">Modelo</small><span class="fw-bold">${data.modelo || 'N/A'}</span></div>
                                            <div class="col-md-6"><small class="text-muted d-block">Serial / S/N</small><span class="fw-bold text-primary">${data.serial || 'N/A'}</span></div>
                                            <div class="col-md-6"><small class="text-muted d-block">Ubicación</small><span class="fw-bold">${data.ubicacion_nombre || 'N/A'}</span></div>
                                            <div class="col-md-6"><small class="text-muted d-block">Fecha Compra</small><span class="fw-bold">${data.fecha_compra || 'N/A'}</span></div>
                                            <div class="col-md-6"><small class="text-muted d-block">Valor Libros</small><span class="fw-bold text-success">$ ${parseFloat(data.precio || 0).toLocaleString()}</span></div>
                                            <div class="col-12 border-top pt-2"><small class="text-muted d-block">Nombre del Recurso</small><span class="fw-bold fs-5">${data.nombre}</span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-7">
                                        <h6 class="fw-bold mb-3 d-flex align-items-center"><i class="fas fa-terminal me-2 text-dark"></i> Ficha Técnica</h6>
                                        <div class="bg-white border rounded-4 p-3 mb-4 shadow-sm row g-0">
                                            ${specsHtml || '<div class="col-12 text-muted py-2">No registra especificaciones detalladas.</div>'}
                                        </div>
                                        
                                        <h6 class="fw-bold mb-3 d-flex align-items-center"><i class="fas fa-tools me-2 text-warning"></i> Historial de Mantenimientos</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover border rounded-3">
                                                <thead class="bg-light">
                                                    <tr><th class="small">Fecha</th><th class="small">Tipo</th><th class="small">Técnico</th></tr>
                                                </thead>
                                                <tbody>
                                                    ${data.mantenimientos && data.mantenimientos.length > 0 ? data.mantenimientos.map(m => `
                                                        <tr>
                                                            <td class="small">${m.fecha_mantenimiento}</td>
                                                            <td><span class="badge bg-light text-dark border" style="font-size:0.65rem">${m.tipo}</span></td>
                                                            <td class="small text-truncate" style="max-width: 120px">${m.tecnico_nombre}</td>
                                                        </tr>
                                                    `).join('') : '<tr><td colspan="3" class="text-center text-muted py-3 small">Sin mantenimientos</td></tr>'}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <h6 class="fw-bold mb-3 d-flex align-items-center"><i class="fas fa-user-shield me-2 text-danger"></i> Custodia Actual / Historial</h6>
                                        <div class="list-group list-group-flush border rounded-4 overflow-hidden">
                                            ${data.asignaciones && data.asignaciones.length > 0 ? data.asignaciones.map(a => `
                                                <div class="list-group-item p-3 ${a.estado === 'Vigente' ? 'bg-success bg-opacity-10 border-success' : ''}">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div class="fw-bold small">${a.funcionario_nombre}</div>
                                                        <span class="badge ${a.estado === 'Vigente' ? 'bg-success' : 'bg-secondary'}" style="font-size: 0.6rem">${a.estado}</span>
                                                    </div>
                                                    <div class="text-muted" style="font-size: 0.7rem">${a.cargo}</div>
                                                    <div class="mt-2 d-flex justify-content-between align-items-center" style="font-size: 0.65rem">
                                                        <span><i class="far fa-calendar-alt me-1"></i>${a.fecha_asignacion}</span>
                                                        ${a.fecha_entrega ? `<span><i class="fas fa-undo me-1"></i>${a.fecha_entrega}</span>` : '<span class="text-success fw-bold text-uppercase">Carga Activa</span>'}
                                                    </div>
                                                </div>
                                            `).join('') : '<div class="p-4 text-center text-muted small">Sin movimientos de custodia.</div>'}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `,

                        confirmButtonText: data.hoja_vida_pdf 
                            ? '<i class="fas fa-file-pdf me-2"></i> Ver Hoja de Vida Firmada' 
                            : '<i class="fas fa-pen-nib me-2"></i> Firmar y Generar PDF',
                        confirmButtonColor: data.hoja_vida_pdf ? '#dc2626' : '#4f46e5',
                        showCancelButton: true,
                        cancelButtonText: 'Cerrar'
                    }).then((result) => {
                        if(result.isConfirmed) {
                            if (data.hoja_vida_pdf) {
                                window.open(`<?= url('') ?>${data.hoja_vida_pdf}`, '_blank');
                            } else {
                                // Redirigir a la vista de firma de Hoja de Vida
                                window.open(`<?= url('activos/firmar') ?>/${id}`, '_blank');
                            }
                        }
                    });
                })
                .catch(err => {
                    Swal.fire('Error', 'No se pudo obtener la información técnica del activo.', 'error');
                });
        });
    });
</script>
<?php $scripts = ob_get_clean(); ?>

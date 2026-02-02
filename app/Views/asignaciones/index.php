<?php
$pageTitle = "Trazabilidad de Activos";
$pageSubtitle = "Control de asignaciones, custodias y movimientos de infraestructura.";
?>

<div class="row">
    <div class="col-12">
        <div class="card card-app border-0 p-4 bg-white shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-800 mb-1">Custodias Vigentes y Recientes</h5>
                    <p class="text-muted small mb-0">Gestión de entregas y asignaciones de activos tecnológicos</p>
                </div>
                <button id="btnNuevoMovimiento" class="btn btn-primary px-4">
                    <i class="fas fa-exchange-alt me-2"></i> Nueva Asignación
                </button>
            </div>
            <div class="table-card-container">
                <table id="tablaAsignaciones" class="table table-hover align-middle" style="width:100%">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0">Activo</th>
                            <th class="border-0">Funcionario</th>
                            <th class="border-0">Fecha Asig.</th>
                            <th class="border-0">Estado</th>
                            <th class="border-0 text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="listaAsignaciones">
                        <!-- Carga dinámica -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    $(document).ready(function() {
        $('.select2').select2();

        const cargarAsignaciones = () => {
            axios.get("<?= url('api/asignaciones') ?>")
                .then(res => {
                    const html = res.data.map(a => `
                        <tr>
                            <td>
                                <div class="fw-bold">${a.activo_nombre}</div>
                                <small class="text-muted">${a.codigo_inventario}</small>
                            </td>
                            <td>
                                <div class="small fw-bold">${a.funcionario_nombre}</div>
                                <small class="text-muted">Asignado por: ${a.usuario_nombre}</small>
                            </td>
                            <td class="small">${a.fecha_asignacion}</td>
                            <td>
                                <span class="badge ${a.estado === 'Vigente' ? 'bg-success' : 'bg-secondary'}">${a.estado}</span>
                                ${!a.acta_pdf && a.estado === 'Vigente' ? '<div class="mt-1"><span class="badge bg-warning text-dark border border-warning" style="font-size:0.6rem"><i class="fas fa-file-signature me-1"></i>Firma Pendiente</span></div>' : ''}
                            </td>
                            <td class="text-end">
                                ${a.estado === 'Vigente' ? `
                                    <div class="d-flex flex-column gap-1 align-items-end">
                                        <a href="<?= url('asignaciones/retirar') ?>/${a.activo_id}" target="_blank" class="btn btn-sm btn-outline-danger w-100" style="max-width: 120px;">
                                            <i class="fas fa-undo me-1"></i> Retirar
                                        </a>
                                        
                                        ${a.acta_pdf ? `
                                            <a href="<?= url('asignaciones/firmar') ?>/${a.id}" target="_blank" class="btn btn-sm btn-outline-danger w-100" style="max-width: 120px;">
                                                <i class="fas fa-file-pdf me-1"></i> Ver Acta
                                            </a>
                                        ` : `
                                            <a href="<?= url('asignaciones/firmar') ?>/${a.id}" target="_blank" class="btn btn-sm btn-dark w-100" style="max-width: 120px;">
                                                ${a.firma_funcionario && a.firma_entrega ? '<i class="fas fa-sync me-1"></i> Regenerar' : '<i class="fas fa-pen-nib me-1"></i> Firmar'}
                                            </a>
                                        `}
                                    </div>
                                ` : `
                                    <div class="d-flex flex-column align-items-end">
                                        <small class="text-muted mb-1">Devuelto: ${a.fecha_devolucion || ''}</small>
                                        ${a.acta_devolucion_pdf ? `
                                            <a href="<?= url('asignaciones/retirar') ?>/${a.activo_id}?ver=true" target="_blank" class="btn btn-sm btn-link text-danger p-0">
                                                <i class="fas fa-file-pdf"></i> Acta Devolución
                                            </a>
                                        ` : ''}
                                        ${a.acta_pdf ? `
                                            <a href="<?= url('asignaciones/firmar') ?>/${a.id}" target="_blank" class="btn btn-sm btn-link text-muted p-0">
                                                <i class="fas fa-file-contract"></i> Acta Entrega
                                            </a>
                                        ` : ''}
                                    </div>
                                `}
                            </td>
                        </tr>
                    `).join('');
                    $("#listaAsignaciones").html(html);
                });
        };

        cargarAsignaciones();

        // Botón para abrir modal de nueva asignación
        $('#btnNuevoMovimiento').click(function() {
            Swal.fire({
                title: '<i class="fas fa-exchange-alt me-2"></i> Nueva Asignación de Activo',
                width: '900px',
                padding: '2rem',
                html: `
                    <div class="text-start">
                        <ul class="nav nav-tabs mb-4" id="asignacionTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button">
                                    <i class="fas fa-info-circle me-1"></i> Información Básica
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="software-tab" data-bs-toggle="tab" data-bs-target="#software" type="button">
                                    <i class="fas fa-laptop-code me-1"></i> Software
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="policies-tab" data-bs-toggle="tab" data-bs-target="#policies" type="button">
                                    <i class="fas fa-shield-alt me-1"></i> Políticas
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="asignacionTabsContent">
                            <!-- Tab 1: Información Básica -->
                            <div class="tab-pane fade show active" id="basic" role="tabpanel">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Activo Tecnológico *</label>
                                        <select id="modal_activo" class="form-select" style="width: 100%">
                                            <option value="">Seleccione equipo...</option>
                                            <?php foreach($activos as $a): ?>
                                                <option value="<?= $a['id'] ?>"><?= $a['codigo_inventario'] ?> - <?= $a['nombre'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Funcionario (Receptor) *</label>
                                        <select id="modal_funcionario" class="form-select" style="width: 100%">
                                            <option value="">Seleccione personal...</option>
                                            <?php foreach($funcionarios as $f): ?>
                                                <option value="<?= $f['id'] ?>"><?= $f['identificacion'] ?> - <?= $f['nombre'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Fecha de Entrega Física</label>
                                        <input type="date" id="modal_fecha_entrega" class="form-control" value="<?= date('Y-m-d') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Observaciones del Estado de Entrega</label>
                                        <textarea id="modal_obs" class="form-control" rows="3" placeholder="Ej: Equipo funcional, pantalla sin rayones, incluye bolso."></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 2: Software -->
                            <div class="tab-pane fade" id="software" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Software Base Instalado</label>
                                    <textarea id="modal_software" class="form-control" rows="10" placeholder="Un software por línea...">Windows 11 Professional
Microsoft Office LTSC 2021
Antivirus Corporativo (Kaspersky)
Adobe Acrobat Reader
Navegadores (Chrome, Edge)</textarea>
                                    <small class="text-muted">Puedes editar o añadir más software. Una línea por aplicación.</small>
                                </div>
                            </div>

                            <!-- Tab 3: Políticas -->
                            <div class="tab-pane fade" id="policies" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Manual de Responsabilidad y Garantías</label>
                                    <textarea id="modal_notas" class="form-control" rows="12">POLÍTICA DE USO DE HERRAMIENTAS TECNOLÓGICAS:

1. CUSTODIA: El funcionario asume la responsabilidad física del equipo y sus accesorios. En caso de pérdida por negligencia, deberá responder según el proceso administrativo.

2. USO: El equipo es para fines exclusivamente laborales. Queda prohibida la instalación de software no licenciado o juegos.

3. SEGURIDAD: No se deben compartir claves y se debe mantener el antivirus activo.

4. MANTENIMIENTO: Reportar cualquier falla interna o externa de inmediato al área de TI.

5. DEVOLUCIÓN: El equipo debe entregarse en las mismas condiciones físicas en que se recibe, salvo el desgaste natural por uso.</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-check-circle me-1"></i> Procesar Entrega',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                didOpen: () => {
                    // Inicializar Select2 en los modales
                    $('#modal_activo, #modal_funcionario').select2({
                        dropdownParent: $('.swal2-popup'),
                        width: '100%'
                    });
                },
                preConfirm: () => {
                    const activo = $('#modal_activo').val();
                    const funcionario = $('#modal_funcionario').val();
                    
                    if (!activo || !funcionario) {
                        Swal.showValidationMessage('Debe seleccionar un equipo y un funcionario');
                        return false;
                    }

                    return {
                        activo_id: activo,
                        funcionario_id: funcionario,
                        fecha_entrega: $('#modal_fecha_entrega').val(),
                        software: $('#modal_software').val().split('\n').filter(s => s.trim() !== ''),
                        notas: $('#modal_notas').val(),
                        observaciones: $('#modal_obs').val()
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.post("<?= url('api/asignaciones') ?>", result.value)
                        .then(res => {
                            Swal.fire('Éxito', res.data.message, 'success');
                            cargarAsignaciones();
                        })
                        .catch(err => {
                            Swal.fire('Error', err.response?.data?.message || 'Error en proceso', 'error');
                        });
                }
            });
        });
    });
</script>
<?php $scripts = ob_get_clean(); ?>

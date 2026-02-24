<?php
// Vista de Firma de Hoja de Vida del Activo
$specs = json_decode($activo['especificaciones'], true) ?: [];
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                <div class="card-header bg-primary text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0 fw-800"><i class="fas fa-file-medical-alt me-2"></i>Hoja de Vida del Equipo</h4>
                            <p class="mb-0 opacity-75 small">Historial Técnico y Administrativo</p>
                        </div>
                        <div class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm">
                            <?= $activo['codigo_inventario'] ?>
                        </div>
                    </div>
                </div>

                <div class="card-body p-5 bg-white">
                    <!-- Resumen General -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-3 text-center">
                            <div class="avatar bg-light text-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem;">
                                <i class="fas fa-laptop"></i>
                            </div>
                            <h5 class="fw-bold mb-1"><?= $activo['nombre'] ?></h5>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success"><?= $activo['estado'] ?? 'Activo' ?></span>
                        </div>
                        <div class="col-md-9">
                            <h6 class="fw-bold border-bottom pb-2 mb-3">Información Principal</h6>
                            <div class="row g-3">
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Marca</small>
                                    <strong><?= $activo['marca'] ?></strong>
                                </div>
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Modelo</small>
                                    <strong><?= $activo['modelo'] ?></strong>
                                </div>
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Serial</small>
                                    <strong class="font-monospace text-primary"><?= $activo['serial'] ?></strong>
                                </div>
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Fecha Compra</small>
                                    <strong><?= $activo['fecha_compra'] ?></strong>
                                </div>
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Valor Libros</small>
                                    <strong>$<?= number_format($activo['precio'] ?? 0, 0) ?></strong>
                                </div>
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Ubicación Actual</small>
                                    <strong><?= $activo['ubicacion_nombre'] ?? 'No definida' ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-5">

                    <!-- Secciones Detalladas -->
                    <div class="row g-4">
                        <!-- Especificaciones Técnicas -->
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3"><i class="fas fa-microchip me-2 text-dark"></i>Especificaciones Técnicas</h6>
                            <div class="bg-light p-3 rounded-3 border">
                                <?php if(!empty($specs)): ?>
                                    <ul class="list-unstyled mb-0 small">
                                    <?php foreach($specs as $key => $val): ?>
                                        <li class="mb-2 d-flex justify-content-between border-bottom pb-1">
                                            <span class="text-muted"><?= ucfirst($key) ?></span>
                                            <span class="fw-bold"><?= $val ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted small mb-0">No se registraron especificaciones detalladas.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Historial Asignaciones Reciente -->
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3"><i class="fas fa-users me-2 text-dark"></i>Últimas Asignaciones</h6>
                            <div class="list-group list-group-flush border rounded-3 overflow-hidden">
                                <?php if(!empty($activo['asignaciones'])): 
                                    $last3 = array_slice($activo['asignaciones'], 0, 3);
                                    foreach($last3 as $asig): ?>
                                    <div class="list-group-item bg-white px-3 py-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-bold small"><?= $asig['funcionario_nombre'] ?></div>
                                                <small class="text-muted" style="font-size:0.7rem"><?= $asig['fecha_asignacion'] ?></small>
                                            </div>
                                            <span class="badge bg-light text-dark border"><?= $asig['estado'] ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; else: ?>
                                    <div class="p-3 text-center text-muted small">Sin historial</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5">
                        <h6 class="fw-bold mb-3"><i class="fas fa-tools me-2 text-dark"></i>Mantenimientos Registrados</h6>
                        <div class="table-responsive border rounded-3">
                            <table class="table table-sm table-striped mb-0 small">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Tipo</th>
                                        <th>Técnico</th>
                                        <th>Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($activo['mantenimientos'])): foreach($activo['mantenimientos'] as $mant): ?>
                                    <tr>
                                        <td><?= $mant['fecha_mantenimiento'] ?></td>
                                        <td><?= $mant['tipo'] ?></td>
                                        <td><?= $mant['tecnico_nombre'] ?></td>
                                        <td class="text-truncate" style="max-width: 200px;"><?= $mant['descripcion'] ?></td>
                                    </tr>
                                    <?php endforeach; else: ?>
                                    <tr><td colspan="4" class="text-center py-3 text-muted">Sin mantenimientos registrados</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Área de Firma -->
                    <div class="mt-5 pt-4 border-top">
                        <div class="text-center mb-4">
                            <h5 class="fw-bold">Validación de Hoja de Vida</h5>
                            <p class="text-muted small">Certifico que la información contenida en este documento corresponde al historial real del activo.</p>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-light border-0 fw-bold text-center small text-uppercase">
                                        Firma Responsable / Auditor IT
                                    </div>
                                    <div class="card-body text-center p-3">
                                        <?php if(!empty($activo['firma_hoja_vida'])): ?>
                                            <img src="<?= $activo['firma_hoja_vida'] ?>" class="img-fluid border rounded bg-white shadow-sm" style="max-height: 150px;">
                                            <div class="mt-2 text-success small fw-bold"><i class="fas fa-check-circle me-1"></i> Documento Validado</div>
                                        <?php else: ?>
                                            <div class="border rounded bg-white position-relative" style="border: 2px dashed #4f46e5 !important; height: 200px; width: 100%;">
                                                <canvas id="pad-firma" style="width: 100%; height: 100%; touch-action: none; display: block;"></canvas>
                                                <div class="text-muted small position-absolute top-50 start-50 translate-middle opacity-25" style="pointer-events: none; user-select: none;">Firmar Aquí</div>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted mt-1" onclick="signaturePad.clear()">
                                                <i class="fas fa-eraser me-1"></i> Limpiar
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if(empty($activo['firma_hoja_vida'])): ?>
                        <div class="text-center mt-4">
                            <button id="btn-save" class="btn btn-primary px-5 py-3 rounded-pill shadow-lg fw-bold">
                                <i class="fas fa-file-signature me-2"></i> Validar y Generar PDF
                            </button>
                        </div>
                        <?php else: ?>
                        <div class="text-center mt-4">
                            <?php if(!empty($activo['hoja_vida_pdf'])): ?>
                                <a href="<?= url('') . $activo['hoja_vida_pdf'] ?>" target="_blank" class="btn btn-danger btn-lg rounded-pill shadow-sm">
                                    <i class="fas fa-file-pdf me-2"></i> Descargar Documento
                                </a>
                            <?php else: ?>
                                <button id="btn-regen" class="btn btn-outline-secondary rounded-pill">
                                    <i class="fas fa-sync me-2"></i> Regenerar Documento
                                </button>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<?php ob_start(); ?>
<script>
    // Configurar CSRF para Axios
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    var signaturePad;
    var isPureUser = <?= isset($isPureUser) && $isPureUser ? 'true' : 'false' ?>;

    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById('pad-firma');
        if (canvas && isPureUser) {
            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
            }
            resizeCanvas();
            window.addEventListener("resize", resizeCanvas);

            signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 0)',
                penColor: 'rgb(30, 41, 59)'
            });
        }

        const btnSave = document.getElementById('btn-save');
        if(btnSave) {
            btnSave.onclick = function() {
                if (!isPureUser) { Swal.fire('No autorizado', 'Solo personal de TI puede validar la Hoja de Vida.', 'warning'); return; }
                if (!signaturePad || signaturePad.isEmpty()) {
                    Swal.fire('Atención', 'Por favor firme el documento.', 'warning');
                    return;
                }

                Swal.fire({
                    title: '¿Guardar Hoja de Vida?',
                    text: 'Se generará el archivo PDF oficial con esta firma.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, guardar',
                    confirmButtonColor: '#4f46e5'
                }).then((r) => {
                    if(r.isConfirmed) {
                        Swal.fire({title: 'Procesando...', didOpen: () => Swal.showLoading()});
                        
                        axios.post('<?= url('api/activos/firmar') ?>/<?= $activo['id'] ?>', {
                            firma_hoja_vida: signaturePad.toDataURL()
                        })
                        .then(res => {
                            Swal.fire('Éxito', res.data.message, 'success').then(() => location.reload());
                        })
                        .catch(err => {
                            Swal.fire('Error', err.response?.data?.message || 'Error desconocido', 'error');
                        });
                    }
                });
            }
        }
        
        // Manejar regeneración (opcional si falta el PDF pero hay firma)
        const btnRegen = document.getElementById('btn-regen');
        if(btnRegen) {
            btnRegen.onclick = function() {
                Swal.fire({title: 'Generando PDF', didOpen: () => Swal.showLoading()});
                axios.post('<?= url('api/activos/firmar') ?>/<?= $activo['id'] ?>', { regenerar: true })
                .then(res => {
                    Swal.fire('Listo', 'PDF Regenerado', 'success').then(() => location.reload());
                })
                .catch(err => Swal.fire('Error', 'No se pudo regenerar', 'error'));
            }
        }
    });

</script>
<?php $scripts = ob_get_clean(); ?>

<?php
// Vista de Firma de Acta de Baja
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                <div class="card-header bg-danger text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <a href="<?= url('bajas') ?>" class="btn btn-sm btn-outline-light rounded-pill me-3 px-3">
                                <i class="fas fa-arrow-left me-1"></i> Volver
                            </a>
                            <div>
                                <h4 class="mb-0 fw-800"><i class="fas fa-file-invoice me-2"></i>Acta de Baja de Activo</h4>
                                <p class="mb-0 opacity-75 small">Retiro Definitivo de Inventario</p>
                            </div>
                        </div>
                        <div class="badge bg-white text-danger px-3 py-2 rounded-pill shadow-sm">
                            <?= $baja['codigo_inventario'] ?>
                        </div>
                    </div>
                </div>

                <div class="card-body p-5 bg-white">
                    <!-- Resumen del Activo -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-3 text-center border-end">
                            <div class="avatar bg-light text-danger rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem;">
                                <i class="fas fa-trash-alt"></i>
                            </div>
                            <h5 class="fw-bold mb-1"><?= $baja['activo_nombre'] ?></h5>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Baja Definitiva</span>
                        </div>
                        <div class="col-md-9 ps-md-4">
                            <h6 class="fw-bold border-bottom pb-2 mb-3">Información del Equipo</h6>
                            <div class="row g-3">
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Marca</small>
                                    <strong><?= $baja['marca'] ?></strong>
                                </div>
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Modelo</small>
                                    <strong><?= $baja['modelo'] ?></strong>
                                </div>
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Serial</small>
                                    <strong class="font-monospace text-primary"><?= $baja['serial'] ?></strong>
                                </div>
                            </div>
                            
                            <h6 class="fw-bold border-bottom pb-2 mb-3 mt-4">Detalles de la Baja</h6>
                            <div class="row g-3">
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Fecha de Baja</small>
                                    <strong><?= date('d/m/Y H:i', strtotime($baja['fecha_baja'])) ?></strong>
                                </div>
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Motivo</small>
                                    <strong class="text-danger"><?= $baja['motivo'] ?></strong>
                                </div>
                                <div class="col-sm-4">
                                    <small class="text-muted d-block">Responsable TI</small>
                                    <strong><?= $baja['usuario_nombre'] ?></strong>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted d-block">Justificación Técnica / Observaciones</small>
                                    <div class="bg-light p-2 rounded border mt-1 small">
                                        <?= nl2br(htmlspecialchars($baja['descripcion'] ?? 'Sin observaciones adicionales.')) ?>
                                    </div>
                                </div>
                                <?php if(!empty($baja['evidencia_url'])): ?>
                                <div class="col-12">
                                    <small class="text-muted d-block">Evidencia Adjunta</small>
                                    <a href="<?= $baja['evidencia_url'] ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                                        <i class="fas fa-external-link-alt me-1"></i> Ver Documento / Evidencia
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <hr class="my-5">

                    <!-- Área de Firma -->
                    <div class="mt-5">
                        <div class="text-center mb-4">
                            <h5 class="fw-bold">Validación y Cierre de Acta</h5>
                            <p class="text-muted small">Certifico que el activo descrito anteriormente ha sido retirado del inventario activo por las razones expuestas.</p>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-light border-0 fw-bold text-center small text-uppercase">
                                        Firma Técnico Responsable
                                    </div>
                                    <div class="card-body text-center p-3">
                                        <?php if(!empty($baja['firma_tecnico'])): ?>
                                            <img src="<?= $baja['firma_tecnico'] ?>" class="img-fluid border rounded bg-white shadow-sm" style="max-height: 150px;">
                                            <div class="mt-2 text-success small fw-bold"><i class="fas fa-check-circle me-1"></i> Acta Firmada</div>
                                        <?php else: ?>
                                            <div class="border rounded bg-white position-relative" style="border: 2px dashed #dc3545 !important; height: 200px; width: 100%;">
                                                <canvas id="pad-firma" style="width: 100%; height: 100%; touch-action: none; display: block;"></canvas>
                                                <div class="text-muted small position-absolute top-50 start-50 translate-middle opacity-25" style="pointer-events: none; user-select: none;">Firmar Aquí</div>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted mt-1" onclick="signaturePad.clear()">
                                                <i class="fas fa-eraser me-1"></i> Limpiar Firma
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if(empty($baja['firma_tecnico'])): ?>
                        <div class="text-center mt-4">
                            <button id="btn-save" class="btn btn-danger px-5 py-3 rounded-pill shadow-lg fw-bold">
                                <i class="fas fa-file-signature me-2"></i> Firmar y Generar Acta PDF
                            </button>
                        </div>
                        <?php else: ?>
                        <div class="text-center mt-4">
                            <?php if(!empty($baja['acta_pdf'])): ?>
                                <a href="<?= url('') . $baja['acta_pdf'] ?>" target="_blank" class="btn btn-danger btn-lg rounded-pill shadow-sm">
                                    <i class="fas fa-file-pdf me-2"></i> Descargar Acta de Baja
                                </a>
                            <?php else: ?>
                                <button id="btn-regen" class="btn btn-outline-secondary rounded-pill">
                                    <i class="fas fa-sync me-2"></i> Regenerar PDF
                                </button>
                            <?php endif; ?>
                            <div class="mt-3">
                                <a href="<?= url('bajas') ?>" class="btn btn-link text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i> Volver al listado
                                </a>
                            </div>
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
                if (!isPureUser) { Swal.fire('No autorizado', 'Solo personal de TI puede firmar actas de baja.', 'warning'); return; }
                if (!signaturePad || signaturePad.isEmpty()) {
                    Swal.fire('Atención', 'Por favor firme el acta de baja.', 'warning');
                    return;
                }

                Swal.fire({
                    title: '¿Confirmar Firma del Acta?',
                    text: 'Se generará el archivo PDF oficial con esta firma.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, firmar',
                    confirmButtonColor: '#dc3545'
                }).then((r) => {
                    if(r.isConfirmed) {
                        Swal.fire({title: 'Generando Acta...', didOpen: () => Swal.showLoading()});
                        
                        axios.post('<?= url('api/bajas/firmar') ?>/<?= $baja['id'] ?>', {
                            firma_tecnico: signaturePad.toDataURL()
                        })
                        .then(res => {
                            Swal.fire('¡Éxito!', res.data.message, 'success').then(() => location.reload());
                        })
                        .catch(err => {
                            Swal.fire('Error', err.response?.data?.message || 'Error desconocido', 'error');
                        });
                    }
                });
            }
        }
        
        const btnRegen = document.getElementById('btn-regen');
        if(btnRegen) {
            btnRegen.onclick = function() {
                Swal.fire({title: 'Regenerando PDF...', didOpen: () => Swal.showLoading()});
                axios.post('<?= url('api/bajas/firmar') ?>/<?= $baja['id'] ?>', { regenerar: true })
                .then(res => {
                    Swal.fire('Listo', 'PDF Regenerado correctamente', 'success').then(() => location.reload());
                })
                .catch(err => Swal.fire('Error', 'No se pudo regenerar el PDF', 'error'));
            }
        }
    });
</script>
<?php $scripts = ob_get_clean(); ?>
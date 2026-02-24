<?php
// Vista de Firma de Acta de Mantenimiento
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg" style="border-radius: 15px;">
                <div class="card-header bg-dark text-white p-4 position-relative">
                    <a href="javascript:history.back()" class="btn btn-sm btn-outline-light position-absolute start-0 ms-4 top-50 translate-middle-y rounded-pill border-0">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                    <h5 class="mb-0 text-center fw-bold text-uppercase">
                        <i class="fas fa-file-signature me-2"></i> Acta de Mantenimiento / Intervención
                    </h5>
                    <p class="text-center mb-0 opacity-75 small">Orden #<?= $mantenimiento['id'] ?> - <?= $mantenimiento['fecha_mantenimiento'] ?></p>
                </div>
                <div class="card-body p-5">
                    
                    <!-- Detalles -->
                    <div class="bg-light p-4 rounded-3 mb-4">
                        <div class="row g-3">
                            <div class="col-md-6 border-end">
                                <small class="text-muted d-block fw-bold mb-1">Activo Intervenido</small>
                                <div class="fs-5 fw-bold"><?= $mantenimiento['activo_nombre'] ?></div>
                                <div class="text-muted small"><?= $mantenimiento['codigo_inventario'] ?></div>
                                <div class="text-muted small"><?= $mantenimiento['modelo'] ?> (SN: <?= $mantenimiento['serial'] ?>)</div>
                            </div>
                            <div class="col-md-6 ps-md-4">
                                <small class="text-muted d-block fw-bold mb-1">Detalle del Servicio</small>
                                <span class="badge bg-dark mb-1"><?= $mantenimiento['tipo'] ?></span>
                                <div class="small mt-1"><?= $mantenimiento['descripcion'] ?></div>
                                <div class="mt-2 text-success fw-bold small">Realizado por: <?= $mantenimiento['tecnico_nombre'] ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Firmas -->
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-center w-100">Firma Técnico IT (Funcionario)</label>
                            <div class="border rounded bg-white position-relative" style="border: 2px dashed #333 !important; height: 180px;">
                                <?php if($mantenimiento['firma_funcionario']): ?>
                                    <img src="<?= $mantenimiento['firma_funcionario'] ?>" class="w-100 h-100 object-fit-contain">
                                <?php else: ?>
                                    <canvas id="pad-f" class="w-100 h-100" style="touch-action: none;"></canvas>
                                    <div class="position-absolute bottom-0 end-0 p-1">
                                        <button class="btn btn-xs btn-light border btn-clear" data-pad="f"><i class="fas fa-eraser"></i></button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-center w-100">Firma Responsable (Usuario)</label>
                            <div class="border rounded bg-white position-relative" style="border: 2px dashed #333 !important; height: 180px;">
                                <?php if($mantenimiento['firma_responsable']): ?>
                                    <img src="<?= $mantenimiento['firma_responsable'] ?>" class="w-100 h-100 object-fit-contain">
                                <?php else: ?>
                                    <canvas id="pad-r" class="w-100 h-100" style="touch-action: none;"></canvas>
                                    <div class="position-absolute bottom-0 end-0 p-1">
                                        <button class="btn btn-xs btn-light border btn-clear" data-pad="r"><i class="fas fa-eraser"></i></button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <?php if($mantenimiento['acta_pdf']): ?>
                            <div class="alert alert-success border-0 shadow-sm">
                                <h5 class="fw-bold mb-1"><i class="fas fa-check-circle me-1"></i> Intervención Legalizada</h5>
                                <p class="small mb-3">El acta de mantenimiento ha sido firmada por ambas partes.</p>
                                
                                <?php if($isPureUser): ?>
                                    <a href="<?= url('') . $mantenimiento['acta_pdf'] ?>" target="_blank" class="btn btn-danger btn-lg rounded-pill shadow-sm">
                                        <i class="fas fa-file-pdf me-2"></i> Descargar Acta PDF
                                    </a>
                                    <div class="mt-3">
                                        <button id="btn-regen" class="btn btn-link btn-sm text-muted text-decoration-none">
                                            <i class="fas fa-sync me-1"></i> Regenerar Documento
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <div class="p-2 bg-white rounded-pill d-inline-block px-4 border">
                                        <span class="text-success fw-bold small"><i class="fas fa-check-double me-1"></i> Registro técnico archivado por TI</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="card bg-light border-0 p-4 rounded-4 mb-4">
                                <button id="btn-save" class="btn btn-primary btn-lg px-5 shadow-lg rounded-pill fw-bold mb-3">
                                    <i class="fas fa-save me-2"></i> Guardar Firmas
                                </button>
                                
                                <div class="small">
                                    <?php if(!$mantenimiento['firma_funcionario'] && !$mantenimiento['firma_responsable']): ?>
                                        <span class="text-muted"><i class="fas fa-info-circle me-1"></i> Se requieren <strong>ambas firmas</strong> para generar el acta oficial.</span>
                                    <?php elseif(!$mantenimiento['firma_funcionario']): ?>
                                        <span class="text-warning fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Falta la firma del Técnico (Funcionario)</span>
                                    <?php else: ?>
                                        <span class="text-warning fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Falta la firma del Responsable (Usuario)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= url('dist/signature_pad.min.js') ?>"></script>

<?php ob_start(); ?>
<script>
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let padF, padR;
    let isPureUser = <?= isset($isPureUser) && $isPureUser ? 'true' : 'false' ?>;

    document.addEventListener("DOMContentLoaded", function() {
        // Init Pad Funcionario (solo usuarios NO-funcionario)
        const c1 = document.getElementById('pad-f');
        if(c1 && isPureUser) {
            function resizeC1() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                c1.width = c1.offsetWidth * ratio;
                c1.height = c1.offsetHeight * ratio;
                c1.getContext("2d").scale(ratio, ratio);
            }
            resizeC1();
            window.addEventListener("resize", resizeC1);
            padF = new SignaturePad(c1, { penColor: 'rgb(0, 0, 0)' });
        }

        // Init Pad Responsable (solo usuarios funcionario)
        const c2 = document.getElementById('pad-r');
        if(c2 && !isPureUser) {
            function resizeC2() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                c2.width = c2.offsetWidth * ratio;
                c2.height = c2.offsetHeight * ratio;
                c2.getContext("2d").scale(ratio, ratio);
            }
            resizeC2();
            window.addEventListener("resize", resizeC2);
            padR = new SignaturePad(c2, { penColor: 'rgb(0, 0, 0)' });
        }

        // Clear buttons
        document.querySelectorAll('.btn-clear').forEach(btn => {
            btn.addEventListener('click', () => {
                if(btn.dataset.pad === 'f' && padF) padF.clear();
                if(btn.dataset.pad === 'r' && padR) padR.clear();
            });
        });

        const btnSave = document.getElementById('btn-save');
        if(btnSave) {
            btnSave.onclick = function() {
                // Collect signatures
                const data = {};
                // If pad exists, get data. If not (already signed), don't send anything (handled by controller logic usually, but here we might want to preserve)
                // Controller updates only if not empty.
                
                if(isPureUser && padF && !padF.isEmpty()) data.firma_funcionario = padF.toDataURL();
                if(!isPureUser && padR && !padR.isEmpty()) data.firma_responsable = padR.toDataURL();

                if(Object.keys(data).length === 0) {
                    Swal.fire('Atención', 'Debe agregar al menos una firma nueva para guardar.', 'warning');
                    return;
                }

                Swal.fire({
                    title: 'Guardar Acta',
                    text: 'Se registrarán las firmas y se intentará generar el PDF.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, guardar',
                    confirmButtonColor: '#1e293b'
                }).then((r) => {
                    if(r.isConfirmed) {
                        Swal.fire({title: 'Procesando...', didOpen: () => Swal.showLoading()});
                        
                        axios.post('<?= url('api/mantenimientos/firmar') ?>/<?= $mantenimiento['id'] ?>', data)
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

        const btnRegen = document.getElementById('btn-regen');
        if(btnRegen) {
            btnRegen.onclick = function() {
                Swal.fire({title: 'Generando PDF...', didOpen: () => Swal.showLoading()});
                axios.post('<?= url('api/mantenimientos/firmar') ?>/<?= $mantenimiento['id'] ?>', { regenerar: true })
                .then(res => {
                    Swal.fire('Listo', 'Acta regenerada', 'success').then(() => location.reload());
                })
                .catch(err => Swal.fire('Error', 'No se pudo regenerar', 'error'));
            }
        }
    });
</script>
<?php $scripts = ob_get_clean(); ?>

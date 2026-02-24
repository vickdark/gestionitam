<div class="container-fluid py-4 min-vh-100 d-flex flex-column justify-content-center" style="background: #f1f5f9;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-danger text-white p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <a href="javascript:history.back()" class="btn btn-sm btn-outline-light rounded-pill border-0 me-3">
                                <i class="fas fa-arrow-left me-1"></i> Volver
                            </a>
                            <h4 class="mb-0 fw-800"><i class="fas fa-undo me-2"></i>Devolución de Activo</h4>
                        </div>
                        <div class="badge bg-white text-danger px-3 py-2 rounded-pill shadow-sm">
                            ACTA #<?= str_pad($acta['id'], 6, '0', STR_PAD_LEFT) ?>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="row g-0">
                        <!-- Info Panel -->
                        <div class="col-lg-4 bg-light p-4 border-end">
                            <h6 class="text-uppercase text-muted fw-bold mb-3 small tracking-wide">Detalles del Activo</h6>
                            
                            <div class="mb-4">
                                <h5 class="fw-bold mb-1"><?= $acta['activo_nombre'] ?></h5>
                                <div class="text-muted small"><?= $acta['codigo_inventario'] ?></div>
                            </div>

                            <div class="mb-4">
                                <label class="small text-muted fw-bold d-block">Marca / Modelo</label>
                                <span><?= $acta['marca'] ?> - <?= $acta['modelo'] ?></span>
                            </div>

                            <div class="mb-4">
                                <label class="small text-muted fw-bold d-block">Serial</label>
                                <span class="font-monospace bg-white px-2 py-1 rounded border"><?= $acta['serial'] ?></span>
                            </div>

                            <hr class="my-4">

                            <h6 class="text-uppercase text-muted fw-bold mb-3 small tracking-wide">Funcionario (Devuelve)</h6>
                            <div class="d-flex align-items-center">
                                <div class="avatar bg-danger text-white rounded-circle me-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.2rem;">
                                    <?= substr($acta['funcionario_nombre'], 0, 1) ?>
                                </div>
                                <div>
                                    <div class="fw-bold"><?= $acta['funcionario_nombre'] ?></div>
                                    <div class="small text-muted"><?= $acta['identificacion'] ?></div>
                                    <div class="small text-muted"><?= $acta['cargo'] ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Signature Panel -->
                        <div class="col-lg-8 p-4 bg-white">
                            <div class="text-center mb-4">
                                <h5 class="fw-bold">Firma de Paz y Salvo</h5>
                                <p class="text-muted small">Al firmar, el funcionario certifica la devolución del bien y el área de TI lo recibe a satisfacción.</p>
                            </div>

                            <div class="row g-4">
                                <!-- Funcionario -->
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column">
                                        <div class="text-center mb-3">
                                            <span class="badge bg-danger mb-2">Funcionario</span>
                                            <h6 class="fw-bold mb-0">Quien Entrega</h6>
                                        </div>

                                        <div class="flex-grow-1 d-flex flex-column justify-content-center">
                                            <?php if(!empty($acta['firma_devolucion_funcionario'])): ?>
                                                <img src="<?= $acta['firma_devolucion_funcionario'] ?>" class="img-fluid border rounded bg-white shadow-sm" style="max-height: 150px;">
                                                <div class="mt-2 text-success small fw-bold text-center"><i class="fas fa-check-circle me-1"></i> Firmado</div>
                                            <?php else: ?>
                                                <div class="border rounded bg-white position-relative" style="border: 2px dashed #fca5a5 !important; height: 200px; width: 100%;">
                                                    <canvas id="pad-funcionario" style="width: 100%; height: 100%; touch-action: none; display: block;"></canvas>
                                                    <div class="text-muted small position-absolute top-50 start-50 translate-middle opacity-25 text-center" style="pointer-events: none; user-select: none;">
                                                        Firma del Funcionario<br>(Devolución)
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-link text-decoration-none text-danger mt-1" onclick="clearPad('funcionario')">
                                                    <i class="fas fa-eraser me-1"></i> Limpiar
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- IT -->
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column">
                                        <div class="text-center mb-3">
                                            <span class="badge bg-dark mb-2">Infraestructura TI</span>
                                            <h6 class="fw-bold mb-0">Quien Recibe</h6>
                                        </div>

                                        <div class="flex-grow-1 d-flex flex-column justify-content-center">
                                            <?php if(!empty($acta['firma_devolucion_entrega'])): ?>
                                                <img src="<?= $acta['firma_devolucion_entrega'] ?>" class="img-fluid border rounded bg-white shadow-sm" style="max-height: 150px;">
                                                <div class="mt-2 text-success small fw-bold text-center"><i class="fas fa-check-circle me-1"></i> Firmado</div>
                                            <?php else: ?>
                                                <div class="border rounded bg-white position-relative" style="border: 2px dashed #cbd5e1 !important; height: 200px; width: 100%;">
                                                    <canvas id="pad-entrega" style="width: 100%; height: 100%; touch-action: none; display: block;"></canvas>
                                                    <div class="text-muted small position-absolute top-50 start-50 translate-middle opacity-25 text-center" style="pointer-events: none; user-select: none;">
                                                        Firma Responsable IT<br>(Recepción)
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted mt-1" onclick="clearPad('entrega')">
                                                    <i class="fas fa-eraser me-1"></i> Limpiar
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Observaciones de Devolución -->
                            <div class="mt-4">
                                <label class="form-label small fw-bold text-muted">Observaciones de Estado en Devolución</label>
                                <?php if($acta['observaciones_devolucion'] ?? null): ?>
                                    <div class="alert alert-light border small text-muted">
                                        <?= nl2br($acta['observaciones_devolucion']) ?>
                                    </div>
                                <?php else: ?>
                                    <textarea id="obs_devolucion" class="form-control" rows="2" placeholder="Describa el estado visual y funcional del equipo al recibirlo..."></textarea>
                                <?php endif; ?>
                            </div>

                            <!-- Acciones -->
                            <?php if(empty($acta['firma_devolucion_funcionario']) || empty($acta['firma_devolucion_entrega'])): ?>
                                <div class="mt-4 pt-3 border-top text-center">
                                    <button id="btn-save-devolucion" class="btn btn-danger btn-lg px-5 rounded-3 fw-bold shadow-sm mb-3">
                                        <i class="fas fa-save me-2"></i> Guardar Firma Próvisoria
                                    </button>
                                    
                                    <div class="p-2 bg-light rounded border small">
                                        <?php if(empty($acta['firma_devolucion_funcionario']) && empty($acta['firma_devolucion_entrega'])): ?>
                                            <span class="text-muted"><i class="fas fa-info-circle me-1"></i> Se requieren ambas firmas para sellar el paz y salvo.</span>
                                        <?php elseif(empty($acta['firma_devolucion_funcionario'])): ?>
                                            <span class="text-warning fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Falta firma del Funcionario (Devolución)</span>
                                        <?php else: ?>
                                            <span class="text-warning fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Falta firma del Responsable IT (Recepción)</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success mt-4 text-center border-0 shadow-sm">
                                    <h5 class="fw-bold mb-1"><i class="fas fa-clipboard-check me-2"></i> Activo Retornado y Paz y Salvo Firmado</h5>
                                    <p class="mb-3 small">El proceso legal de descarga ha finalizado.</p>
                                    
                                    <?php if(!empty($acta['acta_devolucion_pdf']) && $isPureUser): ?>
                                        <a href="<?= url('public/' . $acta['acta_devolucion_pdf']) ?>" target="_blank" class="btn btn-danger px-4 rounded-pill shadow-sm">
                                            <i class="fas fa-file-pdf me-2"></i> Descargar Paz y Salvo (PDF)
                                        </a>
                                    <?php elseif(!empty($acta['acta_devolucion_pdf'])): ?>
                                        <div class="alert alert-info py-2 small border-0 mb-0">
                                            <i class="fas fa-check-double me-1"></i> Proceso completado. El acta legal será archivada por la unidad de TI.
                                        </div>
                                    <?php elseif($isPureUser): ?>
                                        <button id="btn-regen-pdf" class="btn btn-outline-secondary btn-sm rounded-pill">
                                            <i class="fas fa-sync me-1"></i> Generar PDF Final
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
</div>

<!-- Cargar SignaturePad desde local -->
<script src="<?= url('dist/signature_pad.min.js') ?>"></script>

<?php ob_start(); ?>
<script>
    // Configurar CSRF para Axios
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Variables globales
    var pads = {};
    var isPureUser = <?= isset($isPureUser) && $isPureUser ? 'true' : 'false' ?>;

    function initSignaturePads() {
        if (typeof SignaturePad === 'undefined') {
            console.error("Librería SignaturePad no cargada. Reintentando...");
            setTimeout(initSignaturePads, 1000);
            return;
        }

        var rolesToEnable = isPureUser ? ['entrega'] : ['funcionario'];
        ['funcionario','entrega'].forEach(role => {
            const canvas = document.getElementById(`pad-${role}`);
            if (canvas && rolesToEnable.indexOf(role) === -1) { canvas.style.pointerEvents='none'; canvas.style.opacity='0.6'; canvas.title='No autorizado para firmar aquí'; }
        });

        rolesToEnable.forEach(role => {
            const canvas = document.getElementById(`pad-${role}`);
            if (canvas && !pads[role]) {
                function resizeCanvas() {
                    const ratio = Math.max(window.devicePixelRatio || 1, 1);
                    canvas.width = canvas.offsetWidth * ratio;
                    canvas.height = canvas.offsetHeight * ratio;
                    canvas.getContext("2d").scale(ratio, ratio);
                }
                
                resizeCanvas();
                
                try {
                    pads[role] = new SignaturePad(canvas, {
                        backgroundColor: 'rgba(255, 255, 255, 0)',
                        penColor: role === 'funcionario' ? 'rgb(220, 38, 38)' : 'rgb(30, 41, 59)', // Rojo para func
                        velocityFilterWeight: 0.7
                    });
                } catch (e) {
                    console.error(e);
                }

                window.addEventListener("resize", () => { resizeCanvas(); pads[role].clear(); });
            }
        });

        // Configurar botón guardar devolucion
        const btnSave = document.getElementById('btn-save-devolucion');
        if (btnSave) {
            btnSave.onclick = function() { procesarDevolucion(); };
        }
        
        // Botón regenerar
        const btnRegen = document.getElementById('btn-regen-pdf');
        if (btnRegen) {
            btnRegen.onclick = function() {
                 procesarDevolucion(true);
            };
        }
    }

    function procesarDevolucion(regenerar = false) {
        let payload = {};
        
        if (regenerar) {
            payload.regenerar = true;
        } else {
            let missing = false;
            // Recolectar firmas (solo rol permitido)
            var rolesToEnable = (<?= isset($isPureUser) && $isPureUser ? 'true' : 'false' ?>) ? ['entrega'] : ['funcionario'];
            rolesToEnable.forEach(role => {
                var pad = pads[role];
                if (pad) {
                    if (pad.isEmpty()) missing = true;
                    else if (role === 'funcionario') payload.firma_devolucion_funcionario = pad.toDataURL();
                    else payload.firma_devolucion_entrega = pad.toDataURL();
                }
            });
            
            // Observaciones
            const obs = document.getElementById('obs_devolucion');
            if(obs) payload.observaciones_devolucion = obs.value;

            if (Object.keys(payload).length === 0) {
                Swal.fire('Información', 'Por favor realice al menos una firma antes de guardar.', 'info');
                return;
            }
        }

        Swal.fire({
            title: regenerar ? 'Generando PDF...' : '¿Finalizar Devolución?',
            text: regenerar ? 'Espere un momento' : "El equipo pasará a estado DISPONIBLE y se finalizará la custodia.",
            icon: 'warning',
            showCancelButton: !regenerar,
            confirmButtonText: 'Sí, finalizar y firmar',
            confirmButtonColor: '#dc2626'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Procesando...', didOpen: () => Swal.showLoading() });
                
                // Usamos la misma ruta de "retirar" pero ahora es POST con datos
                axios.post("<?= url('api/asignaciones/retirar') ?>/<?= $acta['activo_id'] ?>", payload) 
                    // OJO: retirar originalmente recibe activo_id en URL. 
                    // Mi nuevo metodo en controller usará el ID de asignación si es posible, 
                    // pero para mantener compatibilidad con retirar($activo_id) actual, 
                    // tendré que ajustar el controller para que busque la asignación activa de ese activo.
                    .then(res => {
                        Swal.fire('¡Devolución Exitosa!', res.data.message, 'success')
                            .then(() => location.reload());
                    })
                    .catch(err => {
                        Swal.fire('Error', err.response?.data?.message || 'Error al guardar', 'error');
                    });
            }
        });
    }

    window.clearPad = (role) => { if (pads[role]) pads[role].clear(); };

    if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", initSignaturePads);
    else initSignaturePads();
    window.addEventListener("load", initSignaturePads);

</script>
<?php $scripts = ob_get_clean(); ?>

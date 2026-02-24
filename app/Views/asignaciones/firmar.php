<?php
// Vista de Firma Electrónica - Acta de Entrega
$sw = json_decode($acta['software_instalado'], true) ?: [];
$specs = json_decode($acta['especificaciones_entrega'], true) ?: $acta['especificaciones_entrega'];
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                <div class="row g-0">
                    <div class="col-md-4 bg-dark text-white p-5 d-flex flex-column justify-content-between position-relative">
                        <a href="javascript:history.back()" class="btn btn-xs btn-outline-light position-absolute start-0 ms-3 top-0 mt-3 rounded-pill border-0">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                        <div>
                            <div class="mb-4">
                                <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                                <h3 class="fw-bold">Legalización Digital</h3>
                                <p class="small opacity-75">Este documento tiene validez legal y técnica. Al firmar, usted acepta la custodia del bien.</p>
                            </div>
                            
                            <div class="mb-4">
                                <h6 class="text-uppercase small fw-bold text-primary">Funcionario</h6>
                                <p class="mb-1 fw-bold"><?= $acta['funcionario_nombre'] ?></p>
                                <p class="small opacity-50"><?= $acta['cargo'] ?></p>
                            </div>

                            <div class="mb-4">
                                <h6 class="text-uppercase small fw-bold text-primary">Equipo</h6>
                                <p class="mb-1 fw-bold"><?= $acta['activo_nombre'] ?></p>
                                <p class="small opacity-50">S/N: <?= $acta['serial'] ?></p>
                            </div>

                            <div class="mb-4">
                                <h6 class="text-uppercase small fw-bold text-primary">Fecha de Entrega</h6>
                                <p class="mb-1 fw-bold"><?= $acta['fecha_entrega'] ?></p>
                            </div>
                        </div>

                        <div class="alert alert-primary bg-primary border-0 text-white small py-2">
                            <i class="fas fa-info-circle me-2"></i> ID Acta: #<?= str_pad($acta['id'], 6, '0', STR_PAD_LEFT) ?>
                        </div>
                    </div>

                    <!-- Contenido del Acta -->
                    <div class="col-md-8 bg-white p-5">
                        <h2 class="fw-800 mb-4 text-slate-800">Acta de Entrega y Responsabilidad</h2>
                        
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark border-bottom pb-2">1. Detalles Técnicos y Estado</h6>
                            <div class="row small g-3 mt-1">
                                <div class="col-6"><strong>Marca:</strong> <?= $acta['marca'] ?></div>
                                <div class="col-6"><strong>Modelo:</strong> <?= $acta['modelo'] ?></div>
                                <div class="col-6"><strong>Código:</strong> <?= $acta['codigo_inventario'] ?></div>
                                <div class="col-12 border-top pt-2">
                                    <strong>Ficha Técnica:</strong><br>
                                    <?php 
                                        $fichas = json_decode($acta['especificaciones_entrega'], true) ?: [];
                                        if(!empty($fichas)):
                                            foreach($fichas as $label => $val):
                                                echo "<span class='badge bg-light text-dark border me-1'>".ucfirst($label).": $val</span>";
                                            endforeach;
                                        else:
                                            echo "<span class='text-muted'>No registra especificaciones detalladas</span>";
                                        endif;
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold text-dark border-bottom pb-2">2. Software Instalado</h6>
                            <ul class="list-unstyled small mt-2">
                                <?php foreach($sw as $item): ?>
                                    <li><i class="fas fa-check-circle text-success me-2"></i> <?= $item ?></li>
                                <?php endforeach; ?>
                                <?php if(empty($sw)): ?> <li class="text-muted italic">No registra software adicional</li> <?php endif; ?>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold text-dark border-bottom pb-2">3. Términos de Responsabilidad</h6>
                            <p class="small text-muted text-justify">
                                <?= nl2br($acta['notas_responsabilidad']) ?>
                            </p>
                        </div>

                        <!-- Espacio de Firmas -->
                        <div class="mt-5 pt-4 border-top">
                            <h6 class="fw-bold text-dark mb-4 text-center text-uppercase">Legalización del Documento</h6>
                            
                            <div class="row g-4 justify-content-center">
                                <!-- Firma Funcionario (Recibe) -->
                                <div class="col-md-6">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-header bg-light border-0 fw-bold text-center">
                                            RECIBE (FUNCIONARIO)
                                        </div>
                                        <div class="card-body text-center p-3">
                                            <?php if($acta['firma_funcionario']): ?>
                                                <img src="<?= $acta['firma_funcionario'] ?>" class="img-fluid border rounded bg-white shadow-sm" style="max-height: 150px;">
                                                <div class="mt-2 text-success small fw-bold"><i class="fas fa-check-circle me-1"></i> Firmado el <?= date('d/m/Y', strtotime($acta['updated_at'] ?? 'now')) ?></div>
                                            <?php else: ?>
                                                <div class="border rounded bg-white position-relative" style="border: 2px dashed #cbd5e1 !important; height: 200px; width: 100%;">
                                                    <!-- FORZAR ESTILOS CRÍTICOS -->
                                                    <canvas id="pad-funcionario" style="width: 100%; height: 100%; touch-action: none; display: block;"></canvas>
                                                    <div class="text-muted small position-absolute top-50 start-50 translate-middle opacity-25" style="pointer-events: none; user-select: none;">Firmar Aquí</div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted mt-1" onclick="clearPad('funcionario')">
                                                    <i class="fas fa-eraser me-1"></i> Limpiar
                                                </button>
                                            <?php endif; ?>
                                            <p class="small text-muted mt-2 mb-0"><?= $acta['funcionario_nombre'] ?></p>
                                            <p class="small text-muted opacity-75" style="font-size: 0.75rem"><?= $acta['identificacion'] ?></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Firma Entrega (Responsable IT) -->
                                <div class="col-md-6">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-header bg-light border-0 fw-bold text-center">
                                            ENTREGA (RESPONSABLE IT)
                                        </div>
                                        <div class="card-body text-center p-3">
                                            <?php if(!empty($acta['firma_entrega'])): ?>
                                                <img src="<?= $acta['firma_entrega'] ?>" class="img-fluid border rounded bg-white shadow-sm" style="max-height: 150px;">
                                                <div class="mt-2 text-success small fw-bold"><i class="fas fa-check-circle me-1"></i> Firmado</div>
                                            <?php else: ?>
                                                <div class="border rounded bg-white position-relative" style="border: 2px dashed #cbd5e1 !important; height: 200px; width: 100%;">
                                                    <!-- FORZAR ESTILOS CRÍTICOS -->
                                                    <canvas id="pad-entrega" style="width: 100%; height: 100%; touch-action: none; display: block;"></canvas>
                                                    <div class="text-muted small position-absolute top-50 start-50 translate-middle opacity-25" style="pointer-events: none; user-select: none;">Firmar Aquí</div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted mt-1" onclick="clearPad('entrega')">
                                                    <i class="fas fa-eraser me-1"></i> Limpiar
                                                </button>
                                            <?php endif; ?>
                                            <p class="small text-muted mt-2 mb-0">Unidad de Tecnología</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if(!$acta['firma_funcionario'] || empty($acta['firma_entrega'])): ?>
                                <div class="text-center mt-5">
                                    <button id="btn-save-all" class="btn btn-primary px-5 py-3 rounded-pill shadow-lg fw-bold fs-5">
                                        <i class="fas fa-save me-2"></i> Guardar Firma(s) Actual(es)
                                    </button>
                                    
                                    <div class="mt-4 p-3 bg-light rounded-3 border">
                                        <?php if(!$acta['firma_funcionario'] && empty($acta['firma_entrega'])): ?>
                                            <p class="mb-0 text-muted small"><i class="fas fa-info-circle me-1"></i> El documento requiere la firma de <strong>ambas partes</strong> para generar el PDF legal.</p>
                                        <?php elseif(!$acta['firma_funcionario']): ?>
                                            <p class="mb-0 text-warning fw-bold small"><i class="fas fa-exclamation-triangle me-1"></i> Falta la firma del <strong>Funcionario (Recibe)</strong></p>
                                        <?php else: ?>
                                            <p class="mb-0 text-warning fw-bold small"><i class="fas fa-exclamation-triangle me-1"></i> Falta la firma del <strong>Responsable IT (Entrega)</strong></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success mt-4 text-center border-0 shadow-sm">
                                    <h5 class="fw-bold mb-1"><i class="fas fa-lock me-2"></i> Documento Legalizado</h5>
                                    <p class="mb-3 small">Todas las partes han firmado correctamente.</p>
                                    
                                    <?php if(!empty($acta['acta_pdf']) && $isPureUser): ?>
                                        <a href="<?= url('public/' . $acta['acta_pdf']) ?>" target="_blank" class="btn btn-success px-4 rounded-pill shadow-sm">
                                            <i class="fas fa-file-pdf me-2"></i> Descargar Acta Firmada (PDF)
                                        </a>
                                    <?php elseif(!empty($acta['acta_pdf'])): ?>
                                        <div class="alert alert-info py-2 small border-0 mb-0">
                                            <i class="fas fa-check-double me-1"></i> Documento legalizado. La unidad de TI archivará el acta oficial.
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

    // Variables globales para depuración
    var pads = {};
    var isPureUser = <?= isset($isPureUser) && $isPureUser ? 'true' : 'false' ?>;

    function initSignaturePads() {
        console.log("Iniciando sistema de firmas...");

        if (typeof SignaturePad === 'undefined') {
            console.error("Error: Librería SignaturePad no cargada. Reintentando en 1s...");
            setTimeout(initSignaturePads, 1000);
            return;
        }

        var rolesToEnable = isPureUser ? ['entrega'] : ['funcionario'];
        ['funcionario','entrega'].forEach(role => {
            const c = document.getElementById(`pad-${role}`);
            if (c && rolesToEnable.indexOf(role) === -1) { c.style.pointerEvents='none'; c.style.opacity='0.6'; c.title='No autorizado para firmar aquí'; }
        });

        rolesToEnable.forEach(role => {
            const canvas = document.getElementById(`pad-${role}`);
            if (canvas && !pads[role]) { // Evitar reinicializar si ya existe
                console.log(`Configurando canvas para: ${role}`);
                
                // Asegurar dimensiones físicas
                function resizeCanvas() {
                    const ratio = Math.max(window.devicePixelRatio || 1, 1);
                    canvas.width = canvas.offsetWidth * ratio;
                    canvas.height = canvas.offsetHeight * ratio;
                    canvas.getContext("2d").scale(ratio, ratio);
                    console.log(`Canvas ${role} redimensionado: ${canvas.width}x${canvas.height}`);
                }
                
                // Ejecutar resize inicial
                resizeCanvas();
                
                // Inicializar librería
                try {
                    pads[role] = new SignaturePad(canvas, {
                        backgroundColor: 'rgba(255, 255, 255, 0)',
                        penColor: 'rgb(30, 41, 59)',
                        velocityFilterWeight: 0.7
                    });
                    console.log(`Pad ${role} inicializado correctamente.`);
                } catch (e) {
                    console.error(`Error al crear SignaturePad para ${role}:`, e);
                }

                // Listener para resize
                window.addEventListener("resize", () => {
                    resizeCanvas();
                    pads[role].clear();
                });
            } else {
                if(!canvas) console.log(`Canvas no encontrado para rol: ${role} (posiblemente ya firmado)`);
            }
        });

        // Configurar botón guardar
        const btnSave = document.getElementById('btn-save-all');
        if (btnSave) {
            console.log("Botón de guardar encontrado y configurado.");
            btnSave.onclick = function() { procesarGuardado(); };
        }

        // Configurar botón regenerar PDF
        const btnRegen = document.getElementById('btn-regen-pdf');
        if (btnRegen) {
            btnRegen.onclick = function() {
                Swal.fire({
                    title: 'Generando PDF',
                    text: 'Por favor espere...',
                    didOpen: () => Swal.showLoading()
                });

                axios.post("<?= url('api/asignaciones/firmar') ?>/<?= $acta['id'] ?>", { regenerar: true })
                    .then(res => {
                        Swal.fire('¡Listo!', res.data.message, 'success').then(() => location.reload());
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire('Error', 'No se pudo generar el PDF.', 'error');
                    });
            };
        }
    }

    function procesarGuardado() {
        let payload = {};
        let missing = false;

        // Recolectar firmas (solo rol permitido)
        var rolesToEnable = (<?= isset($isPureUser) && $isPureUser ? 'true' : 'false' ?>) ? ['entrega'] : ['funcionario'];
        rolesToEnable.forEach(role => {
            var pad = pads[role];
            if (pad) {
                if (pad.isEmpty()) missing = true;
                else if (role === 'funcionario') payload.firma_funcionario = pad.toDataURL();
                else payload.firma_entrega = pad.toDataURL();
            }
        });

        console.log("Estado de firmas:", { missing, payload });

        if (Object.keys(payload).length === 0) {
            Swal.fire('Atención', 'Por favor realice al menos una firma antes de guardar.', 'warning');
            return;
        }

        if (Object.keys(payload).length === 0) {
            Swal.fire('Información', 'No se detectaron nuevas firmas para guardar.', 'info');
            return;
        }

        Swal.fire({
            title: '¿Legalizar Acta?',
            text: "Esta acción guardará las firmas digitales de forma permanente y no podrá deshacerse.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, legalizar documento',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#10b981'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Guardando...', didOpen: () => Swal.showLoading() });
                
                axios.post("<?= url('api/asignaciones/firmar') ?>/<?= $acta['id'] ?>", payload)
                    .then(res => {
                        Swal.fire('¡Documento Legalizado!', res.data.message, 'success')
                            .then(() => location.reload());
                    })
                    .catch(err => {
                        console.error("Error al guardar:", err);
                        Swal.fire('Error', err.response?.data?.message || 'Error de conexión al guardar.', 'error');
                    });
            }
        });
    }

    // Limpiar pad
    window.clearPad = (role) => {
        if (pads[role]) {
            pads[role].clear();
            console.log(`Pad ${role} limpiado.`);
        }
    };

    // Inicialización al cargar
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initSignaturePads);
    } else {
        initSignaturePads();
    }
    
    // Respaldo por si acaso
    window.addEventListener("load", initSignaturePads);

</script>
<?php $scripts = ob_get_clean(); ?>

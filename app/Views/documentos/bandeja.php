<?php
$pageTitle = "Bandeja de Documentos";
$pageSubtitle = "Revisa y firma los documentos electrónicos asociados a tu cargo.";
?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('dashboard') ?>">Inicio</a></li>
                <li class="breadcrumb-item active">Mis Documentos Pendientes</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3">
            <div class="bg-primary text-white p-3 rounded-circle shadow-sm">
                <i class="fas fa-file-signature fa-2x"></i>
            </div>
            <div>
                <h2 class="mb-0 fw-bold text-dark">Bandeja de Documentos</h2>
                <p class="text-muted mb-0">Revisa y firma los documentos electrónicos asociados a tu cargo.</p>
            </div>
        </div>
    </div>
</div>

    <div class="row g-4">
        <!-- Panel de Estadísticas Rápidas -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-primary-light p-3 rounded-4">
                            <i class="fas fa-file-invoice text-primary fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small uppercase fw-bold mb-0">Actas de Entrega</h6>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="display-5 fw-bold mb-0 text-primary"><?= count($asignaciones) ?></h2>
                        <span class="text-muted fw-medium"> pendientes</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-warning-light p-3 rounded-4">
                            <i class="fas fa-tools text-warning fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small uppercase fw-bold mb-0">Mantenimientos IT</h6>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="display-5 fw-bold mb-0 text-warning"><?= count($mantenimientos) ?></h2>
                        <span class="text-muted fw-medium"> por validar</span>
                    </div>
                </div>
            </div>
        </div>
        <?php if (!$funcionario): ?>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-success-light p-3 rounded-4">
                            <i class="fas fa-id-card-alt text-success fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small uppercase fw-bold mb-0">Hojas de Vida</h6>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="display-5 fw-bold mb-0 text-success"><?= count($hojas_vida) ?></h2>
                        <span class="text-muted fw-medium"> sin firmar</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 mt-4">
            <div class="card border-0 bg-primary text-white shadow-sm rounded-4 h-100">
                <div class="card-body d-flex align-items-center p-3">
                    <div class="me-3">
                        <i class="fas fa-info-circle fa-2x opacity-50"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Modo Administrador/Técnico</h6>
                        <p class="small mb-0 opacity-75">No estás vinculado a un funcionario físico. Estás viendo los documentos que has emitido y que requieren tu firma de entrega o responsabilidad técnica.</p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Pestañas de Documentos -->
    <div class="card border-0 shadow-sm rounded-4 mt-4">
        <div class="card-header bg-white border-0 py-3">
            <ul class="nav nav-pills card-header-pills" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill fw-bold" id="asignaciones-tab" data-bs-toggle="pill" data-bs-target="#pills-asignaciones" type="button" role="tab">
                        <i class="fas fa-laptop me-2"></i> Activos Asignados
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill fw-bold" id="mantenimientos-tab" data-bs-toggle="pill" data-bs-target="#pills-mantenimientos" type="button" role="tab">
                        <i class="fas fa-wrench me-2"></i> Mantenimientos
                    </button>
                </li>
                <?php if (!$funcionario): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill fw-bold" id="hv-tab" data-bs-toggle="pill" data-bs-target="#pills-hv" type="button" role="tab">
                        <i class="fas fa-clipboard-list me-2"></i> Hojas de Vida
                    </button>
                </li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content" id="pills-tabContent">
                <!-- Tab Asignaciones -->
                <div class="tab-pane fade show active" id="pills-asignaciones" role="tabpanel">
                    <?php if (empty($asignaciones)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle fa-4x text-success opacity-25 mb-3"></i>
                            <h5 class="text-muted">¡Todo al día! No tienes asignaciones pendientes de firma.</h5>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Activo / Dispositivo</th>
                                        <th>Cód. Inventario</th>
                                        <th>Tipo Firma</th>
                                        <th>Fecha</th>
                                        <th class="text-end pe-4">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($asignaciones as $asig): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light p-2 rounded me-3">
                                                        <i class="fas fa-desktop text-muted"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold"><?= e($asig['activo_nombre']) ?></div>
                                                        <div class="small text-muted"><?= e($asig['funcionario_nombre'] ?? 'Personal IT') ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-light text-dark border"><?= e($asig['codigo_inventario']) ?></span></td>
                                            <td>
                                                <?php if($asig['rol_firma'] === 'receptor'): ?>
                                                    <span class="badge bg-success-light text-success"><i class="fas fa-download me-1"></i> Firma de Recibido</span>
                                                <?php elseif($asig['rol_firma'] === 'responsable_entrega'): ?>
                                                    <span class="badge bg-primary-light text-primary"><i class="fas fa-upload me-1"></i> Firma de Entrega</span>
                                                <?php elseif($asig['rol_firma'] === 'devolucion_funcionario'): ?>
                                                    <span class="badge bg-danger-light text-danger"><i class="fas fa-undo me-1"></i> Devolución (Entregar)</span>
                                                <?php elseif($asig['rol_firma'] === 'devolucion_it'): ?>
                                                    <span class="badge bg-dark-light text-dark"><i class="fas fa-archive me-1"></i> Devolución (Recibir IT)</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($asig['fecha_asignacion'])) ?></td>
                                            <td class="text-end pe-4">
                                                <?php 
                                                    $urlFirma = url("asignaciones/firmar/{$asig['id']}");
                                                    if(strpos($asig['rol_firma'], 'devolucion') !== false) {
                                                        $urlFirma = url("asignaciones/retirar/{$asig['activo_id']}");
                                                    }
                                                ?>
                                                <a href="<?= $urlFirma ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                                                    <i class="fas fa-pen-nib me-1"></i> Firmar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Tab Mantenimientos -->
                <div class="tab-pane fade" id="pills-mantenimientos" role="tabpanel">
                    <?php if (empty($mantenimientos)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-check fa-4x text-success opacity-25 mb-3"></i>
                            <h5 class="text-muted">No hay reportes de mantenimiento pendientes por tu verificación.</h5>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Fecha</th>
                                        <th>Activo</th>
                                        <th>Tipo Firma</th>
                                        <th>Descripción</th>
                                        <th class="text-end pe-4">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($mantenimientos as $mant): ?>
                                        <tr>
                                            <td class="ps-4"><?= date('d/m/Y', strtotime($mant['fecha_mantenimiento'])) ?></td>
                                            <td>
                                                <div class="fw-bold"><?= e($mant['activo_nombre']) ?></div>
                                                <small class="text-muted"><?= e($mant['codigo_inventario']) ?></small>
                                            </td>
                                            <td>
                                                <?php if($mant['rol_firma'] === 'custodio'): ?>
                                                    <span class="badge bg-success-light text-success">Firma Custodio</span>
                                                <?php else: ?>
                                                    <span class="badge bg-primary-light text-primary">Firma Técnico</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-info-light text-info mb-1"><?= e($mant['tipo']) ?></span>
                                                <div class="small text-truncate" style="max-width: 250px;"><?= e($mant['descripcion']) ?></div>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="<?= url("mantenimientos/firmar/{$mant['id']}") ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    <i class="fas fa-check me-1"></i> Firmar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Tab Hojas de Vida -->
                <?php if (!$funcionario): ?>
                <div class="tab-pane fade" id="pills-hv" role="tabpanel">
                    <?php if (empty($hojas_vida)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-check fa-4x text-success opacity-25 mb-3"></i>
                            <h5 class="text-muted">Todos los activos tienen su Hoja de Vida firmada.</h5>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Activo / Equipo</th>
                                        <th>Marca / Modelo</th>
                                        <th>Serial</th>
                                        <th class="text-end pe-4">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($hojas_vida as $hv): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold"><?= e($hv['nombre']) ?></div>
                                                <span class="badge bg-light text-dark border"><?= e($hv['codigo_inventario']) ?></span>
                                            </td>
                                            <td>
                                                <div class="small fw-bold"><?= e($hv['marca']) ?></div>
                                                <div class="small text-muted"><?= e($hv['modelo']) ?></div>
                                            </td>
                                            <td><code class="small"><?= e($hv['serial']) ?></code></td>
                                            <td class="text-end pe-4">
                                                <a href="<?= url("activos/firmar/{$hv['id']}") ?>" class="btn btn-sm btn-success rounded-pill px-3">
                                                    <i class="fas fa-signature me-1"></i> Validar HV
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

<style>
    .bg-info-light { background-color: rgba(13, 202, 240, 0.1); }
    .bg-primary-light { background-color: rgba(99, 102, 241, 0.1); }
    .bg-warning-light { background-color: rgba(255, 193, 7, 0.1); }
    .bg-success-light { background-color: rgba(25, 135, 84, 0.1); }
    .bg-danger-light { background-color: rgba(220, 38, 38, 0.1); }
    .bg-dark-light { background-color: rgba(30, 41, 59, 0.1); }
    .nav-pills .nav-link.active {
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        transition: transform 0.2s ease;
    }
</style>



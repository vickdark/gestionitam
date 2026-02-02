<?php
$pageTitle = "Dashboard Administrativo";
$pageSubtitle = "Vista global del rendimiento del sistema.";
?>

<div class="row">
    <?php if(!empty($pendingDocs) && $pendingDocs > 0): ?>
    <div class="col-12 mb-4">
        <div class="card border-0 bg-danger text-white shadow-lg p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="fw-bold mb-1"><i class="fas fa-file-signature me-2"></i> Mis Documentos Pendientes</h5>
                    <p class="mb-0 small opacity-75">Tienes <strong><?= $pendingDocs ?></strong> documentos que requieren tu firma personal.</p>
                </div>
                <a href="<?= url('mis-documentos') ?>" class="btn btn-light text-danger fw-bold rounded-pill px-4 shadow-sm">Ver mi Bandeja</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="col-sm-6 col-md-3 mb-4">
        <div class="card card-app border-0 p-4 bg-primary text-white h-100 shadow-lg hover-translate">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2 hide-mobile" style="font-size: 0.7rem; letter-spacing: 0.05em; opacity: 0.8;">Total Activos</h6>
                    <h2 class="mb-0 fw-800"><?= number_format($stats['total_activos'] ?? 0) ?></h2>
                </div>
                <div class="rounded-4 p-3 hide-mobile d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(255,255,255,0.2);">
                    <i class="fas fa-laptop fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-md-3 mb-4">
        <div class="card card-app border-0 p-4 bg-success text-white h-100 shadow-lg hover-translate">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2 hide-mobile" style="font-size: 0.7rem; letter-spacing: 0.05em; opacity: 0.8;">Asignados</h6>
                    <h2 class="mb-0 fw-800"><?= number_format($stats['activos_asignados'] ?? 0) ?></h2>
                </div>
                <div class="rounded-4 p-3 hide-mobile d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(255,255,255,0.2);">
                    <i class="fas fa-user-check fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
        <div class="card card-app border-0 p-4 bg-warning text-dark h-100 shadow-lg hover-translate">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2 hide-mobile" style="font-size: 0.7rem; letter-spacing: 0.05em; opacity: 0.8;">Pendientes Firma</h6>
                    <h2 class="mb-0 fw-800"><?= number_format($stats['mantenimientos_pendientes'] ?? 0) ?></h2>
                </div>
                <div class="rounded-4 p-3 hide-mobile d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(0,0,0,0.1);">
                    <i class="fas fa-file-contract fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
        <div class="card card-app border-0 p-4 bg-dark text-white h-100 shadow-lg hover-translate pointer" onclick="sendDocumentReminders()">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2 hide-mobile" style="font-size: 0.7rem; letter-spacing: 0.05em; opacity: 0.8;">Acción Masiva</h6>
                    <h6 class="text-uppercase mb-0 fw-bold" style="font-size: 0.8rem;">Recordar Pendientes</h6>
                </div>
                <div class="rounded-4 p-3 hide-mobile d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(255,255,255,0.1);">
                    <i class="fas fa-paper-plane fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card card-app border-0 p-4 bg-white h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0">Rendimiento Mesa de Ayuda</h5>
                <div class="small text-muted"><i class="fas fa-history me-1"></i> Últimos 6 meses</div>
            </div>
            <div style="position: relative; height: 320px; width: 100%;">
                <canvas id="mainChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card card-app border-0 p-4 bg-white h-100">
            <h5 class="fw-bold mb-4">Actividad Reciente</h5>
            <div class="timeline">
                <?php if(empty($recentActivity)): ?>
                    <p class="text-muted small">No hay actividad reciente registrada.</p>
                <?php else: ?>
                    <?php foreach($recentActivity as $activity): ?>
                    <div class="d-flex gap-3 mb-4">
                        <div class="text-<?= $activity['color'] ?> mt-1"><i class="fas fa-circle" style="font-size: 0.7rem;"></i></div>
                        <div>
                            <div class="fw-bold small"><?= $activity['tipo'] ?>: <?= $activity['detalle'] ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                <?= \App\Core\ViewHelper::timeElapsed($activity['fecha']) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    $(document).ready(function() {
        if(typeof Chart !== 'undefined' && document.getElementById('mainChart')) {
            const ctx = document.getElementById('mainChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($chartData['labels'] ?? []) ?>,
                    datasets: [
                        {
                            label: 'Tickets Recibidos',
                            data: <?= json_encode($chartData['received'] ?? []) ?>,
                            backgroundColor: '#4f46e5',
                            borderRadius: 8,
                            borderSkipped: false,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7,
                        },
                        {
                            label: 'Tickets Resueltos',
                            data: <?= json_encode($chartData['resolved'] ?? []) ?>,
                            backgroundColor: '#10b981',
                            borderRadius: 8,
                            borderSkipped: false,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: { 
                                usePointStyle: true, 
                                pointStyle: 'circle',
                                padding: 20,
                                font: { size: 12, weight: '600' } 
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            cornerRadius: 8,
                            displayColors: true
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            border: { display: false },
                            grid: { 
                                color: 'rgba(0,0,0,0.05)',
                                drawTicks: false
                            },
                            ticks: {
                                stepSize: 1,
                                font: { size: 11 }
                            }
                        },
                        x: { 
                            border: { display: false },
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });

    function sendDocumentReminders() {
        Swal.fire({
            title: '¿Enviar recordatorios?',
            text: "Se enviará un correo electrónico a todos los funcionarios con documentos pendientes por firmar.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, enviar ahora',
            cancelButtonText: 'Cancelar',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return axios.post("<?= url('api/notificaciones/recordar') ?>")
                    .then(res => res.data)
                    .catch(err => Swal.showValidationMessage(err.response?.data?.message || 'Error al enviar'));
            }
        }).then(result => {
            if (result.isConfirmed) {
                Swal.fire('¡Proceso Iniciado!', result.value.message, 'success');
            }
        });
    }
</script>
<?php $scripts = ob_get_clean(); ?>

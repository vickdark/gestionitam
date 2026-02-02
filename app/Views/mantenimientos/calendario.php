<div class="row">
    <div class="col-12 mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <a href="<?= url('mantenimientos') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Volver a Lista
                </a>
            </div>
            <div>
                <button class="btn btn-primary" id="btnProgramarMasivo">
                    <i class="fas fa-calendar-plus me-2"></i>Programación Masiva
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card card-app border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="d-flex gap-3 align-items-center flex-wrap">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 20px; height: 20px; background: #10b981; border-radius: 4px;"></div>
                        <span class="small fw-bold">Realizados</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 20px; height: 20px; background: #3b82f6; border-radius: 4px;"></div>
                        <span class="small fw-bold">Pendientes</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 20px; height: 20px; background: #94a3b8; border-radius: 4px;"></div>
                        <span class="small fw-bold">Cancelados</span>
                    </div>
                </div>
            </div>
        </div>
        <div id="calendar"></div>
    </div>
</div>

<?php ob_start(); ?>
<style>
    /* FullCalendar Custom Styles */
    .fc {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }
    .fc-button {
        background-color: #4f46e5 !important;
        border-color: #4f46e5 !important;
        text-transform: capitalize;
        font-weight: 600;
    }
    .fc-button:hover {
        background-color: #4338ca !important;
        border-color: #4338ca !important;
    }
    .fc-button-active {
        background-color: #3730a3 !important;
        border-color: #3730a3 !important;
    }
    .fc-event {
        border-radius: 4px;
        padding: 2px 4px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .fc-daygrid-day-number {
        font-weight: 600;
        color: #1e293b;
    }
    .fc-col-header-cell-cushion {
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
    }
    .fc-toolbar-title {
        font-size: 1.5rem !important;
        font-weight: 800 !important;
        color: #0f172a;
    }
</style>
<link rel="stylesheet" href="<?= asset('dist/main.css') ?>">
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        
        // Usar FullCalendar desde el bundle local
        const calendar = new FullCalendar.Calendar(calendarEl, {
            plugins: [
                FullCalendar.dayGridPlugin,
                FullCalendar.timeGridPlugin,
                FullCalendar.listPlugin,
                FullCalendar.interactionPlugin
            ],
            initialView: 'dayGridMonth',
            locale: FullCalendar.esLocale,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listMonth'
            },
            buttonText: {
                today: 'Hoy',
                month: 'Mes',
                week: 'Semana',
                list: 'Lista'
            },
            events: {
                url: '<?= url('api/mantenimientos/eventos') ?>',
                method: 'GET',
                failure: function() {
                    Swal.fire('Error', 'No se pudieron cargar los eventos del calendario', 'error');
                }
            },
            eventClick: function(info) {
                const props = info.event.extendedProps;
                Swal.fire({
                    title: `<i class="fas fa-info-circle me-2 text-primary"></i>${info.event.title}`,
                    html: `
                        <div class="text-start p-3">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="alert alert-${props.estado === 'Realizado' ? 'success' : (props.estado === 'Pendiente' ? 'info' : 'secondary')} mb-0">
                                        <strong>Estado:</strong> ${props.estado}
                                    </div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Activo:</small>
                                    <span class="fw-bold">${props.activo}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Tipo:</small>
                                    <span class="fw-bold">${props.tipo}</span>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted d-block">Fecha:</small>
                                    <span class="fw-bold">${info.event.startStr}</span>
                                </div>
                                <div class="col-12 border-top pt-3">
                                    <small class="text-muted d-block mb-2">Descripción:</small>
                                    <p class="mb-0">${props.descripcion || 'Sin descripción'}</p>
                                </div>
                            </div>
                        </div>
                    `,
                    width: '600px',
                    confirmButtonText: 'Cerrar',
                    confirmButtonColor: '#4f46e5'
                });
            },
            height: 'auto',
            contentHeight: 650
        });
        
        calendar.render();

        // Programación Masiva
        $("#btnProgramarMasivo").click(function() {
            Swal.fire({
                title: '<i class="fas fa-calendar-plus me-2"></i>Programación Masiva de Mantenimientos',
                html: `
                    <div class="text-start p-2">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label small fw-bold mb-0">Seleccionar Activos</label>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="btnSelectAll">
                                    <i class="fas fa-check-double me-1"></i>Seleccionar Todos
                                </button>
                            </div>
                            <select id="pm_activos" class="form-select select2-swal" multiple style="width: 100%">
                                <?php 
                                $activoModel = new \App\Models\Activo();
                                $activos = $activoModel->all();
                                foreach($activos as $a): 
                                ?>
                                    <option value="<?= $a['id'] ?>"><?= $a['codigo_inventario'] ?> - <?= $a['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Puedes seleccionar múltiples activos o usar el botón "Seleccionar Todos"</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Tipo de Mantenimiento</label>
                                <select id="pm_tipo" class="form-select">
                                    <option value="Preventivo">Preventivo</option>
                                    <option value="Correctivo">Correctivo</option>
                                    <option value="Auditoría">Auditoría</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Fecha Programada</label>
                                <input type="date" id="pm_fecha" class="form-control" min="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Descripción / Motivo</label>
                            <textarea id="pm_desc" class="form-control" rows="3" placeholder="Ej: Mantenimiento preventivo trimestral Q1 2026"></textarea>
                        </div>
                    </div>
                `,
                width: '700px',
                showCancelButton: true,
                confirmButtonText: 'Programar Todos',
                confirmButtonColor: '#4f46e5',
                didOpen: () => {
                    const select2Instance = $('.select2-swal').select2({ 
                        dropdownParent: Swal.getHtmlContainer(),
                        placeholder: 'Selecciona uno o más activos'
                    });
                    
                    // Botón Seleccionar Todos
                    $('#btnSelectAll').click(function() {
                        const allValues = [];
                        $('#pm_activos option').each(function() {
                            allValues.push($(this).val());
                        });
                        $('#pm_activos').val(allValues).trigger('change');
                        $(this).html('<i class="fas fa-times me-1"></i>Deseleccionar Todos');
                        $(this).removeClass('btn-outline-primary').addClass('btn-outline-danger');
                        $(this).off('click').click(function() {
                            $('#pm_activos').val([]).trigger('change');
                            $(this).html('<i class="fas fa-check-double me-1"></i>Seleccionar Todos');
                            $(this).removeClass('btn-outline-danger').addClass('btn-outline-primary');
                        });
                    });
                },
                preConfirm: () => {
                    const activos_ids = $('#pm_activos').val();
                    const tipo = $('#pm_tipo').val();
                    const fecha = $('#pm_fecha').val();
                    const descripcion = $('#pm_desc').val();

                    if (!activos_ids || activos_ids.length === 0) {
                        Swal.showValidationMessage('Debes seleccionar al menos un activo');
                        return false;
                    }
                    if (!fecha) {
                        Swal.showValidationMessage('La fecha es obligatoria');
                        return false;
                    }
                    if (!descripcion) {
                        Swal.showValidationMessage('La descripción es obligatoria');
                        return false;
                    }

                    return { activos_ids, tipo, fecha, descripcion };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.post('<?= url('api/mantenimientos/programar-masivo') ?>', result.value)
                        .then(res => {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Programación Exitosa!',
                                text: res.data.message,
                                timer: 3000
                            });
                            calendar.refetchEvents();
                        })
                        .catch(err => {
                            Swal.fire('Error', err.response?.data?.message || 'No se pudo completar la programación', 'error');
                        });
                }
            });
        });
    });
</script>
<?php $scripts = ob_get_clean(); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistema' ?> - <?= \App\Config\Config::getAppName() ?></title>
    <link rel="shortcut icon" href="<?= url('favicon.ico') ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= asset('main.css') ?>">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        :root {
            --sidebar-width: 280px;
            --navbar-height: 70px;
            --primary-color: #6366f1;
            --primary-light: #818cf8;
            --primary-dark: #4f46e5;
            --sidebar-bg: #0f172a;
            --sidebar-hover: rgba(255, 255, 255, 0.05);
            --sidebar-active: rgba(99, 102, 241, 0.15);
            --text-sidebar: #94a3b8;
            --glass-bg: rgba(255, 255, 255, 0.85);
            --border-color: #e2e8f0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        /* Navbar */
        .navbar-custom {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--navbar-height);
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1001;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .sidebar-header i {
            font-size: 1.75rem;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 8px rgba(99, 102, 241, 0.3));
        }

        .sidebar-header .brand-name {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: white;
        }

        .sidebar-header .brand-name b {
            color: var(--primary-light);
            font-weight: 800;
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 0 1rem;
        }

        .menu-section {
            margin-bottom: 2rem;
        }

        .menu-section-title {
            padding: 0 1rem 0.75rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255, 255, 255, 0.3);
            font-weight: 700;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.85rem 1rem;
            color: var(--text-sidebar);
            text-decoration: none;
            transition: all 0.25s ease;
            border-radius: 0.75rem;
            margin-bottom: 0.25rem;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .menu-item:hover {
            background: var(--sidebar-hover);
            color: white;
            transform: translateX(4px);
        }

        .menu-item.active {
            background: var(--sidebar-active);
            color: white;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.05);
        }

        .menu-item.active i {
            color: var(--primary-light);
        }

        .menu-item i {
            width: 24px;
            margin-right: 1rem;
            font-size: 1.1rem;
            transition: all 0.25s;
            opacity: 0.7;
        }

        .menu-item:hover i {
            opacity: 1;
            color: var(--primary-light);
        }

        .menu-item .badge {
            margin-left: auto;
            background: var(--primary-color);
            box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
            font-size: 0.65rem;
            padding: 0.35em 0.6em;
        }

        /* Sidebar Profile */
        .sidebar-profile {
            padding: 1.5rem;
            margin: 1rem;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .profile-card {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 0.75rem;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .profile-info {
            flex: 1;
            min-width: 0;
        }

        .profile-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: white;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .profile-role {
            font-size: 0.7rem;
            color: var(--text-sidebar);
            opacity: 0.7;
        }

        .logout-btn-premium {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.85rem;
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            text-decoration: none;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.25s ease;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .logout-btn-premium:hover {
            background: #ef4444;
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--navbar-height);
            padding: 2.5rem;
            min-height: calc(100vh - var(--navbar-height));
            transition: all 0.3s ease;
        }

        /* Footer */
        .footer {
            margin-left: var(--sidebar-width);
            background: transparent;
            padding: 1.5rem 2rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        /* User Dropdown Premium */
        .user-menu {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            cursor: pointer;
            padding: 0.5rem 0.75rem;
            border-radius: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid transparent;
        }

        .user-menu:hover {
            background: #f8fafc;
            border-color: #e2e8f0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 0.85rem;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(99, 102, 241, 0.2);
        }

        /* Breadcrumb */
        .breadcrumb-custom {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
            font-size: 0.875rem;
        }

        .breadcrumb-custom i {
            font-size: 0.75rem;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 0.5rem 0;
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 0.95rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .navbar-custom,
            .main-content,
            .footer {
                margin-left: 0;
                left: 0;
            }

            .navbar-custom {
                padding: 0 1rem;
            }
        }

        /* Scrollbar personalizado para sidebar */
        /* Scrollbar Premium */
        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <style>
        /* Sidebar Responsive Fixes */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: none;
            }
            .sidebar.show {
                transform: translateX(0);
                box-shadow: 10px 0 30px rgba(0,0,0,0.25);
            }
            .navbar-custom, .main-content, .footer {
                margin-left: 0 !important;
                left: 0 !important;
            }
            .sidebar-overlay {
                display: block;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(15, 23, 42, 0.4);
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
                z-index: 1000;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s ease;
            }
            .sidebar-overlay.show {
                opacity: 1;
                pointer-events: auto;
            }
        }

        /* Micro-interacciones */
        .hover-lift {
            transition: transform 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-2px);
        }
        .outline-none { outline: none !important; }

        /* Fix Select2 inside SweetAlert2 Premium */
        .swal2-container { z-index: 10000 !important; }
        .swal2-popup { overflow: visible !important; }
        .swal2-html-container { 
            overflow: visible !important; 
            z-index: 20 !important; 
            position: relative !important; 
            padding-top: 0.5rem !important;
        }
        .swal2-actions { z-index: 10 !important; position: relative !important; }

        .select2-container--open { z-index: 10001 !important; }
        .select2-container--bootstrap-5 .select2-dropdown {
            z-index: 10001 !important;
            border: 1px solid var(--primary-color) !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
            border-radius: 0.5rem !important;
        }
        .select2-container--bootstrap-5 .select2-selection {
            border-color: var(--border-color) !important;
            border-radius: 0.5rem !important;
            min-height: 40px !important;
            display: flex !important;
            align-items: center !important;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: normal !important;
            padding-left: 1rem !important;
        }
        .select2-search--dropdown .select2-search__field {
            border-radius: 0.4rem !important;
            padding: 0.5rem 0.75rem !important;
            border-color: var(--border-color) !important;
        }
        .select2-results__option {
            padding: 8px 12px !important;
            font-size: 0.9rem !important;
        }
    </style>
    <script>
        window.BASE_URL = "<?= url('') ?>";
        window.SESSION_LAST_ACTIVITY = <?= $_SESSION['last_activity'] ?? time() ?>;
        window.SESSION_LIFETIME = 5 * 60 * 60; // 5 horas en segundos
    </script>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    
    <main class="main-content">
        <?php if (isset($pageTitle)): ?>
        <div class="page-header">
            <h1 class="page-title"><?= $pageTitle ?></h1>
            <?php if (isset($pageSubtitle)): ?>
            <p class="page-subtitle"><?= $pageSubtitle ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <div class="container-fluid p-0">
            <?= $content ?? '' ?>
        </div>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>

    <script src="<?= asset('main.js') ?>"></script>
    <script>
        // Configuración Global de Axios para CSRF
        if (typeof axios !== 'undefined') {
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = meta.getAttribute('content');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            function toggleSidebar() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                document.body.classList.toggle('overflow-hidden');
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', toggleSidebar);
            }

            if (overlay) {
                overlay.addEventListener('click', toggleSidebar);
            }

            // Cerrar sidebar al hacer click en un item en móviles
            if (window.innerWidth <= 991) {
                document.querySelectorAll('.menu-item').forEach(item => {
                    item.addEventListener('click', () => {
                        if (sidebar.classList.contains('show')) toggleSidebar();
                    });
                });
            }
        });

        function confirmLogout() {
            Swal.fire({
                title: '¿Cerrar Sesión?',
                text: "Estás a punto de salir del sistema.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, salir ahora',
                cancelButtonText: 'Cancelar',
                allowOutsideClick: false,
                backdrop: `rgba(15, 23, 42, 0.8)`
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "<?= url('logout') ?>";
                }
            });
        }

        /**
         * Perfil de Usuario y Cambio de Contraseña
         */
        function showProfile() {
            Swal.fire({
                title: 'Cargando perfil...',
                didOpen: () => { Swal.showLoading(); }
            });

            axios.get('<?= url('api/profile') ?>')
                .then(response => {
                    const user = response.data.data;
                    Swal.fire({
                        title: `<span class="fw-bold">Perfil de Usuario</span>`,
                        html: `
                            <div class="text-start p-2">
                                <div class="card card-app border-0 shadow-none bg-light p-3 mb-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="profile-img" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                            ${user.nombre.charAt(0).toUpperCase()}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold">${user.nombre}</h6>
                                            <p class="mb-0 text-muted small">${user.rol_nombre}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="text-xs text-uppercase opacity-50 fw-bold">Nickname</label>
                                        <p class="mb-0 fw-600">${user.nickname}</p>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-xs text-uppercase opacity-50 fw-bold">Teléfono</label>
                                        <p class="mb-0 fw-600">${user.telefono || 'N/A'}</p>
                                    </div>
                                    <div class="col-12">
                                        <label class="text-xs text-uppercase opacity-50 fw-bold">Email</label>
                                        <p class="mb-0 fw-600">${user.email}</p>
                                    </div>
                                </div>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: '<i class="fas fa-key me-2"></i> Cambiar Contraseña',
                        cancelButtonText: 'Cerrar',
                        confirmButtonColor: '#4f46e5',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            changeProfilePassword();
                        }
                    });
                })
                .catch(error => {
                    Swal.fire('Error', 'No se pudo cargar la información del perfil', 'error');
                });
        }

        function changeProfilePassword() {
            Swal.fire({
                title: 'Cambiar Contraseña',
                html: `
                    <div class="text-start p-2">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Contraseña Actual</label>
                            <input type="password" id="current_password" class="form-control" placeholder="********">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nueva Contraseña</label>
                            <input type="password" id="new_password" class="form-control" placeholder="********">
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-bold">Confirmar Nueva Contraseña</label>
                            <input type="password" id="confirm_password" class="form-control" placeholder="********">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Actualizar Contraseña',
                confirmButtonColor: '#4f46e5',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    const current_password = document.getElementById('current_password').value;
                    const new_password = document.getElementById('new_password').value;
                    const confirm_password = document.getElementById('confirm_password').value;

                    if (!current_password || !new_password || !confirm_password) {
                        Swal.showValidationMessage('Todos los campos son obligatorios');
                        return false;
                    }

                    if (new_password !== confirm_password) {
                        Swal.showValidationMessage('Las nuevas contraseñas no coinciden');
                        return false;
                    }

                    return axios.post('<?= url('api/profile/password') ?>', { current_password, new_password })
                        .then(response => response.data)
                        .catch(error => {
                            Swal.showValidationMessage(error.response.data.message || 'Error al actualizar');
                        });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Contraseña Actualizada!',
                        text: result.value.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
        /**
         * Monitor de Sesión Segura
         */
        (function() {
            let lastActivity = window.SESSION_LAST_ACTIVITY;
            const lifetime = window.SESSION_LIFETIME;
            let notified30 = false;
            let notified5 = false;
            let notified1 = false;
            let sessionInterval;

            function checkSession() {
                const now = Math.floor(Date.now() / 1000);
                const elapsed = now - lastActivity;
                const remaining = lifetime - elapsed;

                // 1 Minuto antes (Alerta Crítica)
                if (remaining <= 60 && !notified1) {
                    notified1 = true;
                    showRenewalAlert('¡CRÍTICO!', 'Tu sesión expirará en menos de 1 minuto. ¿Deseas renovarla?', 'error');
                }
                // 5 Minutos antes (Advertencia)
                else if (remaining <= 300 && remaining > 60 && !notified5) {
                    notified5 = true;
                    showRenewalAlert('Atención', 'Tu sesión expirará en 5 minutos.', 'warning');
                }
                // 30 Minutos antes (Recordatorio)
                else if (remaining <= 1800 && remaining > 300 && !notified30) {
                    notified30 = true;
                    showRenewalAlert('Recordatorio de Sesión', 'Tu sesión expirará en 30 minutos.', 'info');
                }

                if (remaining <= 0) {
                    clearInterval(sessionInterval);
                    window.location.href = "<?= url('login') ?>?expired=1";
                }
            }

            function showRenewalAlert(title, text, icon) {
                Swal.fire({
                    title: title,
                    text: text,
                    icon: icon,
                    showCancelButton: true,
                    confirmButtonText: 'Renovar Sesión',
                    cancelButtonText: 'Ignorar',
                    allowOutsideClick: false,
                    confirmButtonColor: '#4f46e5',
                }).then((result) => {
                    if (result.isConfirmed) {
                        renewSession();
                    }
                });
            }

            function renewSession() {
                axios.post(window.BASE_URL + '/api/auth/renew')
                    .then(response => {
                        if (response.data.success) {
                            lastActivity = Math.floor(Date.now() / 1000);
                            notified30 = notified5 = notified1 = false;
                            Swal.fire({
                                icon: 'success',
                                title: 'Sesión Renovada',
                                text: 'Tu tiempo de sesión ha sido reiniciado a 5 horas.',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error al renovar sesión:', error);
                        window.location.href = "<?= url('login') ?>";
                    });
            }

            // Iniciar monitor cada 10 segundos
            sessionInterval = setInterval(checkSession, 10000);
        })();
    </script>
    
    <?= $scripts ?? '' ?>
</body>
</html>

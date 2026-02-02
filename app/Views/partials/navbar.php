<nav class="navbar-custom">
    <div class="d-flex align-items-center gap-3">
        <button id="sidebarToggle" class="btn btn-icon d-lg-none">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="breadcrumb-custom d-none d-md-flex">
            <a href="<?= url('') ?>" class="breadcrumb-icon"><i class="fas fa-home"></i></a>
            <i class="fas fa-chevron-right separator"></i>
            <span class="breadcrumb-item-active"><?= e($title ?? 'Inicio') ?></span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 mt-1">
        <!-- Notificaciones Premium -->
        <div class="dropdown">
            <button class="nav-icon-btn position-relative" data-bs-toggle="dropdown">
                <i class="far fa-bell"></i>
                <span class="notification-dot"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-xl border-0 mt-3 p-0 overflow-hidden" style="min-width: 320px; border-radius: 1.25rem;">
                <li class="bg-primary text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="m-0 fw-bold">Notificaciones</h6>
                        <span class="badge bg-white text-primary rounded-pill">3 Nuevas</span>
                    </div>
                </li>
                <div class="p-2">
                    <li>
                        <a class="dropdown-item p-3 border-radius-lg" href="#">
                            <div class="d-flex align-items-center">
                                <div class="avatar-icon bg-blue-light text-blue me-3">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 text-sm font-weight-bold">Nuevo usuario registrado</h6>
                                    <p class="mb-0 text-xs text-secondary">Hace 5 minutos</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item p-3 border-radius-lg" href="#">
                            <div class="d-flex align-items-center">
                                <div class="avatar-icon bg-green-light text-green me-3">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 text-sm font-weight-bold">Nueva orden recibida</h6>
                                    <p class="mb-0 text-xs text-secondary">Ayer a las 8:30 PM</p>
                                </div>
                            </div>
                        </a>
                    </li>
                </div>
                <li><a class="dropdown-item text-center py-3 border-top hover-bg-light small fw-bold text-primary" href="#">Ver todo el historial</a></li>
            </ul>
        </div>

        <!-- Menú de Usuario Premium -->
        <div class="dropdown">
            <div class="user-menu" data-bs-toggle="dropdown">
                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?>
                </div>
                <div class="d-none d-md-block ms-1">
                    <div class="user-name"><?= e($_SESSION['user_name'] ?? 'Invitado') ?></div>
                    <div class="user-role"><?= e($_SESSION['user_rol'] ?? 'Sin Rol') ?></div>
                </div>
                <i class="fas fa-chevron-down ms-1 op-40" style="font-size: 0.65rem;"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end shadow-xl border-0 mt-3 p-2" style="border-radius: 1.25rem; min-width: 220px;">
                <li>
                    <a class="dropdown-item p-3 border-radius-lg d-flex align-items-center" href="javascript:void(0)" onclick="showProfile()">
                        <i class="far fa-user-circle me-3 text-muted fs-5"></i>
                        <span>Mi Perfil</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item p-3 border-radius-lg d-flex align-items-center" href="#">
                        <i class="far fa-keyboard me-3 text-muted fs-5"></i>
                        <span>Atajos del Teclado</span>
                    </a>
                </li>
                <li><hr class="dropdown-divider mx-2 opacity-50"></li>
                <li>
                    <a class="dropdown-item p-3 border-radius-lg d-flex align-items-center text-danger fw-bold" href="javascript:void(0)" onclick="confirmLogout()">
                        <i class="fas fa-power-off me-3 fs-5"></i>
                        <span>Cerrar Sesión</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
/* Estilos Internos de Navbar Premium */
.btn-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.85rem;
    color: var(--bs-secondary-color);
}

.breadcrumb-icon {
    color: var(--bs-secondary-color);
    text-decoration: none;
    transition: color 0.2s;
}

.breadcrumb-icon:hover { color: var(--primary-color); }

.separator {
    font-size: 0.65rem;
    color: var(--bs-border-color);
    margin: 0 0.5rem;
}

.breadcrumb-item-active {
    font-weight: 600;
    color: var(--bs-body-color);
    font-size: 0.9rem;
}

.nav-icon-btn {
    background: transparent;
    border: none;
    width: 42px;
    height: 42px;
    border-radius: 0.85rem;
    color: var(--bs-secondary-color);
    font-size: 1.2rem;
    transition: all 0.2s;
}

.nav-icon-btn:hover {
    background: var(--bs-tertiary-bg);
    color: var(--primary-color);
}

.notification-dot {
    position: absolute;
    top: 10px;
    right: 12px;
    width: 8px;
    height: 8px;
    background: #ef4444;
    border-radius: 50%;
    border: 2px solid white;
}

.user-name {
    font-weight: 700;
    font-size: 0.875rem;
    color: var(--bs-body-color);
    line-height: 1.2;
}

.user-role {
    font-size: 0.725rem;
    color: var(--bs-secondary-color);
    font-weight: 500;
}

/* Helpers para Dropdowns */
.avatar-icon {
    width: 40px;
    height: 40px;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.bg-blue-light { background: rgba(59, 130, 246, 0.15); }
.text-blue { color: #3b82f6; }
.bg-green-light { background: rgba(34, 197, 94, 0.15); }
.text-green { color: #22c55e; }

.border-radius-lg { border-radius: 0.75rem; }
.shadow-xl { box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important; }
.op-40 { opacity: 0.4; }
.outline-none:focus { outline: none; }
</style>

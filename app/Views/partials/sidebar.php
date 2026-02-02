<?php
use App\Core\Menu;
$menu = Menu::getFiltered();
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-layer-group"></i>
        <div class="brand-name">Infraestructura<b>Tech</b></div>
    </div>

    <div class="sidebar-scroll">
        <nav class="sidebar-menu">
            <?php foreach ($menu as $groupName => $items): ?>
                <div class="menu-section">
                    <div class="menu-section-title"><?= e($groupName) ?></div>
                    <?php foreach ($items as $item): ?>
                        <a href="<?= $item['full_url'] ?>" class="menu-item <?= $item['active'] ? 'active' : '' ?>">
                            <i class="<?= $item['icon'] ?>"></i>
                            <span><?= e($item['label']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </nav>
    </div>

    <!-- Perfil en el Sidebar -->
    <div class="sidebar-footer">
        <div class="sidebar-profile mb-2">
            <div class="profile-card">
                <div class="profile-img">
                    <?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?>
                </div>
                <div class="profile-info">
                    <div class="profile-name"><?= e($_SESSION['user_name'] ?? 'Invitado') ?></div>
                    <div class="profile-role"><?= e($_SESSION['user_rol'] ?? 'Sin Rol') ?></div>
                </div>
            </div>
        </div>
        
        <div class="px-3 pb-3">
            <a href="javascript:void(0)" onclick="confirmLogout()" class="logout-btn-premium">
                <i class="fas fa-power-off me-2"></i>
                <span>Cerrar Sesión</span>
            </a>
        </div>
    </div>
</aside>

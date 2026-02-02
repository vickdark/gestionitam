<?php

namespace App\Core;

class Menu
{
    /**
     * Definición maestra del menú del sistema.
     * Separa la estructura de la lógica de permisos.
     */
    private static function getConfig(): array
    {
        return [
            'Principal' => [
                ['label' => 'Dashboard', 'icon' => 'fas fa-home',        'url' => 'dashboard',         'perm' => 'home.index'],
                ['label' => 'Mis Documentos', 'icon' => 'fas fa-file-signature', 'url' => 'mis-documentos', 'perm' => 'documento.bandeja'],
            ],
            'Gestión' => [
                ['label' => 'Usuarios',  'icon' => 'fas fa-users',       'url' => 'usuarios', 'perm' => 'usuario.index'],
                ['label' => 'Roles',     'icon' => 'fas fa-user-shield', 'url' => 'roles',    'perm' => 'role.index'],
                ['label' => 'Funcionarios', 'icon' => 'fas fa-user-tie',  'url' => 'funcionarios', 'perm' => 'funcionario.index'],
            ],
            'Infraestructura' => [
                ['label' => 'Inventario IT', 'icon' => 'fas fa-laptop', 'url' => 'activos',     'perm' => 'activo.index'],
                ['label' => 'Asignaciones',  'icon' => 'fas fa-hand-holding-heart', 'url' => 'asignaciones', 'perm' => 'asignacion.index'],
                ['label' => 'Mantenimientos', 'icon' => 'fas fa-tools',  'url' => 'mantenimientos', 'perm' => 'mantenimiento.index'],
                ['label' => 'Bajas de Activos', 'icon' => 'fas fa-minus-circle', 'url' => 'bajas', 'perm' => 'baja.index'],
                ['label' => 'Configuración Activos', 'icon' => 'fas fa-cogs', 'url' => 'activos/configuracion', 'perm' => 'categoria.index'],
            ],
            'Soporte' => [
                ['label' => 'Mesa de Ayuda', 'icon' => 'fas fa-headset', 'url' => 'tickets', 'perm' => 'ticket.index'],
                ['label' => 'Mis Solicitudes', 'icon' => 'fas fa-ticket-alt', 'url' => 'mis-tickets', 'perm' => 'ticket.misTickets'],
            ],
        ];
    }

    /**
     * Devuelve el menú filtrado según los permisos del usuario actual.
     */
    public static function getFiltered(): array
    {
        $config = self::getConfig();
        $filtered = [];

        foreach ($config as $group => $items) {
            foreach ($items as $item) {
                $pluralPerm = str_replace('.index', 's.index', $item['perm']);
                $hasPerm = hasPermission($item['perm']);
                $hasPlural = hasPermission($pluralPerm);
                
                // Debug
                if (strpos($item['perm'], 'ticket') !== false) {
                    error_log("Menu Debug: Item {$item['label']} | Perm: {$item['perm']} | Has: " . ($hasPerm ? 'YES' : 'NO'));
                }

                if ($hasPerm || $hasPlural) {
                    // Procesar URL
                    $item['full_url'] = url($item['url']);
                    
                    // Detectar si está activo
                    $currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
                    $itemUri = parse_url($item['full_url'], PHP_URL_PATH);
                    
                    $item['active'] = ($currentUri === $itemUri || ($item['url'] !== '' && strpos($currentUri, $itemUri) !== false));
                    
                    $filtered[$group][] = $item;
                }
            }
        }

        return $filtered;
    }
}

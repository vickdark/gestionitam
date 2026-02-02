<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public static $menu = [
        'label' => 'Dashboard',
        'icon'  => 'fas fa-home',
        'group' => 'Principal',
        'order' => 1
    ];
    public function index()
    {
        // Obtener el nombre del rol en minúsculas para buscar la vista
        $roleName = strtolower($_SESSION['user_rol'] ?? 'default');
        
        // Determinar qué vista cargar
        $viewPath = 'home/default';
        if (file_exists(__DIR__ . '/../../app/Views/home/' . $roleName . '.php')) {
            $viewPath = 'home/' . $roleName;
        }

        $userId = $_SESSION['user_id'];
        $pendingDocs = 0;
        
        // 1. Buscar si es funcionario
        $fModel = new \App\Models\Funcionario();
        $stmt = $fModel->query("SELECT id FROM funcionarios WHERE usuario_id = :uid", ['uid' => $userId]);
        $func = $stmt->fetch();
        
        if ($func) {
            // Contar asignaciones pendientes de firma (Entrega inicial)
            $aModel = new \App\Models\Asignacion();
            $stmt = $aModel->query("SELECT COUNT(*) FROM asignaciones WHERE funcionario_id = :fid AND estado = 'Vigente' AND firma_funcionario IS NULL", ['fid' => $func['id']]);
            $pendingDocs += $stmt->fetchColumn();

            // Devoluciones pendientes de firma del funcionario
            $stmt = $aModel->query("SELECT COUNT(*) FROM asignaciones WHERE funcionario_id = :fid AND estado = 'Vigente' AND firma_devolucion_funcionario IS NULL AND (firma_devolucion_entrega IS NOT NULL OR observaciones_devolucion IS NOT NULL)", ['fid' => $func['id']]);
            $pendingDocs += $stmt->fetchColumn();

            // Mantenimientos pendientes del funcionario
            $stmt = $fModel->query("SELECT COUNT(*) FROM mantenimientos m JOIN activos act ON m.activo_id = act.id WHERE m.firma_funcionario IS NULL AND act.id IN (SELECT activo_id FROM asignaciones WHERE funcionario_id = :fid AND estado = 'Vigente')", ['fid' => $func['id']]);
            $pendingDocs += $stmt->fetchColumn();
        }
        
        // Contar Mantenimientos (si es Técnico/Emisor)
        $mModel = new \App\Models\Mantenimiento();
        $stmt = $mModel->query("SELECT COUNT(*) FROM mantenimientos WHERE usuario_id = :uid AND firma_responsable IS NULL", ['uid' => $userId]);
        $pendingDocs += $stmt->fetchColumn();

        // Devoluciones pendientes de firma del responsable IT (Entrega/Recepción)
        $aModel = new \App\Models\Asignacion();
        $stmt = $aModel->query("SELECT COUNT(*) FROM asignaciones WHERE usuario_id = :uid AND estado = 'Vigente' AND firma_devolucion_entrega IS NULL AND (firma_devolucion_funcionario IS NOT NULL OR observaciones_devolucion IS NOT NULL)", ['uid' => $userId]);
        $pendingDocs += $stmt->fetchColumn();

        // Estadísticas para Admin
        $stats = [];
        $recentActivity = [];
        $chartData = [];

        if ($roleName === 'admin' || $roleName === 'administrador') {
            $stats['total_activos'] = $fModel->query("SELECT COUNT(*) FROM activos")->fetchColumn();
            $stats['activos_asignados'] = $fModel->query("SELECT COUNT(*) FROM activos WHERE id IN (SELECT activo_id FROM asignaciones WHERE estado = 'Vigente')")->fetchColumn();
            $stats['mantenimientos_pendientes'] = $fModel->query("SELECT COUNT(*) FROM mantenimientos WHERE firma_responsable IS NULL OR firma_funcionario IS NULL")->fetchColumn();
            $stats['total_funcionarios'] = $fModel->query("SELECT COUNT(*) FROM funcionarios")->fetchColumn();

            // 1. Actividad Reciente (Asignaciones, Mantenimientos y Tickets)
            $sqlActivity = "
                (SELECT 'Asignación' as tipo, a.fecha_asignacion as fecha, CAST(act.nombre AS CHAR) as detalle, 'primary' as color 
                 FROM asignaciones a JOIN activos act ON a.activo_id = act.id ORDER BY a.fecha_asignacion DESC LIMIT 2)
                UNION ALL
                (SELECT 'Solicitud Soporte' as tipo, t.created_at as fecha, CAST(t.asunto AS CHAR) as detalle, 'info' as color 
                 FROM tickets t ORDER BY t.created_at DESC LIMIT 2)
                UNION ALL
                (SELECT 'Ticket Resuelto' as tipo, t.updated_at as fecha, CAST(t.asunto AS CHAR) as detalle, 'success' as color 
                 FROM tickets t WHERE t.estado IN ('Resuelto', 'Cerrado') ORDER BY t.updated_at DESC LIMIT 2)
                ORDER BY fecha DESC LIMIT 7
            ";
            $recentActivity = $fModel->query($sqlActivity)->fetchAll();

            // 2. Datos para el Gráfico (Tickets Recibidos vs Resueltos - Últimos 6 meses)
            $chartLabels = [];
            $receivedValues = [];
            $resolvedValues = [];
            
            for ($i = 5; $i >= 0; $i--) {
                $month = date('Y-m', strtotime("-$i months"));
                $label = date('M', strtotime("-$i months"));
                
                $received = $fModel->query("SELECT COUNT(*) FROM tickets WHERE created_at LIKE '$month%'")->fetchColumn();
                $resolved = $fModel->query("SELECT COUNT(*) FROM tickets WHERE (estado = 'Resuelto' OR estado = 'Cerrado') AND (fecha_cierre LIKE '$month%' OR updated_at LIKE '$month%')")->fetchColumn();
                
                $chartLabels[] = $label;
                $receivedValues[] = (int)$received;
                $resolvedValues[] = (int)$resolved;
            }
            $chartData = [
                'labels' => $chartLabels, 
                'received' => $receivedValues,
                'resolved' => $resolvedValues
            ];
        }

        $this->view($viewPath, [
            'title' => 'Inicio',
            'pendingDocs' => $pendingDocs,
            'stats' => $stats,
            'recentActivity' => $recentActivity,
            'chartData' => $chartData
        ]);
    }

    public function about()
    {
        $this->json([
            'app' => 'InfraestructuraTech',
            'version' => '1.0.0',
            'stack' => [
                'frontend' => 'Vite + Bootstrap + jQuery',
                'backend' => 'PHP 8 + MVC + Router + Middlewares'
            ]
        ]);
    }
}

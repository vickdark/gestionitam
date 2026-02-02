<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Ticket;
use App\Models\Funcionario;
use App\Models\Activo;

class TicketController extends Controller
{
    /**
     * Bandeja de entrada para Administradores/Técnicos
     */
    public function index()
    {
        $this->authorize('ticket.index');
        
        $db = \App\Core\Database::getInstance()->getConnection();
        $prioridades = $db->query("SELECT * FROM ticket_prioridades")->fetchAll();

        $this->view('tickets/index', [
            'title' => 'Mesa de Ayuda - Panel de Gestión',
            'prioridades' => $prioridades
        ]);
    }

    /**
     * API para obtener/actualizar SLAs
     */
    public function obtenerSlas()
    {
        $this->authorize('ticket.index');
        $db = \App\Core\Database::getInstance()->getConnection();
        $slas = $db->query("SELECT * FROM ticket_prioridades")->fetchAll();
        $this->json($slas);
    }

    public function actualizarSla()
    {
        $this->authorize('ticket.index'); // O un permiso más específico si existe
        $data = $this->getJsonBody();
        $db = \App\Core\Database::getInstance()->getConnection();
        
        try {
            $stmt = $db->prepare("UPDATE ticket_prioridades SET tiempo_respuesta_horas = :tr, tiempo_resolucion_horas = :tres WHERE prioridad = :p");
            $stmt->execute([
                'tr' => $data['tiempo_respuesta_horas'],
                'tres' => $data['tiempo_resolucion_horas'],
                'p' => $data['prioridad']
            ]);
            $this->json(['success' => true, 'message' => 'Configuración de SLA actualizada']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Vista para que el funcionario vea sus propias solicitudes
     */
    public function misTickets()
    {
        $this->authorize('ticket.misTickets');
        
        $userId = $_SESSION['user_id'];
        $db = \App\Core\Database::getInstance()->getConnection();
        
        // Obtener activos asignados actualmente al funcionario logueado
        $sql = "SELECT a.id, a.nombre, a.codigo_inventario 
                FROM activos a
                JOIN asignaciones asig ON a.id = asig.activo_id
                JOIN funcionarios f ON asig.funcionario_id = f.id
                WHERE f.usuario_id = :uid AND asig.estado = 'Vigente'";
                
        $stmt = $db->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        $activos = $stmt->fetchAll();

        $this->view('tickets/mis_tickets', [
            'title' => 'Mis Solicitudes de Soporte',
            'activosAsignados' => $activos
        ]);
    }

    /**
     * Lista los tickets para DataTables
     */
    public function listar()
    {
        $this->authorize('ticket.index');
        $model = new Ticket();

        $start = $this->get('start', 0);
        $length = $this->get('length', 10);
        $search = $_GET['search']['value'] ?? '';
        $estado = $this->get('estado', '');

        $filters = [];
        if (!empty($estado)) $filters['estado'] = $estado;

        $result = $model->getForDataTable($start, $length, $search, $filters);

        $this->json([
            'draw' => intval($this->get('draw', 1)),
            'recordsTotal' => intval($result['total']),
            'recordsFiltered' => intval($result['filtered']),
            'data' => $result['data']
        ]);
    }

    /**
     * Lista los tickets del funcionario actual
     */
    public function listarPropios()
    {
        $this->authorize('ticket.listarPropios');
        
        $userId = $_SESSION['user_id'];
        $fModel = new Funcionario();
        $funcionario = $fModel->where('usuario_id', $userId)[0] ?? null;

        if (!$funcionario) {
            $this->json(['draw' => 1, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => []]);
        }

        $model = new Ticket();
        $start = $this->get('start', 0);
        $length = $this->get('length', 10);
        $search = $_GET['search']['value'] ?? '';

        $result = $model->getForDataTable($start, $length, $search, ['funcionario_id' => $funcionario['id']]);

        $this->json([
            'draw' => intval($this->get('draw', 1)),
            'recordsTotal' => intval($result['total']),
            'recordsFiltered' => intval($result['filtered']),
            'data' => $result['data']
        ]);
    }

    /**
     * Crea un nuevo ticket
     */
    public function crear()
    {
        $this->authorize('ticket.crear');
        
        // Intentar obtener datos JSON, si falla usar POST (para FormData/Archivos)
        $data = $this->getJsonBody();
        if (empty($data)) {
            $data = $_POST;
        }

        if (empty($data['asunto']) || empty($data['descripcion'])) {
            $this->json(['success' => false, 'message' => 'El asunto y la descripción son obligatorios'], 400);
        }

        // Obtener el funcionario_id desde el usuario logueado
        $fModel = new Funcionario();
        $func = $fModel->where('usuario_id', $_SESSION['user_id'])[0] ?? null;
        
        if (!$func) {
            $this->json(['success' => false, 'message' => 'No tienes un perfil de funcionario vinculado'], 403);
        }

        // Procesar Evidencia si existe
        if (isset($_FILES['evidencia_funcionario']) && $_FILES['evidencia_funcionario']['error'] === UPLOAD_ERR_OK) {
            $ruta = $this->subirEvidencia($_FILES['evidencia_funcionario'], 'tickets/funcionarios');
            if ($ruta) {
                $data['evidencia_funcionario'] = $ruta;
            }
        }

        $ticketModel = new Ticket();
        $data['funcionario_id'] = $func['id'];
        $data['estado'] = 'Abierto';

        try {
            $id = $ticketModel->create($data);
            $this->json(['success' => true, 'message' => 'Solicitud enviada correctamente', 'id' => $id]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza el estado o respuesta de un ticket
     */
    public function actualizar($id)
    {
        $this->authorize('ticket.actualizar');
        $data = $this->getJsonBody();
        if (empty($data)) {
            $data = $_POST;
        }

        $ticketModel = new Ticket();
        
        if (isset($data['estado']) && $data['estado'] === 'Resuelto') {
            $data['fecha_cierre'] = date('Y-m-d H:i:s');
        }

        if (isset($data['responder'])) {
            $data['usuario_asignado_id'] = $_SESSION['user_id'];
        }

        // Procesar Evidencia Técnica si existe
        if (isset($_FILES['evidencia_tecnico']) && $_FILES['evidencia_tecnico']['error'] === UPLOAD_ERR_OK) {
            $ruta = $this->subirEvidencia($_FILES['evidencia_tecnico'], 'tickets/tecnicos');
            if ($ruta) {
                $data['evidencia_tecnico'] = $ruta;
            }
        }

        try {
            $ticketModel->update($id, $data);
            $this->json(['success' => true, 'message' => 'Ticket actualizado correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    private function subirEvidencia($archivo, $subcarpeta) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'zip', 'docx'];
        $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) return null;

        $uploadDir = 'uploads/' . $subcarpeta . '/' . date('Y/m/d') . '/';
        $targetDir = __DIR__ . '/../../public/' . $uploadDir;
        
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        
        $nombreArchivo = uniqid('evi_') . '.' . $ext;
        $targetFile = $targetDir . $nombreArchivo;
        
        if (move_uploaded_file($archivo['tmp_name'], $targetFile)) {
            return $uploadDir . $nombreArchivo;
        }
        return null;
    }
}

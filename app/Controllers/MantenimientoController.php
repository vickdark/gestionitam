<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Mantenimiento;
use App\Models\Activo;

class MantenimientoController extends Controller
{
    protected $db;
    protected $isPureUser = false;

    public function __construct()
    {
        $this->db = \App\Core\Database::getInstance()->getConnection();
        if (isset($_SESSION['user_id'])) {
            $stmt = $this->db->prepare("SELECT 1 FROM funcionarios WHERE usuario_id = :uid");
            $stmt->execute(['uid' => $_SESSION['user_id']]);
            $this->isPureUser = !$stmt->fetch();
        }
    }
    /**
     * Vista de Calendario de Mantenimientos
     */
    public function calendario()
    {
        $this->authorize('mantenimiento.index');
        $this->view('mantenimientos/calendario', [
            'title' => 'Calendario de Intervenciones IT',
            'pageTitle' => 'Calendario Maestro de Soporte',
            'pageSubtitle' => 'Visualización de mantenimientos programados y realizados.'
        ]);
    }

    /**
     * Lista todos los mantenimientos (Auditoría Global)
     */
    public function index()
    {
        $this->authorize('mantenimiento.index');
        
        $activoModel = new Activo();

        $this->view('mantenimientos/index', [
            'title' => 'Historial de Mantenimientos e ITAM',
            'activos' => $activoModel->all()
        ]);
    }

    /**
     * Lista para DataTables
     */
    public function listar()
    {
        $this->authorize('mantenimiento.index');
        $mantoModel = new Mantenimiento();
        
        $draw = $this->get('draw', 1);
        $start = $this->get('start', 0);
        $length = $this->get('length', 10);
        $search = $_GET['search']['value'] ?? '';
        
        $result = $mantoModel->getForDataTable($start, $length, $search);

        $this->json([
            'draw' => intval($draw),
            'recordsTotal' => intval($result['total']),
            'recordsFiltered' => intval($result['filtered']),
            'data' => $result['data']
        ]);
    }

    /**
     * Registra un nuevo mantenimiento / auditoría
     */
    public function crear()
    {
        $this->authorize('mantenimiento.crear');
        
        // Intentar obtener datos JSON, si falla usar POST (para FormData/Archivos)
        $data = $this->getJsonBody();
        if (empty($data)) {
            $data = $_POST;
        }

        if (empty($data['activo_id']) || empty($data['tipo']) || empty($data['descripcion'])) {
            $this->json(['success' => false, 'message' => 'Faltan campos obligatorios'], 400);
        }

        // Asignar el usuario actual como técnico
        $data['usuario_id'] = $_SESSION['user_id'];
        
        // Si no se especifica fecha, usar hoy
        if (empty($data['fecha_mantenimiento'])) {
            $data['fecha_mantenimiento'] = date('Y-m-d');
        }
        
        // Si no se especifica estado, asumir "Realizado"
        if (empty($data['estado'])) {
            $data['estado'] = 'Realizado';
        }
        
        // Convertir proximo_mantenimiento vacío a NULL
        if (isset($data['proximo_mantenimiento']) && empty($data['proximo_mantenimiento'])) {
            $data['proximo_mantenimiento'] = null;
        }

        // Procesar Evidencia si existe
        if (isset($_FILES['evidencia']) && $_FILES['evidencia']['error'] === UPLOAD_ERR_OK) {
            $rutaEvidencia = $this->subirEvidencia($_FILES['evidencia'], $data['activo_id'], $data['fecha_mantenimiento']);
            if ($rutaEvidencia) {
                $data['evidencia_url'] = $rutaEvidencia;
            }
        }

        $mantoModel = new Mantenimiento();
        try {
            $id = $mantoModel->create($data);
            
            // Si el mantenimiento implica un cambio de estado del activo
            if (!empty($data['nuevo_estado'])) {
                $activoModel = new Activo();
                $activoModel->update($data['activo_id'], ['estado' => $data['nuevo_estado']]);
            }

            $this->json(['success' => true, 'message' => 'Intervención registrada correctamente', 'id' => $id]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza una intervención registrada
     */
    public function actualizar($id)
    {
        $this->authorize('mantenimiento.actualizar');
        
        $data = $this->getJsonBody();
        if (empty($data)) {
            $data = $_POST;
            // Para PUT con archivos, PHP es complicado. 
            // Normalmente se usa POST con _method=PUT o simplemente POST a una ruta de actualización.
            // Asumiremos que el cliente envía POST a esta ruta si hay archivos.
        }

        if (empty($data['activo_id']) || empty($data['tipo']) || empty($data['descripcion'])) {
            $this->json(['success' => false, 'message' => 'Faltan campos obligatorios'], 400);
        }
        
        // Convertir proximo_mantenimiento vacío a NULL
        if (isset($data['proximo_mantenimiento']) && empty($data['proximo_mantenimiento'])) {
            $data['proximo_mantenimiento'] = null;
        }

        // Procesar Evidencia si existe
        if (isset($_FILES['evidencia']) && $_FILES['evidencia']['error'] === UPLOAD_ERR_OK) {
            $rutaEvidencia = $this->subirEvidencia($_FILES['evidencia'], $data['activo_id'], $data['fecha_mantenimiento'] ?? date('Y-m-d'));
            if ($rutaEvidencia) {
                $data['evidencia_url'] = $rutaEvidencia;
            }
        }

        $mantoModel = new Mantenimiento();
        try {
            $mantoModel->update($id, $data);
            
            if (!empty($data['nuevo_estado'])) {
                $activoModel = new Activo();
                $activoModel->update($data['activo_id'], ['estado' => $data['nuevo_estado']]);
            }

            $this->json(['success' => true, 'message' => 'Intervención actualizada correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Helper para subir evidencias
     */
    private function subirEvidencia($archivo, $activoId, $fecha) {
        // Validar extensión
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) return null;

        // Obtener código activo
        $activoModel = new Activo();
        $activo = $activoModel->find($activoId);
        $codigo = $activo['codigo_inventario'] ?? 'SIN_CODIGO';
        
        // Limpiar código para nombre de carpeta seguro
        $codigo = preg_replace('/[^A-Za-z0-9_\-]/', '', $codigo);
        
        // Crear ruta: public/uploads/mantenimientos/{codigo}/{fecha}/
        $uploadDir = 'uploads/mantenimientos/' . $codigo . '/' . $fecha . '/';
        $targetDir = __DIR__ . '/../../public/' . $uploadDir;
        
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        
        // Nombre único
        $nombreArchivo = uniqid('evidencia_') . '.' . $ext;
        $targetFile = $targetDir . $nombreArchivo;
        
        if (move_uploaded_file($archivo['tmp_name'], $targetFile)) {
            return $uploadDir . $nombreArchivo;
        }
        
        return null;
    }

    /**
     * Elimina un registro de mantenimiento
     */
    public function eliminar($id)
    {
        $this->authorize('mantenimiento.eliminar');
        $mantoModel = new Mantenimiento();
        
        try {
            if ($mantoModel->delete($id)) {
                $this->json(['success' => true, 'message' => 'Registro eliminado correctamente']);
            } else {
                $this->json(['success' => false, 'message' => 'No se pudo eliminar el registro']);
            }
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error al eliminar el registro'], 500);
        }
    }

    /**
     * Obtiene eventos para el calendario FullCalendar
     */
    public function getEventos()
    {
        $this->authorize('mantenimiento.index');
        $mantoModel = new Mantenimiento();
        
        $sql = "SELECT m.*, a.nombre as activo_nombre, a.codigo_inventario 
                FROM mantenimientos m 
                JOIN activos a ON m.activo_id = a.id";
        
        $stmt = $mantoModel->query($sql);
        $mantenimientos = $stmt->fetchAll();
        
        $eventos = array_map(function($m) {
            $esRealizado = $m['estado'] === 'Realizado';
            return [
                'id' => $m['id'],
                'title' => ($esRealizado ? '✓ ' : '⌚ ') . $m['codigo_inventario'],
                'start' => $m['fecha_mantenimiento'],
                'allDay' => true,
                'backgroundColor' => $esRealizado ? '#10b981' : ($m['estado'] === 'Pendiente' ? '#3b82f6' : '#94a3b8'),
                'borderColor' => $esRealizado ? '#059669' : ($m['estado'] === 'Pendiente' ? '#2563eb' : '#64748b'),
                'extendedProps' => [
                    'activo' => $m['activo_nombre'],
                    'tipo' => $m['tipo'],
                    'estado' => $m['estado'],
                    'descripcion' => $m['descripcion']
                ]
            ];
        }, $mantenimientos);
        
        $this->json($eventos);
    }

    /**
     * Programa mantenimientos masivos para múltiples activos
     */
    public function programarMasivo()
    {
        $this->authorize('mantenimiento.crear');
        $data = $this->getJsonBody();

        if (empty($data['activos_ids']) || empty($data['fecha']) || empty($data['descripcion'])) {
            $this->json(['success' => false, 'message' => 'Faltan datos para la programación masiva'], 400);
        }

        $mantoModel = new Mantenimiento();
        $count = 0;
        
        try {
            foreach ($data['activos_ids'] as $activo_id) {
                $mantoModel->create([
                    'activo_id' => $activo_id,
                    'usuario_id' => $_SESSION['user_id'],
                    'tipo' => $data['tipo'] ?? 'Preventivo',
                    'estado' => 'Pendiente',
                    'descripcion' => $data['descripcion'],
                    'fecha_mantenimiento' => $data['fecha']
                ]);
                $count++;
            }
            $this->json(['success' => true, 'message' => "Se han programado $count mantenimientos correctamente."]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error en programación masiva: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Muestra la vista de firma para Mantenimiento
     */
    public function firmar($id)
    {
        // Acceso público/tecnico para firmar
        $mantoModel = new Mantenimiento();
        // Usamos una consulta manual para obtener detalles y relaciones
        $sql = "SELECT m.*, a.nombre as activo_nombre, a.codigo_inventario, a.modelo, a.serial, 
                       u.nombre as tecnico_nombre
                FROM mantenimientos m 
                JOIN activos a ON m.activo_id = a.id 
                JOIN usuarios u ON m.usuario_id = u.id 
                WHERE m.id = :id";
        
        $stmt = $mantoModel->query($sql, ['id' => $id]);
        $mantenimiento = $stmt->fetch();

        if (!$mantenimiento) {
            die("Orden de mantenimiento no encontrada");
        }

        $this->view('mantenimientos/firmar', [
            'title' => 'Firmar Acta Mantenimiento - ' . $mantenimiento['codigo_inventario'],
            'mantenimiento' => $mantenimiento,
            'isPureUser' => $this->isPureUser
        ], 'guest');
    }

    /**
     * Guarda firmas y genera acta PDF
     */
    public function guardarFirma($id)
    {
        $data = $this->getJsonBody();
        
        $updateData = [];
        if (!empty($data['firma_funcionario'])) {
            if (!$this->isPureUser) {
                $this->json(['success' => false, 'message' => 'No autorizado: solo personal de TI puede firmar como técnico'], 403);
                return;
            }
            $updateData['firma_funcionario'] = $data['firma_funcionario'];
        }
        if (!empty($data['firma_responsable'])) {
            if ($this->isPureUser) {
                $this->json(['success' => false, 'message' => 'No autorizado: solo el usuario responsable puede firmar su campo'], 403);
                return;
            }
            $updateData['firma_responsable'] = $data['firma_responsable'];
        }

        // Si no hay nuevas firmas y no es regeneración, error
        if (empty($updateData) && empty($data['regenerar'])) {
             $this->json(['success' => false, 'message' => 'No se recibieron firmas'], 400);
             return;
        }

        // Restricción de regeneración manual
        if (empty($updateData) && !empty($data['regenerar']) && !$this->isPureUser) {
            $this->json(['success' => false, 'message' => 'Solo administradores o técnicos pueden generar el PDF manualmente.'], 403);
            return;
        }

        $mantoModel = new Mantenimiento();
        try {
            if (!empty($updateData)) {
                $mantoModel->update($id, $updateData);
            }
            
            // Verificar si tenemos ambas firmas (o si se fuerza regenerar)
            // Recargar datos para verificar
            $stmt = $mantoModel->query("SELECT * FROM mantenimientos WHERE id = :id", ['id' => $id]);
            $current = $stmt->fetch();

            if ((!empty($current['firma_funcionario']) && !empty($current['firma_responsable'])) || !empty($data['regenerar'])) {
                try {
                    $this->generarActaPDF($id);
                    $this->json(['success' => true, 'message' => 'Acta generada y firmas guardadas.']);
                } catch (\Exception $e) {
                    $this->json(['success' => true, 'message' => 'Firmas guardadas, error en PDF: ' . $e->getMessage()]);
                }
            } else {
                $this->json(['success' => true, 'message' => 'Firma registrada (Falta completar firmas para generar acta).']);
            }

        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    private function generarActaPDF($id)
    {
        $mantoModel = new Mantenimiento();
        $sql = "SELECT m.*, a.nombre as activo_nombre, a.codigo_inventario, a.modelo, a.serial, a.marca,
                       u.nombre as tecnico_nombre, u.email as tecnico_email
                FROM mantenimientos m 
                JOIN activos a ON m.activo_id = a.id 
                JOIN usuarios u ON m.usuario_id = u.id 
                WHERE m.id = :id";
        $stmt = $mantoModel->query($sql, ['id' => $id]);
        $data = $stmt->fetch();

        // Renderizar vista PDF
        $html = $this->render('mantenimientos/pdf_acta', ['m' => $data]);

        // Configurar Dompdf
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->set_option('isRemoteEnabled', true);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Guardar
        $uploadDir = __DIR__ . '/../../public/uploads/actas_mantenimiento/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = 'Acta_Mantenimiento_' . $data['id'] . '_' . time() . '.pdf';
        $filePath = $uploadDir . $fileName;
        
        file_put_contents($filePath, $dompdf->output());

        $publicPath = 'uploads/actas_mantenimiento/' . $fileName;
        $mantoModel->update($id, ['acta_pdf' => $publicPath]);

        return $publicPath;
    }
}

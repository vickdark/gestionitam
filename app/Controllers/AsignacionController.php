<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Asignacion;
use App\Models\Activo;
use App\Models\Funcionario;
use Dompdf\Dompdf;
use Dompdf\Options;

class AsignacionController extends Controller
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
     * Vista principal de asignaciones (Consola de Movimientos)
     */
    public function index()
    {
        $this->authorize('asignacion.index');
        
        $activoModel = new Activo();
        $funcionarioModel = new Funcionario();

        $this->view('asignaciones/index', [
            'title' => 'Trazabilidad y Asignaciones',
            'activos' => $activoModel->all(),
            'funcionarios' => $funcionarioModel->all()
        ]);
    }

    /**
     * API: Obtener asignaciones vigentes o historial global
     */
    public function listar()
    {
        $this->authorize('asignacion.index');
        $asignacionModel = new Asignacion();
        
        $sql = "SELECT a.*, act.nombre as activo_nombre, act.codigo_inventario, f.nombre as funcionario_nombre, u.nombre as usuario_nombre
                FROM asignaciones a
                JOIN activos act ON a.activo_id = act.id
                JOIN funcionarios f ON a.funcionario_id = f.id
                JOIN usuarios u ON a.usuario_id = u.id
                ORDER BY a.estado ASC, a.fecha_asignacion DESC";
        $stmt = $asignacionModel->query($sql);
        $this->json($stmt->fetchAll());
    }

    /**
     * Proceso de Asignación / Cambio de Custodia
     */
    public function asignar()
    {
        $this->authorize('asignacion.asignar');
        $data = $this->getJsonBody();

        if (empty($data['activo_id']) || empty($data['funcionario_id'])) {
            $this->json(['success' => false, 'message' => 'Activo y Funcionario son obligatorios'], 400);
        }

        $asignacionModel = new Asignacion();
        
        try {
            $this->db->beginTransaction();

            if (empty($_SESSION['user_id'])) {
                throw new \Exception("La sesión del usuario ha expirado. Por favor, inicie sesión de nuevo.");
            }

            // 0. Obtener especificaciones reales del activo
            $stmtActivo = $this->db->prepare("SELECT especificaciones FROM activos WHERE id = :id");
            $stmtActivo->execute(['id' => $data['activo_id']]);
            $activoData = $stmtActivo->fetch();
            
            if (!$activoData) {
                throw new \Exception("El activo con ID {$data['activo_id']} no existe en el sistema.");
            }
            
            $specs = $activoData['especificaciones'] ?? '{}';

            // 1. Finalizar cualquier asignación previa
            $asignacionModel->finalizarAsignacionActiva($data['activo_id']);

            // 2. Crear la nueva asignación
            $insertData = [
                'activo_id'             => $data['activo_id'],
                'funcionario_id'        => $data['funcionario_id'],
                'usuario_id'            => $_SESSION['user_id'],
                'fecha_entrega'         => $data['fecha_entrega'] ?? date('Y-m-d'),
                'fecha_asignacion'      => date('Y-m-d H:i:s'),
                'observaciones'         => $data['observaciones'] ?? 'Asignación de equipo',
                'software_instalado'    => json_encode($data['software'] ?? []),
                'especificaciones_entrega' => $specs,
                'notas_responsabilidad' => $data['notas'] ?? '',
                'estado'                => 'Vigente'
            ];

            $id = $asignacionModel->create($insertData);

            if (!$id) {
                throw new \Exception("No se pudo obtener el ID de la nueva asignación. Verifique los logs de la DB.");
            }

            $this->db->commit();
            $this->json(['success' => true, 'message' => 'Equipo asignado correctamente.', 'id' => $id]);
        } catch (\Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $this->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Proceso de Retiro de Custodia (Vista y Procesamiento)
     * GET: Muestra formulario de firma devolucion
     * POST: Procesa la firma y finaliza
     */
    public function retirar($activo_id)
    {
        // Permitir acceso público si es para firmar/ver (contexto guest)
        // $this->authorize('asignacion.retirar');
        $asignacionModel = new Asignacion();
        
        // 1. Intentar buscar la asignación VIGENTE
        $sql = "SELECT a.*, act.nombre as activo_nombre, act.codigo_inventario, act.marca, act.modelo, act.serial, 
                       f.nombre as funcionario_nombre, f.identificacion, f.email, f.cargo
                FROM asignaciones a
                JOIN activos act ON a.activo_id = act.id
                JOIN funcionarios f ON a.funcionario_id = f.id
                WHERE a.activo_id = :activo_id AND a.estado = 'Vigente'";
        $stmt = $asignacionModel->query($sql, ['activo_id' => $activo_id]);
        $acta = $stmt->fetch();

        // 2. Si no hay vigente, buscar la última FINALIZADA (para ver histórico o si acaban de firmar)
        if (!$acta) {
             $sql = "SELECT a.*, act.nombre as activo_nombre, act.codigo_inventario, act.marca, act.modelo, act.serial, 
                       f.nombre as funcionario_nombre, f.identificacion, f.email, f.cargo
                FROM asignaciones a
                JOIN activos act ON a.activo_id = act.id
                JOIN funcionarios f ON a.funcionario_id = f.id
                WHERE a.activo_id = :activo_id ORDER BY a.id DESC LIMIT 1";
             $stmt = $asignacionModel->query($sql, ['activo_id' => $activo_id]);
             $acta = $stmt->fetch();
        }

        if (!$acta) {
             if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                 // Mostrar vista amigable de error/info
                 echo '<div style="font-family:sans-serif; text-align:center; padding:50px;">
                        <h3>Información no disponible</h3>
                        <p>No se encontraron registros de asignación para este activo.</p>
                        <a href="'.url('asignaciones').'">Volver</a>
                       </div>';
                 exit;
             } else {
                 $this->json(['success' => false, 'message' => 'No hay historial de asignación para este activo'], 404);
                 return;
             }
        }

        // --- MANEJO POST (GUARDAR FIRMAS Y FINALIZAR) ---
        if ($_POST || $this->getJsonBody()) {
            $data = $this->getJsonBody();
            $updateData = [];

            if (!empty($data['firma_devolucion_funcionario'])) {
                if ($this->isPureUser) {
                    $this->json(['success' => false, 'message' => 'No autorizado: solo el funcionario puede firmar devolución'], 403);
                    return;
                }
                $updateData['firma_devolucion_funcionario'] = $data['firma_devolucion_funcionario'];
            }
            if (!empty($data['firma_devolucion_entrega'])) {
                if (!$this->isPureUser) {
                    $this->json(['success' => false, 'message' => 'No autorizado: solo personal de TI puede firmar recepción'], 403);
                    return;
                }
                $updateData['firma_devolucion_entrega'] = $data['firma_devolucion_entrega'];
            }
            if (isset($data['observaciones_devolucion'])) {
                $updateData['observaciones_devolucion'] = $data['observaciones_devolucion'];
            }

            // Regeneración
            if (empty($updateData)) {
                if (isset($data['regenerar']) && $data['regenerar'] === true) {
                    if (!$this->isPureUser) {
                        $this->json(['success' => false, 'message' => 'Solo administradores o técnicos pueden generar el PDF manualmente.'], 403);
                        return;
                    }
                } else {
                    $this->json(['success' => false, 'message' => 'Faltan datos de firma.'], 400);
                    return;
                }
            }

            if (!empty($updateData)) {
                $asignacionModel->update($acta['id'], $updateData);
            }

            // Verificar si tenemos ambas firmas para FINALIZAR y generar PDF
            $actaActualizada = $asignacionModel->find($acta['id']);
            
            if (!empty($actaActualizada['firma_devolucion_funcionario']) && !empty($actaActualizada['firma_devolucion_entrega'])) {
                $pdfPath = $this->generarActaDevolucionPDF($acta['id']);
                
                // FINALIZAR ASIGNACIÓN (Update estado y fecha)
                //$asignacionModel->finalizarAsignacionActiva($activo_id); 
                // Mejor hacemos update manual para no perder lo que acabamos de guardar si finaliza sobrescribe
                $asignacionModel->update($acta['id'], [
                    'estado' => 'Finalizada',
                    'fecha_devolucion' => date('Y-m-d H:i:s')
                ]);

                $this->json(['success' => true, 'message' => 'Devolución firmada, finalizada y acta generada.']);
            } else {
                $this->json(['success' => true, 'message' => 'Firmas parciales guardadas.']);
            }
            return;
        }

        // --- MANEJO GET (VISTA) ---
        $this->view('asignaciones/firmar_devolucion', [
            'title' => 'Firma de Devolución',
            'acta' => $acta,
            'isPureUser' => $this->isPureUser
        ], 'guest');
    }

    // ... (Mantener los otros métodos)

    /** 
     * Generar PDF DEVOLUCION 
     */
    private function generarActaDevolucionPDF($id)
    {
        $asignacionModel = new Asignacion();
        $sql = "SELECT a.*, act.nombre as activo_nombre, act.codigo_inventario, act.marca, act.modelo, act.serial, 
                       f.nombre as funcionario_nombre, f.identificacion, f.email, f.cargo
                FROM asignaciones a
                JOIN activos act ON a.activo_id = act.id
                JOIN funcionarios f ON a.funcionario_id = f.id
                WHERE a.id = :id";
        $data = $asignacionModel->query($sql, ['id' => $id])->fetch();

        if (!$data) return false;

        require_once __DIR__ . '/../../vendor/autoload.php';

        $html = $this->render('asignaciones/pdf_devolucion_template', ['acta' => $data]);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('Letter', 'portrait');
        $dompdf->render();

        $uploadDir = __DIR__ . '/../../public/uploads/actas_devolucion/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = 'devolucion_' . preg_replace('/[^A-Za-z0-9\-]/', '', $data['codigo_inventario']) . '_' . $id . '.pdf';
        $filePath = $uploadDir . $fileName;
        
        file_put_contents($filePath, $dompdf->output());

        $publicPath = 'uploads/actas_devolucion/' . $fileName;
        $asignacionModel->update($id, ['acta_devolucion_pdf' => $publicPath]);

        return $publicPath;
    }

    /**
     * Vista de Firma Electrónica
     */
    public function firmar($id)
    {
        $asignacionModel = new Asignacion();
        $sql = "SELECT a.*, act.nombre as activo_nombre, act.codigo_inventario, act.marca, act.modelo, act.serial, 
                       f.nombre as funcionario_nombre, f.identificacion, f.email, f.cargo
                FROM asignaciones a
                JOIN activos act ON a.activo_id = act.id
                JOIN funcionarios f ON a.funcionario_id = f.id
                WHERE a.id = :id";
        $stmt = $asignacionModel->query($sql, ['id' => $id]);
        $data = $stmt->fetch();

        if (!$data) {
            die("Acta no encontrada");
        }

        $this->view('asignaciones/firmar', [
            'title' => 'Firma Electrónica de Acta',
            'acta' => $data,
            'isPureUser' => $this->isPureUser
        ], 'guest');
    }

    /**
     * Procesa la firma digital y genera PDF
     */
    public function guardarFirma($id)
    {
        $data = $this->getJsonBody();
        
        $updateData = [];
        if (!empty($data['firma_funcionario'])) {
            if ($this->isPureUser) {
                $this->json(['success' => false, 'message' => 'No autorizado: solo el funcionario puede firmar su campo'], 403);
                return;
            }
            $updateData['firma_funcionario'] = $data['firma_funcionario'];
        }
        if (!empty($data['firma_entrega'])) {
            if (!$this->isPureUser) {
                $this->json(['success' => false, 'message' => 'No autorizado: solo personal de TI puede firmar entrega'], 403);
                return;
            }
            $updateData['firma_entrega'] = $data['firma_entrega'];
        }

        if (empty($updateData)) {
            if (isset($data['regenerar']) && $data['regenerar'] === true) {
                if (!$this->isPureUser) {
                    $this->json(['success' => false, 'message' => 'Solo administradores o técnicos pueden generar el PDF manualmente.'], 403);
                    return;
                }
            } else {
                $this->json(['success' => false, 'message' => 'No se han recibido firmas válidas'], 400);
            }
        }

        $asignacionModel = new Asignacion();
        try {
            if (!empty($updateData)) {
                $asignacionModel->update($id, $updateData);
            }
            
            // Verificar si ambas firmas existen para generar el PDF Final
            $acta = $asignacionModel->find($id);
            if (!empty($acta['firma_funcionario']) && !empty($acta['firma_entrega'])) {
                try {
                    $this->generarActaPDF($id);
                    $this->json(['success' => true, 'message' => 'Firma registrada y Acta PDF generada correctamente.']);
                } catch (\Exception $e) {
                    $this->json(['success' => true, 'message' => 'Firma guardada, pero hubo error al generar PDF: ' . $e->getMessage()]);
                }
            } else {
                $this->json(['success' => true, 'message' => 'Firma registrada parcial correctamente.']);
            }

        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error al guardar firma: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Genera el PDF físico del acta
     */
    private function generarActaPDF($id)
    {
        $asignacionModel = new Asignacion();
        $sql = "SELECT a.*, act.nombre as activo_nombre, act.codigo_inventario, act.marca, act.modelo, act.serial, 
                       f.nombre as funcionario_nombre, f.identificacion, f.email, f.cargo
                FROM asignaciones a
                JOIN activos act ON a.activo_id = act.id
                JOIN funcionarios f ON a.funcionario_id = f.id
                WHERE a.id = :id";
        $data = $asignacionModel->query($sql, ['id' => $id])->fetch();

        if (!$data) return false;

        require_once __DIR__ . '/../../vendor/autoload.php';

        // Renderizar vista a string
        $html = $this->render('asignaciones/pdf_template', ['acta' => $data]);

        // Configurar Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('Letter', 'portrait');
        $dompdf->render();

        // Guardar archivo
        $uploadDir = __DIR__ . '/../../public/uploads/actas/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = 'acta_' . preg_replace('/[^A-Za-z0-9\-]/', '', $data['codigo_inventario']) . '_' . $id . '.pdf';
        $filePath = $uploadDir . $fileName;
        
        file_put_contents($filePath, $dompdf->output());

        // Guardar ruta en BD
        $publicPath = 'uploads/actas/' . $fileName;
        $asignacionModel->update($id, ['acta_pdf' => $publicPath]);

        return $publicPath;
    }
}

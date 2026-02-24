<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Baja;
use App\Models\Activo;

class BajaController extends Controller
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
     * Muestra la vista principal de bajas
     */
    public function index()
    {
        $this->authorize('baja.index');
        $this->view('bajas/index', [
            'title' => 'Gestión de Bajas de Activos',
            'isPureUser' => $this->isPureUser
        ]);
    }

    /**
     * Lista las bajas para DataTables
     */
    public function listar()
    {
        $this->authorize('baja.index');
        $model = new Baja();

        $start = $this->get('start', 0);
        $length = $this->get('length', 10);
        $search = $_GET['search']['value'] ?? '';

        $result = $model->getForDataTable($start, $length, $search);

        $this->json([
            'draw' => intval($this->get('draw', 1)),
            'recordsTotal' => intval($result['total']),
            'recordsFiltered' => intval($result['filtered']),
            'data' => $result['data']
        ]);
    }

    /**
     * Muestra la vista de firma para el Acta de Baja
     */
    public function firmar($id)
    {
        $stmt = $this->db->prepare("
            SELECT b.*, a.nombre as activo_nombre, a.codigo_inventario, a.marca, a.modelo, a.serial, u.nombre as usuario_nombre 
            FROM bajas b 
            JOIN activos a ON b.activo_id = a.id 
            JOIN usuarios u ON b.usuario_id = u.id 
            WHERE b.id = :id
        ");
        $stmt->execute(['id' => $id]);
        $baja = $stmt->fetch();

        if (!$baja) {
            die("Registro de baja no encontrado");
        }

        $this->view('bajas/firmar', [
            'title' => 'Firma Acta de Baja - ' . $baja['codigo_inventario'],
            'baja' => $baja,
            'isPureUser' => $this->isPureUser
        ], 'guest');
    }

    /**
     * Guarda la firma del acta y genera el PDF
     */
    public function guardarFirma($id)
    {
        $data = $this->getJsonBody();
        
        if (!$this->isPureUser) {
            $this->json(['success' => false, 'message' => 'No autorizado: solo personal de TI puede firmar actas de baja'], 403);
            return;
        }

        if (empty($data['firma_tecnico']) && empty($data['regenerar'])) {
            $this->json(['success' => false, 'message' => 'Firma requerida'], 400);
            return;
        }

        try {
            // 1. Actualizar firma si viene
            if (!empty($data['firma_tecnico'])) {
                (new Baja())->update($id, ['firma_tecnico' => $data['firma_tecnico']]);
            }

            // 2. Obtener datos completos para el PDF
            $stmtDet = $this->db->prepare("
                SELECT b.*, a.nombre as activo_nombre, a.codigo_inventario, a.marca, a.modelo, a.serial, u.nombre as usuario_nombre 
                FROM bajas b 
                JOIN activos a ON b.activo_id = a.id 
                JOIN usuarios u ON b.usuario_id = u.id 
                WHERE b.id = :id
            ");
            $stmtDet->execute(['id' => $id]);
            $detalle = $stmtDet->fetch();

            if (!$detalle || empty($detalle['firma_tecnico'])) {
                $this->json(['success' => false, 'message' => 'Firma no encontrada para generar PDF'], 400);
                return;
            }

            // 3. Generar PDF
            require_once __DIR__ . '/../../vendor/autoload.php';
            $html = $this->render('bajas/pdf_acta', ['baja' => $detalle]);
            
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->set_option('isRemoteEnabled', true);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dir = __DIR__ . '/../../public/uploads/actas_baja/';
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $fileName = 'ActaBaja_' . preg_replace('/[^A-Za-z0-9\-]/', '', $detalle['codigo_inventario']) . '_' . $detalle['id'] . '.pdf';
            file_put_contents($dir . $fileName, $dompdf->output());

            $publicPath = 'uploads/actas_baja/' . $fileName;
            (new Baja())->update($id, ['acta_pdf' => $publicPath]);

            $this->json(['success' => true, 'message' => 'Acta de baja firmada y PDF generado', 'acta_pdf' => $publicPath]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error al procesar: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Procesa la baja de un activo
     */
    public function crear()
    {
        $this->authorize('baja.crear');
        $data = $this->getJsonBody();

        if (empty($data['activo_id']) || empty($data['motivo'])) {
            $this->json(['success' => false, 'message' => 'El activo y el motivo son obligatorios'], 400);
        }

        $bajaModel = new Baja();
        $activoModel = new Activo();

        try {
            $this->db->beginTransaction();

            // Validación de rol
            if (!$this->isPureUser) {
                $this->json(['success' => false, 'message' => 'No autorizado: solo personal de TI puede procesar bajas'], 403);
                return;
            }

            // 1. Registrar la baja
            $data['usuario_id'] = $_SESSION['user_id'];
            $data['fecha_baja'] = date('Y-m-d H:i:s');
            $id = $bajaModel->create($data);

            // 2. Actualizar el estado del activo a 'Baja'
            $activoModel->update($data['activo_id'], ['estado' => 'Baja']);

            // 3. Finalizar asignaciones vigentes si existen
            $this->db->prepare("UPDATE asignaciones SET estado = 'Finalizada', fecha_devolucion = NOW(), observaciones = 'Finalizada por baja del equipo' WHERE activo_id = :aid AND estado = 'Vigente'")
                     ->execute(['aid' => $data['activo_id']]);

            $this->db->commit();
            $this->json(['success' => true, 'message' => 'Activo dado de baja correctamente', 'id' => $id]);
        } catch (\Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}

<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Baja;
use App\Models\Activo;

class BajaController extends Controller
{
    /**
     * Muestra la vista principal de bajas
     */
    public function index()
    {
        $this->authorize('baja.index');
        $this->view('bajas/index', [
            'title' => 'Gestión de Bajas de Activos'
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

            // 1. Registrar la baja
            $data['usuario_id'] = $_SESSION['user_id'];
            $data['fecha_baja'] = date('Y-m-d H:i:s');
            
            // Los campos evidencia_url y firma_tecnico ya vienen en $data del JSON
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

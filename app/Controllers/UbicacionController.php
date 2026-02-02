<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Ubicacion;

class UbicacionController extends Controller
{
    /**
     * Lista todas las ubicaciones
     */
    public function index()
    {
        $this->authorize('ubicacion.index');
        $ubicacionModel = new Ubicacion();
        
        $this->view('ubicaciones/index', [
            'title' => 'Ubicaciones / Sedes',
            'ubicaciones' => $ubicacionModel->all()
        ]);
    }

    /**
     * Obtiene ubicaciones en JSON
     */
    public function listar()
    {
        $this->authorize('ubicacion.index');
        $ubicacionModel = new Ubicacion();
        $this->json($ubicacionModel->all());
    }

    /**
     * Crea una nueva ubicación
     */
    public function crear()
    {
        $this->authorize('ubicacion.crear');
        $data = $this->getJsonBody();

        if (empty($data['nombre'])) {
            $this->json(['success' => false, 'message' => 'El nombre es obligatorio'], 400);
        }

        $ubicacionModel = new Ubicacion();
        try {
            $id = $ubicacionModel->create($data);
            $this->json(['success' => true, 'message' => 'Ubicación creada', 'id' => $id]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza una ubicación
     */
    public function actualizar($id)
    {
        $this->authorize('ubicacion.actualizar');
        $data = $this->getJsonBody();

        if (empty($data['nombre'])) {
            $this->json(['success' => false, 'message' => 'El nombre es obligatorio'], 400);
        }

        $ubicacionModel = new Ubicacion();
        try {
            $ubicacionModel->update($id, $data);
            $this->json(['success' => true, 'message' => 'Ubicación actualizada']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Elimina una ubicación
     */
    public function eliminar($id)
    {
        $this->authorize('ubicacion.eliminar');
        $ubicacionModel = new Ubicacion();
        
        if ($ubicacionModel->delete($id)) {
            $this->json(['success' => true, 'message' => 'Ubicación eliminada']);
        } else {
            $this->json(['success' => false, 'message' => 'Error al eliminar'], 500);
        }
    }
}

<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    /**
     * Lista todas las categorías
     */
    public function index()
    {
        $this->authorize('categoria.index');
        $categoriaModel = new Categoria();
        
        $this->view('categorias/index', [
            'title' => 'Categorías de Activos',
            'categorias' => $categoriaModel->all()
        ]);
    }

    /**
     * Obtiene categorías en JSON
     */
    public function listar()
    {
        $this->authorize('categoria.index');
        $categoriaModel = new Categoria();
        $this->json($categoriaModel->all());
    }

    /**
     * Crea una nueva categoría
     */
    public function crear()
    {
        $this->authorize('categoria.crear');
        $data = $this->getJsonBody();

        if (empty($data['nombre'])) {
            $this->json(['success' => false, 'message' => 'El nombre es obligatorio'], 400);
        }

        $categoriaModel = new Categoria();
        try {
            $id = $categoriaModel->create($data);
            $this->json(['success' => true, 'message' => 'Categoría creada', 'id' => $id]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza una categoría
     */
    public function actualizar($id)
    {
        $this->authorize('categoria.actualizar');
        $data = $this->getJsonBody();

        if (empty($data['nombre'])) {
            $this->json(['success' => false, 'message' => 'El nombre es obligatorio'], 400);
        }

        $categoriaModel = new Categoria();
        try {
            $categoriaModel->update($id, $data);
            $this->json(['success' => true, 'message' => 'Categoría actualizada']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Elimina una categoría
     */
    public function eliminar($id)
    {
        $this->authorize('categoria.eliminar');
        $categoriaModel = new Categoria();
        
        if ($categoriaModel->delete($id)) {
            $this->json(['success' => true, 'message' => 'Categoría eliminada']);
        } else {
            $this->json(['success' => false, 'message' => 'Error al eliminar'], 500);
        }
    }
}

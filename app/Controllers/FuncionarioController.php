<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Funcionario;

class FuncionarioController extends Controller
{
    /**
     * Vista principal de funcionarios
     */
    public function index()
    {
        $this->authorize('funcionario.index');
        $usuarioModel = new \App\Models\Usuario();
        $usuarios = $usuarioModel->query("SELECT id, nombre, email FROM usuarios ORDER BY nombre ASC")->fetchAll();

        $this->view('funcionarios/index', [
            'title' => 'Gestión de Funcionarios',
            'usuarios' => $usuarios
        ]);
    }

    /**
     * Listado para DataTables
     */
    public function listar()
    {
        $this->authorize('funcionario.index');
        $funcionarioModel = new Funcionario();

        $start = $this->get('start', 0);
        $length = $this->get('length', 10);
        $search = $_GET['search']['value'] ?? '';

        $result = $funcionarioModel->getForDataTable($start, $length, $search);

        $this->json([
            'draw' => intval($this->get('draw', 1)),
            'recordsTotal' => intval($result['total']),
            'recordsFiltered' => intval($result['filtered']),
            'data' => $result['data']
        ]);
    }

    /**
     * Crea un funcionario
     */
    public function crear()
    {
        $this->authorize('funcionario.crear');
        $data = $this->getJsonBody();

        if (empty($data['nombre']) || empty($data['identificacion'])) {
            $this->json(['success' => false, 'message' => 'Nombre e Identificación son requeridos'], 400);
        }

        $funcionarioModel = new Funcionario();
        try {
            $id = $funcionarioModel->create($data);
            $this->json(['success' => true, 'message' => 'Funcionario registrado correctamente', 'id' => $id]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza un funcionario
     */
    public function actualizar($id)
    {
        $this->authorize('funcionario.actualizar');
        $data = $this->getJsonBody();

        if (empty($data['nombre'])) {
            $this->json(['success' => false, 'message' => 'Nombre es requerido'], 400);
        }

        $funcionarioModel = new Funcionario();
        try {
            $funcionarioModel->update($id, $data);
            $this->json(['success' => true, 'message' => 'Funcionario actualizado correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Elimina un funcionario
     */
    public function eliminar($id)
    {
        $this->authorize('funcionario.eliminar');
        $funcionarioModel = new Funcionario();
        
        try {
            if ($funcionarioModel->delete($id)) {
                $this->json(['success' => true, 'message' => 'Funcionario eliminado']);
            } else {
                $this->json(['success' => false, 'message' => 'Error al eliminar'], 500);
            }
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'El funcionario tiene registros asociados y no puede eliminarse'], 500);
        }
    }

    /**
     * Autocomplete para vincular con usuarios
     */
    public function buscar()
    {
        try {
            $term = $_GET['term'] ?? $_GET['q'] ?? '';
            $excludeUserId = $_GET['exclude_user_id'] ?? null;
            
            $fModel = new Funcionario();
            
            // Usamos parámetros únicos para evitar errores en PDO con emulación desactivada
            $sql = "SELECT id, nombre, identificacion as info FROM funcionarios 
                    WHERE (nombre LIKE :t1 OR identificacion LIKE :t2)";
            
            $params = [
                't1' => "%$term%",
                't2' => "%$term%"
            ];

            if ($excludeUserId) {
                $sql .= " AND (usuario_id IS NULL OR usuario_id = :uid)";
                $params['uid'] = $excludeUserId;
            } else {
                $sql .= " AND usuario_id IS NULL";
            }
            
            $sql .= " LIMIT 15";
            
            $data = $fModel->query($sql, $params)->fetchAll(\PDO::FETCH_ASSOC);
            
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
            exit;
        }
    }
}

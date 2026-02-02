<?php

namespace App\Controllers;

use App\Core\Controller;

class UsuarioController extends Controller
{
    public static $menu = [
        'label' => 'Usuarios',
        'icon'  => 'fas fa-users',
        'group' => 'Gestión',
        'order' => 10
    ];
    
    /**
     * Lista todos los usuarios
     */
    public function index()
    {
        $this->authorize('usuario.index');
        $roleModel = new \App\Models\Role();
        $roles = $roleModel->all();

        $this->view('usuarios/index', [
            'title' => 'Usuarios',
            'roles' => $roles
        ]);
    }

    /**
     * Obtiene usuarios en formato JSON (para DataTables Server-Side)
     */
    public function listar()
    {
        $this->authorize('usuario.index');
        // Instanciar modelo
        $usuarioModel = new \App\Models\Usuario();

        // Obtener parámetros de DataTables
        $draw = $this->get('draw', 1);
        $start = $this->get('start', 0);
        $length = $this->get('length', 10);
        $search = $_GET['search']['value'] ?? '';
        
        // Obtener datos desde el modelo
        $result = $usuarioModel->getForDataTable($start, $length, $search);

        $this->json([
            'draw' => intval($draw),
            'recordsTotal' => intval($result['total']),
            'recordsFiltered' => intval($result['filtered']),
            'data' => $result['data']
        ]);
    }

    /**
     * Crea un nuevo usuario
     */
    public function crear()
    {
        $this->authorize('usuario.crear');
        $data = $this->getJsonBody();

        // Validación básica
        if (empty($data['nombre']) || empty($data['email']) || empty($data['password']) || empty($data['nickname']) || empty($data['role_id'])) {
            $this->json([
                'success' => false,
                'message' => 'Los campos nombre, nickname, email, contraseña y rol son obligatorios'
            ], 400);
        }

        $usuarioModel = new \App\Models\Usuario();

        // Preparar datos
        $insertData = [
            'nombre'           => $data['nombre'],
            'nickname'         => $data['nickname'],
            'email'            => $data['email'],
            'password'         => password_hash($data['password'], PASSWORD_BCRYPT),
            'telefono'         => $data['telefono'] ?? null,
            'fecha_nacimiento' => $data['fecha_nacimiento'] ?? null,
            'role_id'          => $data['role_id']
        ];

        try {
            $id = $usuarioModel->create($insertData);
            
            // Vincular funcionario si se envió el ID
            if (!empty($data['funcionario_id'])) {
                $fModel = new \App\Models\Funcionario();
                $fModel->update($data['funcionario_id'], ['usuario_id' => $id]);
            }

            $this->json([
                'success' => true,
                'message' => 'Usuario creado correctamente',
                'id' => $id
            ]);
        } catch (\Exception $e) {
            $this->json([
                'success' => false,
                'message' => 'Error al crear usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualiza un usuario
     */
    public function actualizar($id)
    {
        $this->authorize('usuario.actualizar');
        $data = $this->getJsonBody();

        if (empty($data['nombre']) || empty($data['email'])) {
             $this->json(['success' => false, 'message' => 'Nombre y Email son requeridos'], 400);
        }

        $usuarioModel = new \App\Models\Usuario();
        
        $updateData = [
            'nombre'           => $data['nombre'],
            'nickname'         => $data['nickname'],
            'email'            => $data['email'],
            'telefono'         => $data['telefono'] ?? null,
            'fecha_nacimiento' => $data['fecha_nacimiento'] ?? null,
            'role_id'          => $data['role_id']
        ];

        // Si viene password, actualizarla
        if (!empty($data['password'])) {
            $updateData['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        try {
            $usuarioModel->update($id, $updateData);
            
            // Actualizar vínculo de funcionario si se especifica
            if (isset($data['funcionario_id'])) {
                $fModel = new \App\Models\Funcionario();
                // Limpiar vínculos anteriores de este usuario
                $fModel->query("UPDATE funcionarios SET usuario_id = NULL WHERE usuario_id = :uid", ['uid' => $id]);
                // Establecer nuevo vínculo
                if ($data['funcionario_id']) {
                    $fModel->update($data['funcionario_id'], ['usuario_id' => $id]);
                }
            }

            $this->json(['success' => true, 'message' => "Usuario actualizado correctamente"]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Deshabilita/Habilita un usuario
     */
    public function eliminar($id)
    {
        $this->authorize('usuario.eliminar');
        $usuarioModel = new \App\Models\Usuario();
        
        try {
            // Obtener estado actual del usuario
            $usuario = $usuarioModel->find($id);
            if (!$usuario) {
                $this->json(['success' => false, 'message' => "Usuario no encontrado"], 404);
                return;
            }

            $nuevoEstado = $usuario['activo'] == 1 ? 0 : 1;
            $accion = $nuevoEstado == 0 ? 'deshabilitado' : 'habilitado';

            // Si tiene funcionario vinculado, también deshabilitar/habilitar el funcionario
            if ($usuario['funcionario_id']) {
                $fModel = new \App\Models\Funcionario();
                $fModel->query("UPDATE funcionarios SET activo = :activo WHERE usuario_id = :uid", [
                    'activo' => $nuevoEstado,
                    'uid' => $id
                ]);
            }
            
            if ($usuarioModel->toggleStatus($id, $nuevoEstado)) {
                $this->json(['success' => true, 'message' => "Usuario {$accion} correctamente"]);
            } else {
                $this->json(['success' => false, 'message' => "No se pudo cambiar el estado del usuario"]);
            }
        } catch (\Exception $e) {
             $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Autocomplete para búsqueda de usuarios técnicos/admin
     */
    public function buscar()
    {
        $this->authorize('usuario.index');
        $term = $_GET['q'] ?? '';
        
        $uModel = new \App\Models\Usuario();
        $sql = "SELECT u.id, u.nombre, r.nombre as rol 
                FROM usuarios u 
                JOIN roles r ON u.role_id = r.id 
                LEFT JOIN funcionarios f ON u.id = f.usuario_id
                WHERE (u.nombre LIKE :t1 OR u.nickname LIKE :t2)
                AND f.id IS NULL
                LIMIT 15";
        
        $data = $uModel->query($sql, [
            't1' => "%$term%",
            't2' => "%$term%"
        ])->fetchAll();
        
        $this->json($data);
    }
}

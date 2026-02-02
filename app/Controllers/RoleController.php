<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Role;

class RoleController extends Controller
{
    public static $menu = [
        'label' => 'Roles',
        'icon'  => 'fas fa-user-shield',
        'group' => 'Gestión',
        'order' => 20
    ];
    /**
     * Vista principal de roles
     */
    public function index()
    {
        $this->view('roles/index', [
            'title' => 'Gestión de Roles'
        ]);
    }

    /**
     * Vista de gestión de permisos para un rol (Página completa)
     */
    public function permisos($id)
    {
        $this->authorize('role.index');
        
        $roleModel = new Role();
        $permisoModel = new \App\Models\Permiso();
        
        $role = $roleModel->find($id);
        if (!$role) {
            $this->redirect(url('roles'));
        }

        $todosLosPermisos = $permisoModel->all();
        $asignados = $roleModel->getPermissions($id);

        // Agrupar permisos por prefijo (módulo)
        $permisosAgrupados = [];
        foreach ($todosLosPermisos as $p) {
            $parts = explode('.', $p['slug']);
            $modulo = ucfirst($parts[0] ?? 'General');
            $permisosAgrupados[$modulo][] = $p;
        }

        $this->view('roles/permisos', [
            'title' => "Permisos: {$role['nombre']}",
            'role' => $role,
            'permisosAgrupados' => $permisosAgrupados,
            'asignados' => $asignados
        ]);
    }

    /**
     * API: Listar roles
     */
    public function listar()
    {
        $roleModel = new Role();
        $draw = $this->get('draw', 1);
        $start = $this->get('start', 0);
        $length = $this->get('length', 10);
        $search = $_GET['search']['value'] ?? '';
        
        $result = $roleModel->getForDataTable($start, $length, $search);

        $this->json([
            'draw' => intval($draw),
            'recordsTotal' => intval($result['total']),
            'recordsFiltered' => intval($result['filtered']),
            'data' => $result['data']
        ]);
    }

    /**
     * API: Obtener permisos de un rol
     */
    public function obtenerPermisos($id)
    {
        $roleModel = new Role();
        $permisos = $roleModel->getPermissions($id);
        $this->json(['success' => true, 'data' => $permisos]);
    }

    /**
     * API: Guardar permisos de un rol
     */
    public function guardarPermisos($id)
    {
        $data = $this->getJsonBody();
        $permissionIds = $data['permisos'] ?? [];

        $roleModel = new Role();
        try {
            $roleModel->setPermissions($id, $permissionIds);
            $this->json(['success' => true, 'message' => 'Permisos actualizados correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * API: Crear rol
     */
    public function crear()
    {
        $data = $this->getJsonBody();

        if (empty($data['nombre'])) {
            $this->json(['success' => false, 'message' => 'El nombre del rol es obligatorio'], 400);
        }

        $roleModel = new Role();
        try {
            $id = $roleModel->create([
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'] ?? null
            ]);
            $this->json(['success' => true, 'message' => 'Rol creado correctamente', 'id' => $id]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * API: Obtener un rol por ID
     */
    public function obtener($id)
    {
        $roleModel = new Role();
        $role = $roleModel->find($id);
        
        if (!$role) {
            $this->json(['success' => false, 'message' => 'Rol no encontrado'], 404);
        }
        
        $this->json(['success' => true, 'data' => $role]);
    }

    /**
     * API: Actualizar un rol
     */
    public function actualizar($id)
    {
        $data = $this->getJsonBody();

        if (empty($data['nombre'])) {
            $this->json(['success' => false, 'message' => 'El nombre del rol es obligatorio'], 400);
        }

        $roleModel = new Role();
        try {
            $roleModel->update($id, [
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'] ?? null
            ]);
            $this->json(['success' => true, 'message' => 'Rol actualizado correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * API: Sincronizar permisos basados en las rutas del sistema
     */
    public function sincronizarPermisos()
    {
        $permisoModel = new \App\Models\Permiso();
        $controllersPath = __DIR__ . '/../../app/Controllers';
        $files = scandir($controllersPath);
        
        $discoveredPerms = [];
        
        // 1. Escanear archivos en la carpeta de controladores
        foreach ($files as $file) {
            if ($file === '.' || $file === '..' || strpos($file, 'Controller.php') === false) continue;
            
            $className = 'App\\Controllers\\' . str_replace('.php', '', $file);
            
            if (!class_exists($className)) continue;
            
            $reflection = new \ReflectionClass($className);
            $methods = $reflection->getMethods(\ReflectionMethod::IS_PUBLIC);
            
            $moduleName = str_replace('Controller', '', $reflection->getShortName());

            foreach ($methods as $method) {
                // Ignorar métodos mágicos y métodos heredados del Base Controller (si los hubiera públicos)
                if (strpos($method->name, '__') === 0) continue;
                if ($method->class !== $className) continue; // Solo métodos definidos en el controlador, no heredados

                $slug = strtolower($moduleName) . '.' . $method->name;
                $readableName = $moduleName . ': ' . ucfirst($method->name);
                
                $discoveredPerms[] = [
                    'nombre' => $readableName,
                    'slug' => $slug,
                    'descripcion' => "Acceso a {$readableName} en el módulo {$moduleName}"
                ];
            }
        }

        $currentSlugs = array_column($discoveredPerms, 'slug');

        try {
            $this->db = \App\Core\Database::getInstance()->getConnection();
            $this->db->beginTransaction();

            $added = 0;
            $deleted = 0;

            // 2. ELIMINAR permisos que ya no existen en los archivos físicos
            $existingPerms = $permisoModel->all();
            foreach ($existingPerms as $p) {
                if (!in_array($p['slug'], $currentSlugs)) {
                    $permisoModel->delete($p['id']);
                    $deleted++;
                }
            }

            // 3. AGREGAR permisos nuevos
            foreach ($discoveredPerms as $perm) {
                $stmt = $permisoModel->query("SELECT id FROM permisos WHERE slug = :slug", ['slug' => $perm['slug']]);
                if (!$stmt->fetch()) {
                    $permisoModel->create($perm);
                    $added++;
                }
            }

            $this->db->commit();
            
            $msg = "Sincronización Inteligente exitosa. ";
            if ($added > 0) $msg .= "Descubiertos: {$added}. ";
            if ($deleted > 0) $msg .= "Removidos: {$deleted}. ";
            if ($added == 0 && $deleted == 0) $msg = "El sistema ya está al día con tus controladores.";

            $this->json(['success' => true, 'message' => $msg]);
        } catch (\Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * API: Eliminar rol
     */
    public function eliminar($id)
    {
        $roleModel = new Role();
        try {
            $roleModel->delete($id);
            $this->json(['success' => true, 'message' => 'Rol eliminado correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'No se puede eliminar el rol porque está en uso'], 500);
        }
    }
}

<?php

namespace App\Models;

use App\Core\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $fillable = ['nombre', 'descripcion'];

    /**
     * Obtiene datos para DataTables (Server-Side)
     */
    public function getForDataTable($start, $length, $search)
    {
        $params = [];
        $where = "";

        if (!empty($search)) {
            $where = " WHERE nombre LIKE :search OR descripcion LIKE :search";
            $params['search'] = "%$search%";
        }

        // Conteo filtrado
        $sqlFiltered = "SELECT COUNT(*) FROM {$this->table} {$where}";
        $stmtFiltered = $this->db->prepare($sqlFiltered);
        $stmtFiltered->execute($params);
        $recordsFiltered = $stmtFiltered->fetchColumn();

        // Datos paginados
        $sql = "SELECT id, nombre, descripcion, created_at FROM {$this->table} {$where} ORDER BY id DESC LIMIT :start, :length";
        $stmt = $this->db->prepare($sql);
        
        $stmt->bindValue(':start', (int)$start, \PDO::PARAM_INT);
        $stmt->bindValue(':length', (int)$length, \PDO::PARAM_INT);
        foreach ($params as $key => $val) {
            $stmt->bindValue(':'.$key, $val);
        }
        
        $stmt->execute();
        $data = $stmt->fetchAll();

        // Conteo total
        $recordsTotal = $this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();

        return [
            'total' => $recordsTotal,
            'filtered' => $recordsFiltered,
            'data' => $data
        ];
    }

    /**
     * Obtiene los IDs de los permisos asignados a este rol
     */
    public function getPermissions($roleId)
    {
        $sql = "SELECT permiso_id FROM permisos_roles WHERE role_id = :role_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['role_id' => $roleId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    /**
     * Sincroniza los permisos de un rol
     */
    public function setPermissions($roleId, array $permissionIds)
    {
        try {
            $this->db->beginTransaction();

            // 1. Eliminar permisos actuales
            $stmt = $this->db->prepare("DELETE FROM permisos_roles WHERE role_id = :role_id");
            $stmt->execute(['role_id' => $roleId]);

            // 2. Insertar nuevos permisos
            if (!empty($permissionIds)) {
                $sql = "INSERT INTO permisos_roles (role_id, permiso_id) VALUES (:role_id, :permiso_id)";
                $stmt = $this->db->prepare($sql);
                foreach ($permissionIds as $pId) {
                    $stmt->execute([
                        'role_id' => $roleId,
                        'permiso_id' => $pId
                    ]);
                }
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}

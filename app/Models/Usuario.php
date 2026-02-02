<?php

namespace App\Models;

use App\Core\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $fillable = ['nombre', 'nickname', 'email', 'password', 'telefono', 'fecha_nacimiento', 'role_id'];

    /**
     * Obtiene datos para DataTables (con filtrado y paginación)
     */
    public function getForDataTable($start, $length, $search)
    {
        $params = [];
        $where = "";

        if (!empty($search)) {
            $where = " WHERE (u.nombre LIKE :search OR u.email LIKE :search OR r.nombre LIKE :search)";
            $params['search'] = "%$search%";
        }

        // Conteo filtrado
        $sqlFiltered = "SELECT COUNT(*) FROM {$this->table} u JOIN roles r ON u.role_id = r.id {$where}";
        $stmtFiltered = $this->db->prepare($sqlFiltered);
        $stmtFiltered->execute($params);
        $recordsFiltered = $stmtFiltered->fetchColumn();

        // Datos paginados
        $sql = "SELECT u.id, u.nombre, u.nickname, u.email, r.nombre as rol, u.telefono, u.fecha_nacimiento, u.activo,
                       f.id as funcionario_id, f.nombre as funcionario_nombre
                FROM {$this->table} u 
                JOIN roles r ON u.role_id = r.id 
                LEFT JOIN funcionarios f ON f.usuario_id = u.id
                {$where} 
                ORDER BY u.activo DESC, u.id DESC LIMIT :start, :length";
        $stmt = $this->db->prepare($sql);
        
        // PDO require integer for LIMIT
        $stmt->bindValue(':start', (int)$start, \PDO::PARAM_INT);
        $stmt->bindValue(':length', (int)$length, \PDO::PARAM_INT);
        foreach ($params as $key => $val) {
            $stmt->bindValue(':'.$key, $val);
        }
        
        $stmt->execute();
        $data = $stmt->fetchAll();

        // Conteo total (Usamos prepare por seguridad)
        $stmtTotal = $this->db->prepare("SELECT COUNT(*) FROM {$this->table}");
        $stmtTotal->execute();
        $recordsTotal = $stmtTotal->fetchColumn();

        return [
            'total' => $recordsTotal,
            'filtered' => $recordsFiltered,
            'data' => $data
        ];
    }

    /**
     * Busca un usuario por su email incluyendo el nombre del rol
     */
    public function findByEmail(string $email)
    {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                JOIN roles r ON u.role_id = r.id 
                WHERE u.email = :email";
                
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Guarda un token de recuperación
     */
    public function saveResetToken($email, $token, $expires)
    {
        $sql = "UPDATE {$this->table} SET reset_token = :token, reset_expires = :expires WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'token' => $token,
            'expires' => $expires,
            'email' => $email
        ]);
    }

    /**
     * Verifica un token de recuperación
     */
    public function verifyResetToken($token)
    {
        $sql = "SELECT * FROM {$this->table} WHERE reset_token = :token AND reset_expires > :now";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'token' => $token,
            'now' => date('Y-m-d H:i:s')
        ]);
        return $stmt->fetch();
    }

    /**
     * Actualiza la contraseña del usuario
     */
    public function updatePassword($id, $hashedPassword)
    {
        $sql = "UPDATE {$this->table} SET password = :password, reset_token = NULL, reset_expires = NULL WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'password' => $hashedPassword,
            'id' => $id
        ]);
    }

    /**
     * Obtiene info completa de un usuario para el perfil
     */
    public function getProfileData($id)
    {
        $sql = "SELECT u.id, u.nombre, u.nickname, u.email, u.telefono, u.fecha_nacimiento, r.nombre as rol_nombre 
                FROM usuarios u 
                JOIN roles r ON u.role_id = r.id 
                WHERE u.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtiene solo la contraseña del usuario
     */
    public function getPassword($id)
    {
        $sql = "SELECT password FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ? $user['password'] : null;
    }

    /**
     * Cambia el estado de un usuario (activo/inactivo)
     */
    public function toggleStatus($id, $activo)
    {
        $sql = "UPDATE {$this->table} SET activo = :activo WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id, 'activo' => $activo ? 1 : 0]);
    }
}

<?php

namespace App\Models;

use App\Core\Model;

class Funcionario extends Model
{
    protected $table = 'funcionarios';
    protected $fillable = [
        'nombre', 'cargo', 'dependencia', 'usuario_id', 'identificacion', 'fecha_ingreso', 'telefono', 'estado'
    ];

    /**
     * Obtiene funcionarios para DataTables
     */
    public function getForDataTable($start, $length, $search)
    {
        $params = [];
        $where = "";

        if (!empty($search)) {
            $where = " WHERE f.nombre LIKE :search 
                      OR f.identificacion LIKE :search 
                      OR f.cargo LIKE :search 
                      OR f.dependencia LIKE :search
                      OR u.email LIKE :search";
            $params['search'] = "%$search%";
        }

        $sqlFiltered = "SELECT COUNT(*) FROM {$this->table} f LEFT JOIN usuarios u ON f.usuario_id = u.id {$where}";
        $stmtFiltered = $this->db->prepare($sqlFiltered);
        $stmtFiltered->execute($params);
        $recordsFiltered = $stmtFiltered->fetchColumn();

        $sql = "SELECT f.*, u.email as usuario_email, u.nickname as usuario_nick 
                FROM {$this->table} f 
                LEFT JOIN usuarios u ON f.usuario_id = u.id 
                {$where} 
                ORDER BY f.nombre ASC LIMIT :start, :length";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':start', (int)$start, \PDO::PARAM_INT);
        $stmt->bindValue(':length', (int)$length, \PDO::PARAM_INT);
        foreach ($params as $key => $val) {
            $stmt->bindValue(':'.$key, $val);
        }
        $stmt->execute();
        $data = $stmt->fetchAll();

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
     * Busca un funcionario por el ID de usuario de sistema vinculado
     */
    public function findByUsuarioId($usuario_id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE usuario_id = :uid LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['uid' => $usuario_id]);
        return $stmt->fetch();
    }
}

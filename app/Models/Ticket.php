<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Ticket extends Model
{
    protected $table = 'tickets';
    protected $fillable = [
        'funcionario_id', 'activo_id', 'asunto', 'descripcion', 'evidencia_funcionario',
        'prioridad', 'estado', 'usuario_asignado_id', 
        'respuesta_tecnica', 'evidencia_tecnico', 'fecha_cierre'
    ];

    /**
     * Obtiene los tickets con información relacionada
     */
    public function getForDataTable($start, $length, $search, $filters = [])
    {
        $params = [];
        $where = " WHERE 1=1";

        if (!empty($search)) {
            $where .= " AND (t.asunto LIKE :search OR t.descripcion LIKE :search OR f.nombre LIKE :search)";
            $params['search'] = "%$search%";
        }

        if (!empty($filters['estado'])) {
            $where .= " AND t.estado = :estado";
            $params['estado'] = $filters['estado'];
        }

        if (!empty($filters['funcionario_id'])) {
            $where .= " AND t.funcionario_id = :fid";
            $params['fid'] = $filters['funcionario_id'];
        }

        // Conteo filtrado
        $sqlFiltered = "SELECT COUNT(*) FROM {$this->table} t 
                        JOIN funcionarios f ON t.funcionario_id = f.id 
                        {$where}";
        $stmtFiltered = $this->db->prepare($sqlFiltered);
        $stmtFiltered->execute($params);
        $recordsFiltered = $stmtFiltered->fetchColumn();

        // Datos paginados
        $sql = "SELECT t.*, f.nombre as funcionario_nombre, a.nombre as activo_nombre, u.nombre as tecnico_nombre 
                FROM {$this->table} t 
                JOIN funcionarios f ON t.funcionario_id = f.id 
                LEFT JOIN activos a ON t.activo_id = a.id 
                LEFT JOIN usuarios u ON t.usuario_asignado_id = u.id 
                {$where} 
                ORDER BY t.created_at DESC LIMIT :start, :length";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
        $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
        foreach ($params as $key => $val) {
            $stmt->bindValue(':'.$key, $val);
        }
        
        $stmt->execute();
        $data = $stmt->fetchAll();

        // Conteo total
        $stmtTotal = $this->db->prepare("SELECT COUNT(*) FROM {$this->table}");
        $stmtTotal->execute();
        $recordsTotal = $stmtTotal->fetchColumn();

        return [
            'total' => $recordsTotal,
            'filtered' => $recordsFiltered,
            'data' => $data
        ];
    }
}

<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Mantenimiento extends Model
{
    protected $table = 'mantenimientos';
    protected $fillable = [
        'activo_id', 'usuario_id', 'tipo', 'estado', 'descripcion', 
        'costo', 'evidencia_url', 'fecha_mantenimiento', 'proximo_mantenimiento',
        'firma_funcionario', 'firma_responsable', 'acta_pdf'
    ];

    /**
     * Obtiene mantenimientos con relaciones para DataTables
     */
    public function getForDataTable($start, $length, $search)
    {
        $params = [];
        $where = "";

        if (!empty($search)) {
            $where = " WHERE a.nombre LIKE :search 
                      OR a.codigo_inventario LIKE :search 
                      OR m.tipo LIKE :search 
                      OR m.estado LIKE :search 
                      OR u.nombre LIKE :search";
            $params['search'] = "%$search%";
        }

        // Conteo filtrado
        $sqlFiltered = "SELECT COUNT(*) FROM {$this->table} m 
                        JOIN activos a ON m.activo_id = a.id 
                        JOIN usuarios u ON m.usuario_id = u.id 
                        {$where}";
        $stmtFiltered = $this->db->prepare($sqlFiltered);
        $stmtFiltered->execute($params);
        $recordsFiltered = $stmtFiltered->fetchColumn();

        // Datos paginados
        $sql = "SELECT m.*, a.nombre as activo_nombre, a.codigo_inventario, u.nombre as tecnico_nombre 
                FROM {$this->table} m 
                JOIN activos a ON m.activo_id = a.id 
                JOIN usuarios u ON m.usuario_id = u.id 
                {$where} 
                ORDER BY m.fecha_mantenimiento DESC, m.id DESC LIMIT :start, :length";
        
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

<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Baja extends Model
{
    protected $table = 'bajas';
    protected $fillable = [
        'activo_id', 'usuario_id', 'fecha_baja', 'motivo', 
        'descripcion', 'evidencia_url', 'firma_tecnico', 'acta_pdf'
    ];

    /**
     * Obtiene las bajas con información del activo y usuario
     */
    public function getForDataTable($start, $length, $search)
    {
        $params = [];
        $where = "";

        if (!empty($search)) {
            $where = " WHERE a.nombre LIKE :search 
                      OR a.codigo_inventario LIKE :search 
                      OR b.motivo LIKE :search 
                      OR u.nombre LIKE :search";
            $params['search'] = "%$search%";
        }

        $sqlFiltered = "SELECT COUNT(*) FROM {$this->table} b 
                        JOIN activos a ON b.activo_id = a.id 
                        JOIN usuarios u ON b.usuario_id = u.id 
                        {$where}";
        $stmtFiltered = $this->db->prepare($sqlFiltered);
        $stmtFiltered->execute($params);
        $recordsFiltered = $stmtFiltered->fetchColumn();

        $sql = "SELECT b.*, a.nombre as activo_nombre, a.codigo_inventario, u.nombre as usuario_nombre 
                FROM {$this->table} b 
                JOIN activos a ON b.activo_id = a.id 
                JOIN usuarios u ON b.usuario_id = u.id 
                {$where} 
                ORDER BY b.fecha_baja DESC LIMIT :start, :length";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
        $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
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
}

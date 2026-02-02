<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Activo extends Model
{
    protected $table = 'activos';
    protected $fillable = [
        'codigo_inventario', 'nombre', 'marca', 'modelo', 'serial', 
        'categoria_id', 'ubicacion_id', 'estado', 'fecha_compra', 
        'precio', 'especificaciones', 'notas', 'firma_hoja_vida', 'hoja_vida_pdf'
    ];

    /**
     * Obtiene activos con sus relaciones para DataTables
     */
    public function getForDataTable($start, $length, $search)
    {
        $params = [];
        $where = "";

        if (!empty($search)) {
            $where = " WHERE a.nombre LIKE :search 
                      OR a.codigo_inventario LIKE :search 
                      OR a.serial LIKE :search 
                      OR c.nombre LIKE :search 
                      OR u.nombre LIKE :search";
            $params['search'] = "%$search%";
        }

        // Conteo filtrado
        $sqlFiltered = "SELECT COUNT(*) FROM {$this->table} a 
                        LEFT JOIN categorias c ON a.categoria_id = c.id 
                        LEFT JOIN ubicaciones u ON a.ubicacion_id = u.id 
                        {$where}";
        $stmtFiltered = $this->db->prepare($sqlFiltered);
        $stmtFiltered->execute($params);
        $recordsFiltered = $stmtFiltered->fetchColumn();

        // Datos paginados
        $sql = "SELECT a.*, c.nombre as categoria_nombre, c.icono as categoria_icono, u.nombre as ubicacion_nombre 
                FROM {$this->table} a 
                LEFT JOIN categorias c ON a.categoria_id = c.id 
                LEFT JOIN ubicaciones u ON a.ubicacion_id = u.id 
                {$where} 
                ORDER BY a.id DESC LIMIT :start, :length";
        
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

    /**
     * Obtiene la hoja de vida completa de un activo (incluyendo mantenimientos)
     */
    public function getFullHistory($id)
    {
        $activo = $this->db->prepare("
            SELECT a.*, c.nombre as categoria_nombre, u.nombre as ubicacion_nombre 
            FROM activos a 
            LEFT JOIN categorias c ON a.categoria_id = c.id 
            LEFT JOIN ubicaciones u ON a.ubicacion_id = u.id 
            WHERE a.id = :id
        ");
        $activo->execute(['id' => $id]);
        $data = $activo->fetch();

        if ($data) {
            $mantenimientos = $this->db->prepare("
                SELECT m.*, us.nombre as tecnico_nombre 
                FROM mantenimientos m 
                JOIN usuarios us ON m.usuario_id = us.id 
                WHERE m.activo_id = :id 
                ORDER BY m.fecha_mantenimiento DESC
            ");
            $mantenimientos->execute(['id' => $id]);
            $data['mantenimientos'] = $mantenimientos->fetchAll();
        }

        return $data;
    }
}

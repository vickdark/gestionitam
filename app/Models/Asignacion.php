<?php

namespace App\Models;

use App\Core\Model;

class Asignacion extends Model
{
    protected $table = 'asignaciones';
    protected $fillable = [
        'activo_id', 'funcionario_id', 'usuario_id', 'fecha_entrega', 
        'fecha_asignacion', 'fecha_devolucion', 'estado', 'observaciones',
        'software_instalado', 'especificaciones_entrega', 
        'notas_responsabilidad', 'firma_funcionario', 'firma_entrega', 'acta_pdf',
        'firma_devolucion_funcionario', 'firma_devolucion_entrega', 'acta_devolucion_pdf', 'observaciones_devolucion'
    ];

    /**
     * Finaliza la asignación actual de un activo
     */
    public function finalizarAsignacionActiva($activo_id)
    {
        $sql = "UPDATE {$this->table} SET estado = 'Finalizada', fecha_devolucion = NOW() WHERE activo_id = :activo_id AND estado = 'Vigente'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['activo_id' => $activo_id]);
    }

    /**
     * Obtiene el historial de asignaciones de un activo
     */
    public function getHistorial($activo_id)
    {
        $sql = "SELECT a.*, f.nombre as funcionario_nombre, f.cargo, f.dependencia, u.nombre as usuario_nombre
                FROM {$this->table} a
                JOIN funcionarios f ON a.funcionario_id = f.id
                JOIN usuarios u ON a.usuario_id = u.id
                WHERE a.activo_id = :activo_id
                ORDER BY a.fecha_asignacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['activo_id' => $activo_id]);
        return $stmt->fetchAll();
    }
}

<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Funcionario;
use App\Models\Asignacion;
use App\Models\Mantenimiento;

class DocumentoController extends Controller
{
    /**
     * Muestra la bandeja de documentos pendientes por firmar
     */
    public function bandeja()
    {
        $usuarioId = $_SESSION['user_id'];
        $fModel = new Funcionario();
        $funcionario = $fModel->findByUsuarioId($usuarioId);
        
        $asignacionModel = new Asignacion();
        $mantenimientoModel = new Mantenimiento();
        
        $pendientesAsignaciones = [];
        $pendientesMantenimientos = [];
        
        if ($funcionario) {
            // Lógica para FUNCIONARIO (Receptor/Custodio)
            $funcionarioId = $funcionario['id'];
            
            // 1. Asignaciones que debe firmar el RECIBIDOR (funcionario_id)
            $sqlAsignaciones = "SELECT a.*, act.nombre as activo_nombre, act.codigo_inventario 
                                FROM asignaciones a 
                                JOIN activos act ON a.activo_id = act.id 
                                WHERE a.funcionario_id = :fid AND a.firma_funcionario IS NULL AND a.estado = 'Vigente'";
            $asigsF = $asignacionModel->query($sqlAsignaciones, ['fid' => $funcionarioId])->fetchAll();
            foreach ($asigsF as $a) {
                $a['rol_firma'] = 'receptor'; // Debe firmar como quien recibe
                $pendientesAsignaciones[] = $a;
            }
            
            // 2. Mantenimientos que debe firmar el funcionario custodio
            $sqlMantenimientos = "SELECT m.*, act.nombre as activo_nombre, act.codigo_inventario 
                                  FROM mantenimientos m 
                                  JOIN activos act ON m.activo_id = act.id 
                                  WHERE m.firma_funcionario IS NULL AND act.id IN (
                                      SELECT activo_id FROM asignaciones WHERE funcionario_id = :fid AND estado = 'Vigente'
                                  )";
            $mantsF = $mantenimientoModel->query($sqlMantenimientos, ['fid' => $funcionarioId])->fetchAll();
            foreach ($mantsF as $m) {
                $m['rol_firma'] = 'custodio';
                $pendientesMantenimientos[] = $m;
            }

            // 3. Devoluciones que debe firmar el funcionario (Devuelve)
            $sqlDevFunc = "SELECT a.*, act.nombre as activo_nombre, act.codigo_inventario 
                           FROM asignaciones a 
                           JOIN activos act ON a.activo_id = act.id 
                           WHERE a.funcionario_id = :fid AND a.estado = 'Vigente' 
                           AND a.firma_devolucion_funcionario IS NULL 
                           AND (a.firma_devolucion_entrega IS NOT NULL OR a.observaciones_devolucion IS NOT NULL)";
            $devsF = $asignacionModel->query($sqlDevFunc, ['fid' => $funcionarioId])->fetchAll();
            foreach ($devsF as $d) {
                $d['rol_firma'] = 'devolucion_funcionario';
                $pendientesAsignaciones[] = $d;
            }
        }

        // Lógica para USUARIO DE SISTEMA (Emisor/Técnico)
        // Documentos que el usuario actual CREÓ pero no ha firmado como "Entrega" o "Responsable"
        
        // 1. Asignaciones donde soy el que entrega (usuario_id) y me falta mi firma (firma_entrega)
        $sqlAsigEntrega = "SELECT a.*, act.nombre as activo_nombre, act.codigo_inventario, f.nombre as funcionario_nombre
                           FROM asignaciones a 
                           JOIN activos act ON a.activo_id = act.id 
                           JOIN funcionarios f ON a.funcionario_id = f.id
                           WHERE a.usuario_id = :uid AND a.firma_entrega IS NULL AND a.estado = 'Vigente'";
        $asigsE = $asignacionModel->query($sqlAsigEntrega, ['uid' => $usuarioId])->fetchAll();
        foreach ($asigsE as $a) {
            $a['rol_firma'] = 'responsable_entrega';
            $pendientesAsignaciones[] = $a;
        }

        // 2. Devoluciones donde yo soy el responsable IT (usuario_id) y falta mi firma de recepción (firma_devolucion_entrega)
        $sqlDevEntrega = "SELECT a.*, act.nombre as activo_nombre, act.codigo_inventario, f.nombre as funcionario_nombre
                          FROM asignaciones a 
                          JOIN activos act ON a.activo_id = act.id 
                          JOIN funcionarios f ON a.funcionario_id = f.id
                          WHERE a.usuario_id = :uid AND a.estado = 'Vigente' 
                          AND a.firma_devolucion_entrega IS NULL 
                          AND (a.firma_devolucion_funcionario IS NOT NULL OR a.observaciones_devolucion IS NOT NULL)";
        $devsE = $asignacionModel->query($sqlDevEntrega, ['uid' => $usuarioId])->fetchAll();
        foreach ($devsE as $d) {
            $d['rol_firma'] = 'devolucion_it';
            $pendientesAsignaciones[] = $d;
        }

        // 3. Mantenimientos donde yo soy el técnico (usuario_id) y falta mi firma (firma_responsable)
        $sqlMantTecnico = "SELECT m.*, act.nombre as activo_nombre, act.codigo_inventario 
                           FROM mantenimientos m 
                           JOIN activos act ON m.activo_id = act.id 
                           WHERE m.usuario_id = :uid AND m.firma_responsable IS NULL";
        $mantsT = $mantenimientoModel->query($sqlMantTecnico, ['uid' => $usuarioId])->fetchAll();
        foreach ($mantsT as $m) {
            $m['rol_firma'] = 'tecnico';
            $pendientesMantenimientos[] = $m;
        }

        // 3. Hojas de Vida (Activos) pendientes de firma técnica
        // Solo para usuarios que NO son funcionarios vinculados (Admins/Técnicos puros) o si tienen el rol adecuado
        $pendientesHojasVida = [];
        if (!$funcionario) {
            $sqlHV = "SELECT * FROM activos WHERE firma_hoja_vida IS NULL ORDER BY fecha_compra DESC";
            $pendientesHojasVida = $asignacionModel->query($sqlHV)->fetchAll(); // Usando bypass de query
        }
        
        return $this->view('documentos/bandeja', [
            'title' => 'Mis Documentos',
            'asignaciones' => $pendientesAsignaciones,
            'mantenimientos' => $pendientesMantenimientos,
            'hojas_vida' => $pendientesHojasVida,
            'funcionario' => $funcionario
        ]);
    }
}

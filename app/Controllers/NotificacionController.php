<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Mailer;
use App\Models\Funcionario;
use App\Models\Asignacion;
use App\Models\Mantenimiento;
use App\Models\Activo;

class NotificacionController extends Controller
{
    /**
     * Envía recordatorios por correo a los funcionarios con documentos pendientes
     */
    public function recordarPendientes()
    {
        // Esta función puede ser ejecutada por cualquier usuario autenticado del dashboard
        // El AuthMiddleware ya verifica que esté logueado
        
        try {
            // 1. Obtener todos los funcionarios con su email
            $fModel = new Funcionario();
            $funcionarios = $fModel->all();
            
            $enviados = 0;
            $errores = 0;

            foreach ($funcionarios as $f) {
                if (empty($f['email'])) continue;

                // Buscar documentos pendientes para este funcionario
                // a. Asignaciones pendientes de su firma
                $sqlAsigs = "SELECT COUNT(*) FROM asignaciones WHERE funcionario_id = :fid AND firma_funcionario IS NULL AND estado = 'Vigente'";
                $stmtA = $fModel->query($sqlAsigs, ['fid' => $f['id']]);
                $countA = $stmtA->fetchColumn();

                // b. Mantenimientos de sus activos pendientes de firma
                $sqlMants = "SELECT COUNT(*) FROM mantenimientos m 
                             JOIN activos act ON m.activo_id = act.id 
                             WHERE m.firma_funcionario IS NULL AND act.id IN (
                                 SELECT activo_id FROM asignaciones WHERE funcionario_id = :fid AND estado = 'Vigente'
                             )";
                $stmtM = $fModel->query($sqlMants, ['fid' => $f['id']]);
                $countM = $stmtM->fetchColumn();

                if ($countA > 0 || $countM > 0) {
                    $total = $countA + $countM;
                    $subject = "🔔 Recordatorio: Tienes {$total} documentos pendientes por firmar";
                    
                    $body = "
                        <div style='font-family: sans-serif; padding: 20px; color: #333;'>
                            <h2 style='color: #4f46e5;'>Hola, {$f['nombre']}</h2>
                            <p>Te informamos que tienes documentos electrónicos pendientes de firma en el sistema <b>Gestión ITAM</b>:</p>
                            <ul>
                                " . ($countA > 0 ? "<li><b>{$countA}</b> Acta(s) de Entrega de equipo.</li>" : "") . "
                                " . ($countM > 0 ? "<li><b>{$countM}</b> Reporte(s) de Mantenimiento.</li>" : "") . "
                            </ul>
                            <p>Por favor, ingresa al sistema para legalizar estos documentos:</p>
                            <div style='margin: 30px 0;'>
                                <a href='" . url('mis-documentos') . "' style='background: #4f46e5; color: white; padding: 12px 25px; text-decoration: none; border-radius: 8px; font-weight: bold;'>Ir a mi Bandeja de Documentos</a>
                            </div>
                            <p style='font-size: 0.8em; color: #666;'>Este es un mensaje automático, por favor no respondas a este correo.</p>
                        </div>
                    ";

                    if (Mailer::send($f['email'], $subject, $body)) {
                        $enviados++;
                    } else {
                        $errores++;
                    }
                }
            }

            $this->json([
                'success' => true, 
                'message' => "Proceso completado. Enviados: {$enviados}, Errores: {$errores}",
                'detalles' => ['enviados' => $enviados, 'errores' => $errores]
            ]);

        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}

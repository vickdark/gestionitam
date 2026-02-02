<?php
// Template PDF Hoja de Vida
$specs = json_decode($activo['especificaciones'], true) ?: [];
$fechaImpresion = date('d/m/Y H:i');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #b91c1c; padding-bottom: 10px; }
        .title { font-size: 18px; font-weight: bold; text-transform: uppercase; color: #b91c1c; margin: 0; }
        .subtitle { font-size: 12px; color: #666; margin: 5px 0; }
        
        .section-title { 
            background-color: #f3f4f6; 
            padding: 5px 10px; 
            font-weight: bold; 
            border-left: 4px solid #b91c1c;
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 13px;
        }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { padding: 6px; border: 1px solid #e5e7eb; text-align: left; vertical-align: top; }
        th { background-color: #f9fafb; font-weight: bold; color: #374151; width: 30%; }
        
        .badge { 
            padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: bold; 
            display: inline-block;
        }
        .badge-success { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        
        .signature-box { margin-top: 50px; text-align: center; page-break-inside: avoid; }
        .signature-img { max-height: 100px; max-width: 250px; border-bottom: 1px solid #ccc; margin-bottom: 5px; }
        
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 9px; color: #9ca3af; text-align: center; border-top: 1px solid #e5e7eb; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Hoja de Vida de Activo Tecnológico</h1>
        <p class="subtitle">Departamento de Infraestructura TI - Gestión de Activos</p>
        <p style="font-size: 10px; margin-top: 5px;">Generado el: <?= $fechaImpresion ?></p>
    </div>

    <!-- Informacion General -->
    <div class="section-title">1. Identificación del Equipo</div>
    <table>
        <tr>
            <th>Código Inventario</th>
            <td style="font-size: 14px; font-weight: bold;"><?= $activo['codigo_inventario'] ?></td>
        </tr>
        <tr>
            <th>Nombre del Recurso</th>
            <td><?= $activo['nombre'] ?></td>
        </tr>
        <tr>
            <th>Estado Actual</th>
            <td><span class="badge badge-success"><?= $activo['estado'] ?? 'Activo' ?></span></td>
        </tr>
        <tr>
            <th>Categoría</th>
            <td><?= $activo['categoria_nombre'] ?? 'General' ?></td>
        </tr>
        <tr>
            <th>Ubicación</th>
            <td><?= $activo['ubicacion_nombre'] ?? 'No asignada' ?></td>
        </tr>
    </table>

    <table>
        <tr>
            <th>Marca</th>
            <td><?= $activo['marca'] ?></td>
            <th>Modelo</th>
            <td><?= $activo['modelo'] ?></td>
        </tr>
        <tr>
            <th>Serial (S/N)</th>
            <td colspan="3" style="font-family: monospace;"><?= $activo['serial'] ?></td>
        </tr>
        <tr>
            <th>Fecha Compra</th>
            <td><?= $activo['fecha_compra'] ?></td>
            <th>Valor Libros</th>
            <td>$<?= number_format($activo['precio'] ?? 0, 0) ?></td>
        </tr>
    </table>

    <!-- Especificaciones -->
    <div class="section-title">2. Especificaciones Técnicas</div>
    <?php if(!empty($specs)): ?>
    <table>
        <?php foreach(array_chunk($specs, 2, true) as $chunk): ?>
        <tr>
            <?php foreach($chunk as $label => $val): ?>
                <th><?= ucfirst($label) ?></th>
                <td><?= $val ?></td>
            <?php endforeach; ?>
            <?php if(count($chunk) < 2): ?><th></th><td></td><?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
        <p style="font-style: italic; color: #666; padding: 10px;">No se registraron especificaciones detalladas.</p>
    <?php endif; ?>

    <!-- Mantenimientos -->
    <div class="section-title">3. Historial de Mantenimientos</div>
    <table>
        <thead>
            <tr style="background-color: #f3f4f6;">
                <th style="width: 20%;">Fecha</th>
                <th style="width: 15%;">Tipo</th>
                <th style="width: 25%;">Técnico</th>
                <th style="width: 40%;">Detalle</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($activo['mantenimientos'])): foreach($activo['mantenimientos'] as $mant): ?>
            <tr>
                <td><?= $mant['fecha_mantenimiento'] ?></td>
                <td><?= $mant['tipo'] ?></td>
                <td><?= $mant['tecnico_nombre'] ?></td>
                <td><?= $mant['descripcion'] ?></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="4" style="text-align: center; color: #666;">Sin historial de mantenimientos.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Asignaciones Recientes -->
    <div class="section-title">4. Trazabilidad de Custodia (Últimos 5 movimientos)</div>
    <table>
        <thead>
            <tr style="background-color: #f3f4f6;">
                <th>Fecha Entrega</th>
                <th>Funcionario / Responsable</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($activo['asignaciones'])): 
                $last5 = array_slice($activo['asignaciones'], 0, 5);
                foreach($last5 as $asig): ?>
            <tr>
                <td><?= $asig['fecha_asignacion'] ?></td>
                <td>
                    <b><?= $asig['funcionario_nombre'] ?></b><br>
                    <small><?= $asig['cargo'] ?></small>
                </td>
                <td><?= $asig['estado'] ?></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="3" style="text-align: center; color: #666;">Sin movimientos registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="signature-box">
        <?php if(!empty($activo['firma_hoja_vida'])): ?>
            <p style="margin-bottom: 5px;">Documento validado digitalmente por:</p>
            <img src="<?= $activo['firma_hoja_vida'] ?>" class="signature-img">
            <p><strong>Responsable de Infraestrutura / Auditor</strong></p>
        <?php else: ?>
            <p style="margin-top: 50px; border-top: 1px solid #ccc; width: 60%; margin-left: auto; margin-right: auto; padding-top: 5px;">
                Firma Responsable IT
            </p>
        <?php endif; ?>
    </div>

    <div class="footer">
        Documento generado automáticamente por Sistema de Gestión IT - Página 1/1
    </div>
</body>
</html>

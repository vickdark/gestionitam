<?php
// Template PDF Acta Mantenimiento
$fechaImpresion = date('d/m/Y H:i');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 16px; font-weight: bold; text-transform: uppercase; margin: 0; }
        
        .box { border: 1px solid #ccc; padding: 10px; margin-bottom: 15px; background-color: #f9fafb; }
        .box-title { font-weight: bold; border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 5px; font-size: 13px; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 5px; }
        th { width: 30%; font-weight: bold; color: #555; }
        
        .signatures { margin-top: 50px; width: 100%; }
        .sig-col { width: 45%; float: left; text-align: center; }
        .sig-col img { max-height: 80px; max-width: 90%; margin-bottom: 5px; border-bottom: 1px solid #333; }
        .sig-col p { margin: 5px 0; font-weight: bold; font-size: 11px; }
        
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 9px; text-align: center; color: #999; border-top: 1px solid #eee; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Acta de Mantenimiento / Soporte Técnico</h1>
        <p>Orden de Servicio #<?= str_pad($m['id'], 6, '0', STR_PAD_LEFT) ?></p>
    </div>

    <div class="box">
        <div class="box-title">1. Información del Activo</div>
        <table>
            <tr>
                <th>Código Inventario:</th>
                <td><b><?= $m['codigo_inventario'] ?></b></td>
            </tr>
            <tr>
                <th>Nombre Activo:</th>
                <td><?= $m['activo_nombre'] ?></td>
            </tr>
            <tr>
                <th>Modelo / Serial:</th>
                <td><?= $m['modelo'] ?> (SN: <?= $m['serial'] ?>)</td>
            </tr>
            <tr>
                <th>Marca:</th>
                <td><?= $m['marca'] ?></td>
            </tr>
        </table>
    </div>

    <div class="box">
        <div class="box-title">2. Detalle del Servicio</div>
        <table>
            <tr>
                <th>Fecha Servicio:</th>
                <td><?= $m['fecha_mantenimiento'] ?></td>
            </tr>
            <tr>
                <th>Tipo Mantenimiento:</th>
                <td><?= $m['tipo'] ?></td>
            </tr>
            <tr>
                <th>Estado Orden:</th>
                <td><?= $m['estado'] ?></td>
            </tr>
            <tr>
                <th>Técnico Asignado:</th>
                <td><?= $m['tecnico_nombre'] ?> (<?= $m['tecnico_email'] ?>)</td>
            </tr>
        </table>
        <div style="margin-top: 10px; border-top: 1px solid #eee; padding-top: 5px;">
            <b>Descripción del Trabajo / Hallazgos:</b><br>
            <p style="white-space: pre-wrap; margin-top: 5px;"><?= $m['descripcion'] ?></p>
        </div>
        <?php if($m['evidencia_url']): ?>
        <div style="margin-top: 5px; font-size: 10px; color: #666;">
            * Existe evidencia digital adjunta a esta orden en el sistema.
        </div>
        <?php endif; ?>
    </div>

    <div class="signatures">
        <div class="sig-col">
            <?php if(!empty($m['firma_funcionario'])): ?>
                <img src="<?= $m['firma_funcionario'] ?>">
            <?php else: ?>
                <div style="height: 50px; border-bottom: 1px solid #333;"></div>
            <?php endif; ?>
            <p>Firma Técnico IT</p>
            <span style="font-size: 10px;"><?= $m['tecnico_nombre'] ?></span>
        </div>
        
        <div class="sig-col" style="float: right;">
            <?php if(!empty($m['firma_responsable'])): ?>
                <img src="<?= $m['firma_responsable'] ?>">
            <?php else: ?>
                <div style="height: 50px; border-bottom: 1px solid #333;"></div>
            <?php endif; ?>
            <p>Firma Responsable (Recibido)</p>
            <span style="font-size: 10px;">Usuario / Cliente</span>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="footer">
        Generado el <?= $fechaImpresion ?> - Sistema de Gestión de Infraestructura
    </div>
</body>
</html>

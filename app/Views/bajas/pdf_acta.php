<?php
$fechaImpresion = date('d/m/Y H:i');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #dc2626; padding-bottom: 10px; }
        .title { font-size: 18px; font-weight: bold; text-transform: uppercase; color: #dc2626; margin: 0; }
        .subtitle { font-size: 12px; color: #666; margin: 5px 0; }
        .section-title { background-color: #f3f4f6; padding: 5px 10px; font-weight: bold; border-left: 4px solid #dc2626; margin-top: 20px; margin-bottom: 10px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { padding: 6px; border: 1px solid #e5e7eb; text-align: left; vertical-align: top; }
        th { background-color: #f9fafb; font-weight: bold; color: #374151; width: 30%; }
        .signature-box { margin-top: 40px; text-align: center; page-break-inside: avoid; }
        .signature-img { max-height: 100px; max-width: 250px; border-bottom: 1px solid #ccc; margin-bottom: 5px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 9px; color: #9ca3af; text-align: center; border-top: 1px solid #e5e7eb; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Acta de Baja de Activo Tecnológico</h1>
        <p class="subtitle">Departamento de Infraestructura TI - Gestión de Activos</p>
        <p style="font-size: 10px; margin-top: 5px;">Generado el: <?= $fechaImpresion ?></p>
    </div>

    <div class="section-title">1. Identificación del Equipo</div>
    <table>
        <tr><th>Código Inventario</th><td style="font-size: 14px; font-weight: bold;"><?= $baja['codigo_inventario'] ?></td></tr>
        <tr><th>Nombre del Recurso</th><td><?= $baja['activo_nombre'] ?></td></tr>
        <tr><th>Marca / Modelo</th><td><?= $baja['marca'] ?> / <?= $baja['modelo'] ?></td></tr>
        <tr><th>Serial</th><td style="font-family: monospace;"><?= $baja['serial'] ?></td></tr>
    </table>

    <div class="section-title">2. Datos de Baja</div>
    <table>
        <tr><th>Fecha de Baja</th><td><?= $baja['fecha_baja'] ?></td></tr>
        <tr><th>Motivo</th><td><?= $baja['motivo'] ?></td></tr>
        <tr><th>Evidencia</th><td><?= $baja['evidencia_url'] ?: 'No aplica' ?></td></tr>
    </table>

    <div class="section-title">3. Observaciones Técnicas</div>
    <table>
        <tr><td><?= nl2br($baja['descripcion'] ?: 'Sin observaciones') ?></td></tr>
    </table>

    <div class="signature-box">
        <p style="margin-bottom: 5px;">Responsable Técnico</p>
        <?php if(!empty($baja['firma_tecnico'])): ?>
            <img src="<?= $baja['firma_tecnico'] ?>" class="signature-img">
        <?php else: ?>
            <p style="margin-top: 40px; border-top: 1px solid #ccc; width: 60%; margin-left: auto; margin-right: auto; padding-top: 5px;">Firma Técnica</p>
        <?php endif; ?>
        <p><strong><?= $baja['usuario_nombre'] ?></strong></p>
    </div>

    <div class="footer">
        Documento generado automáticamente por Sistema de Gestión IT - Página 1/1
    </div>
</body>
</html>
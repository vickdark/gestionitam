<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Devolución #<?= $acta['id'] ?></title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; line-height: 1.5; color: #333; }
        .header { border-bottom: 2px solid #dc2626; padding-bottom: 10px; margin-bottom: 20px; display: table; width: 100%; }
        .header-left { display: table-cell; vertical-align: middle; }
        .header-right { display: table-cell; text-align: right; vertical-align: middle; }
        h1 { margin: 0; font-size: 18px; text-transform: uppercase; color: #dc2626; }
        .box { border: 1px solid #ddd; padding: 10px; margin-bottom: 15px; background: #fff5f5; }
        .box h3 { margin: 0 0 10px 0; font-size: 14px; border-bottom: 1px solid #eba0a0; padding-bottom: 5px; color: #991b1b; }
        .row { display: table; width: 100%; }
        .col { display: table-cell; width: 50%; padding-right: 10px; vertical-align: top; }
        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        th, td { padding: 4px; border-bottom: 1px solid #eee; text-align: left; }
        th { width: 40%; color: #666; font-weight: normal; }
        .signatures { margin-top: 50px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 10px; text-align: center; border-top: 1px solid #ddd; padding-top: 5px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <h1>Acta de Devolución y Paz y Salvo</h1>
            <div>Retorno de Responsabilidad Tecnológica</div>
        </div>
        <div class="header-right">
            <strong>ID ACTA:</strong> <?= str_pad($acta['id'], 6, '0', STR_PAD_LEFT) ?><br>
            <strong>Fecha Devolución:</strong> <?= date('d/m/Y') ?>
        </div>
    </div>

    <!-- Información del Funcionario -->
    <div class="box">
        <h3>Funcionario (Quien Devuelve)</h3>
        <div class="row">
            <div class="col">
                <table>
                    <tr><th>Nombre:</th><td><?= $acta['funcionario_nombre'] ?></td></tr>
                    <tr><th>Identificación:</th><td><?= $acta['identificacion'] ?></td></tr>
                </table>
            </div>
            <div class="col">
                <table>
                    <tr><th>Cargo:</th><td><?= $acta['cargo'] ?></td></tr>
                    <tr><th>Email:</th><td><?= $acta['email'] ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Información del Activo -->
    <div class="box" style="background: #f9f9f9; border-color: #ddd;">
        <h3>Equipo Retornado</h3>
        <div class="row">
            <div class="col">
                <table>
                    <tr><th>Código Inventario:</th><td><?= $acta['codigo_inventario'] ?></td></tr>
                    <tr><th>Tipo / Equipo:</th><td><?= $acta['activo_nombre'] ?></td></tr>
                </table>
            </div>
            <div class="col">
                <table>
                    <tr><th>Marca:</th><td><?= $acta['marca'] ?></td></tr>
                    <tr><th>Serial:</th><td><?= $acta['serial'] ?></td></tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="box">
        <h3>Estado de Recepción</h3>
        <strong>Fecha de Recepción:</strong> <?= date('d/m/Y H:i A') ?><br>
        <strong>Observaciones:</strong><br>
        <?= nl2br($acta['observaciones_devolucion'] ?: 'Equipo recibido sin novedades reportadas.') ?>
    </div>

    <div style="margin: 20px 0; font-size: 11px; text-align: justify; color: #555;">
        <strong>Certificación de Paz y Salvo:</strong><br>
        Con la firma del presente documento, el funcionario hace entrega formal del activo tecnológico descrito, descargando su responsabilidad sobre el mismo. El área de Infraestructura TI recibe el equipo y valida su reingreso al inventario disponible.
    </div>

    <div class="signatures">
        <table width="100%">
            <tr>
                <td width="45%" align="center" style="vertical-align: bottom;">
                    <?php if(!empty($acta['firma_devolucion_funcionario'])): ?>
                        <img src="<?= $acta['firma_devolucion_funcionario'] ?>" style="height: 90px; width: auto; display: block; margin: 0 auto -20px auto;">
                    <?php else: ?>
                        <div style="height: 90px;"></div>
                    <?php endif; ?>
                    <div style="border-top: 1px solid #333; margin: 0 10px; padding-top: 5px;">
                        <strong style="text-transform: uppercase;"><?= $acta['funcionario_nombre'] ?></strong><br>
                        <span style="font-size: 10px; color: #666;">FUNCIONARIO (ENTREGA)</span>
                    </div>
                </td>
                
                <td width="10%"></td>

                <td width="45%" align="center" style="vertical-align: bottom;">
                    <?php if(!empty($acta['firma_devolucion_entrega'])): ?>
                        <img src="<?= $acta['firma_devolucion_entrega'] ?>" style="height: 90px; width: auto; display: block; margin: 0 auto -20px auto;">
                    <?php else: ?>
                        <div style="height: 90px;"></div>
                    <?php endif; ?>
                    <div style="border-top: 1px solid #333; margin: 0 10px; padding-top: 5px;">
                        <strong>INFRAESTRUCTURA TI</strong><br>
                        <span style="font-size: 10px; color: #666;">RECIBIDO (SATISFACCIÓN)</span>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Documento de Paz y Salvo - Sistema de Gestión de Activos IT
    </div>
</body>
</html>

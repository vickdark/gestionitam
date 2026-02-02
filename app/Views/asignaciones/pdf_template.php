<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Entrega #<?= $acta['id'] ?></title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; line-height: 1.5; color: #333; }
        .header { border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; display: table; width: 100%; }
        .header-left { display: table-cell; vertical-align: middle; }
        .header-right { display: table-cell; text-align: right; vertical-align: middle; }
        h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .box { border: 1px solid #ddd; padding: 10px; margin-bottom: 15px; background: #f9f9f9; }
        .box h3 { margin: 0 0 10px 0; font-size: 14px; border-bottom: 1px solid #ccc; padding-bottom: 5px; color: #444; }
        .row { display: table; width: 100%; }
        .col { display: table-cell; width: 50%; padding-right: 10px; vertical-align: top; }
        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        th, td { padding: 4px; border-bottom: 1px solid #eee; text-align: left; }
        th { width: 40%; color: #666; font-weight: normal; }
        .signatures { margin-top: 40px; }
        .sig-box { float: left; width: 45%; margin-right: 5%; text-align: center; border-top: 1px solid #333; padding-top: 10px; }
        .sig-box img { max-height: 80px; display: block; margin: 0 auto 10px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 10px; text-align: center; border-top: 1px solid #ddd; padding-top: 5px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <h1>Acta de Entrega de Equipos</h1>
            <div>Entrega de Responsabilidad Tecnológica</div>
        </div>
        <div class="header-right">
            <strong>ID ACTA:</strong> <?= str_pad($acta['id'], 6, '0', STR_PAD_LEFT) ?><br>
            <strong>Fecha:</strong> <?= date('d/m/Y') ?>
        </div>
    </div>

    <!-- Información del Funcionario -->
    <div class="box">
        <h3>Datos del Funcionario (Custodio)</h3>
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
    <div class="box">
        <h3>Detalles del Activo Tecnológico</h3>
        <div class="row">
            <div class="col">
                <table>
                    <tr><th>Código Inventario:</th><td><?= $acta['codigo_inventario'] ?></td></tr>
                    <tr><th>Tipo / Equipo:</th><td><?= $acta['activo_nombre'] ?></td></tr>
                    <tr><th>Marca:</th><td><?= $acta['marca'] ?></td></tr>
                </table>
            </div>
            <div class="col">
                <table>
                    <tr><th>Modelo:</th><td><?= $acta['modelo'] ?></td></tr>
                    <tr><th>Serial:</th><td><?= $acta['serial'] ?></td></tr>
                </table>
            </div>
        </div>
        
        <div style="margin-top: 10px;">
            <strong>Especificaciones / Ficha Técnica:</strong><br>
            <?php 
                $fichas = is_string($acta['especificaciones_entrega']) ? json_decode($acta['especificaciones_entrega'], true) : $acta['especificaciones_entrega'];
                if(!empty($fichas) && is_array($fichas)):
                    $specs = [];
                    foreach($fichas as $k => $v) $specs[] = ucfirst($k) . ": " . $v;
                    echo implode(" | ", $specs);
                else:
                    echo "Estándar";
                endif;
            ?>
        </div>
    </div>

    <div class="box">
        <h3>Software y Accesorios</h3>
        <?php 
            $sw = is_string($acta['software_instalado']) ? json_decode($acta['software_instalado'], true) : $acta['software_instalado'];
            if(!empty($sw) && is_array($sw)):
                echo implode(", ", $sw);
            else:
                echo "Configuración base de sistema operativo.";
            endif;
        ?>
    </div>

    <div style="margin: 20px 0; font-size: 11px; text-align: justify; color: #555;">
        <strong>Términos de Responsabilidad:</strong><br>
        <?= nl2br($acta['notas_responsabilidad'] ?: 'El funcionario recibe el equipo descrito en perfectas condiciones de funcionamiento y se compromete a hacer uso adecuado del mismo exclusivamente para fines laborales. El cuidado, custodia y seguridad física del activo son responsabilidad del firmante.') ?>
    </div>

    <div class="signatures">
        <table width="100%" style="margin-top: 60px;">
            <tr>
                <td width="45%" align="center" style="vertical-align: bottom;">
                    <?php if(!empty($acta['firma_funcionario'])): ?>
                        <!-- La imagen se centra con margin auto y block -->
                        <img src="<?= $acta['firma_funcionario'] ?>" style="height: 90px; width: auto; display: block; margin: 0 auto -20px auto;">
                    <?php else: ?>
                        <div style="height: 90px;"></div>
                    <?php endif; ?>
                    <div style="border-top: 1px solid #333; margin: 0 10px; padding-top: 5px;">
                        <strong style="text-transform: uppercase;"><?= $acta['funcionario_nombre'] ?></strong><br>
                        <span style="font-size: 11px;">C.C. <?= $acta['identificacion'] ?></span><br>
                        <span style="font-size: 10px; color: #666;">RECIBE A SATISFACCIÓN</span>
                    </div>
                </td>
                
                <td width="10%"></td> <!-- Espacio central -->

                <td width="45%" align="center" style="vertical-align: bottom;">
                    <?php if(!empty($acta['firma_entrega'])): ?>
                        <img src="<?= $acta['firma_entrega'] ?>" style="height: 90px; width: auto; display: block; margin: 0 auto -20px auto;">
                    <?php else: ?>
                        <div style="height: 90px;"></div>
                    <?php endif; ?>
                    <div style="border-top: 1px solid #333; margin: 0 10px; padding-top: 5px;">
                        <strong>UNIDAD DE TECNOLOGÍA</strong><br>
                        <span style="font-size: 11px;">INFRAESTRUCTURA TI</span><br>
                        <span style="font-size: 10px; color: #666;">ENTREGA</span>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Generado automáticamente por el Sistema de Gestión de Activos el <?= date('d/m/Y H:i A') ?>
    </div>
</body>
</html>

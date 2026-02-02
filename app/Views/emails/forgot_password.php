<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 10px;">
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="color: #4f46e5;"><?= $appName ?></h2>
    </div>
    <p>Hola, <strong><?= $user['nombre'] ?></strong>.</p>
    <p>Has solicitado restablecer tu contraseña. Utiliza el siguiente código para completar el proceso:</p>
    <div style="background: #f8fafc; padding: 20px; text-align: center; border: 1px dashed #cbd5e1; border-radius: 12px; margin: 25px 0;">
        <span style="font-size: 32px; font-weight: 800; letter-spacing: 10px; color: #4f46e5; font-family: monospace;"><?= $token ?></span>
    </div>
    <p style="color: #64748b; font-size: 14px;">Este código expirará en 1 hora. Si no solicitaste este cambio, puedes ignorar este correo de forma segura.</p>
    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 25px 0;">
    <p style="text-align: center; color: #94a3b8; font-size: 12px;">&copy; <?= date('Y') ?> <?= $appName ?>. Todos los derechos reservados.</p>
</div>

<?php

namespace App\Config;

/**
 * Configuración de la base de datos y constantes globales
 */
class Config
{
    // Datos de conexión a la base de datos (Desde .env)
    public static function getDbConfig(): array
    {
        return [
            'host'    => $_ENV['DB_HOST'] ?? '127.0.0.1',
            'name'    => $_ENV['DB_DATABASE'] ?? 'infraestructuratech',
            'user'    => $_ENV['DB_USERNAME'] ?? 'root',
            'pass'    => $_ENV['DB_PASSWORD'] ?? '',
            'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
        ];
    }

    // Otras configuraciones
    public static function getAppName(): string { return $_ENV['APP_NAME'] ?? 'InfraestructuraTech'; }
    public static function getAppVersion(): string { return '1.0.0'; }
    public static function showErrors(): bool { return ($_ENV['APP_DEBUG'] ?? 'false') === 'true'; }

    // Configuración de correo
    public static function getMailConfig(): array
    {
        return [
            'host'       => $_ENV['SMTP_HOST'] ?? '',
            'username'   => $_ENV['SMTP_USERNAME'] ?? '',
            'password'   => $_ENV['SMTP_PASSWORD'] ?? '',
            'secure'     => $_ENV['SMTP_SECURE'] ?? 'ssl',
            'port'       => $_ENV['SMTP_PORT'] ?? 465,
            'from_email' => $_ENV['SMTP_FROM_EMAIL'] ?? '',
            'from_name'  => $_ENV['SMTP_FROM_NAME'] ?? 'Sistema',
        ];
    }
}

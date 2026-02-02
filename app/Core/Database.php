<?php

namespace App\Core;

use PDO;
use PDOException;
use App\Config\Config;

/**
 * Clase de conexión a la Base de Datos (Singleton)
 * Utiliza PDO para mayor seguridad y portabilidad.
 */
class Database
{
    private static $instance = null;
    private $connection;

    private function __construct()
    {
        $config = Config::getDbConfig();
        $showErrors = Config::showErrors();

        try {
            $dsn = "mysql:host=" . $config['host'] . ";dbname=" . $config['name'] . ";charset=" . $config['charset'];
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->connection = new PDO($dsn, $config['user'], $config['pass'], $options);
            
        } catch (PDOException $e) {
            $message = $showErrors ? $e->getMessage() : "Error al conectar con la base de datos.";
            
            // Si es una petición AJAX/JSON, responder con JSON
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest' || 
                strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
                header('Content-Type: application/json');
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => $message
                ]);
                exit;
            }

            die($message);
        }
    }

    /**
     * Obtiene la instancia única de la conexión
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Retorna el objeto PDO
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /**
     * Previene la clonación del objeto
     */
    private function __clone() {}

    /**
     * Previene la deserialización del objeto
     */
    public function __wakeup() {}
}

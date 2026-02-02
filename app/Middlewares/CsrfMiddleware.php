<?php

namespace App\Middlewares;

use App\Core\Middleware;

class CsrfMiddleware implements Middleware
{
    public function handle(): bool
    {
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Solo validar en métodos que modifican datos
        if (in_array($method, ['POST', 'PUT', 'DELETE'])) {
            
            // Intentar obtener el token del header (para AJAX) o del cuerpo (para form normal)
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null;
            
            // Si es un JSON body, buscar ahí también
            if (!$token) {
                $json = json_decode(file_get_contents('php://input'), true);
                $token = $json['csrf_token'] ?? null;
            }

            if (!$token || $token !== ($_SESSION['csrf_token'] ?? '')) {
                http_response_code(403);
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Error de seguridad: Token CSRF inválido o ausente.'
                ]);
                return false;
            }
        }

        return true;
    }
}

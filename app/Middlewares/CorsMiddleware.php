<?php

namespace App\Middlewares;

use App\Core\Middleware;

class CorsMiddleware implements Middleware
{
    public function handle(): bool
    {
        // Permitir CORS para desarrollo
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');

        // Manejar preflight requests
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        return true;
    }
}

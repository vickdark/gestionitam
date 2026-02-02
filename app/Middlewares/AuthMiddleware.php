<?php

namespace App\Middlewares;

use App\Core\Middleware;

class AuthMiddleware implements Middleware
{
    public function handle(): bool
    {
        // El session_start() ya se hace en public/index.php

        // Verificar si el usuario está autenticado
        if (!isset($_SESSION['user_id'])) {
            return $this->unauthorized();
        }

        // Verificar si el usuario sigue activo en la base de datos
        try {
            $db = \App\Core\Database::getInstance()->getConnection();
            $stmt = $db->prepare("SELECT activo FROM usuarios WHERE id = :id");
            $stmt->execute(['id' => $_SESSION['user_id']]);
            $user = $stmt->fetch();

            if (!$user || (isset($user['activo']) && $user['activo'] == 0)) {
                session_unset();
                session_destroy();
                return $this->unauthorized("Tu cuenta ha sido deshabilitada. Contacta al administrador.");
            }
        } catch (\Exception $e) {
            // Si hay error de BD, permitir continuar (para no romper el sistema)
            error_log("Error verificando estado de usuario: " . $e->getMessage());
        }

        // Control de duración máxima de sesión (5 horas = 18000 segundos)
        $maxDuration = 5 * 60 * 60; 
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $maxDuration)) {
            session_unset();
            session_destroy();
            return $this->unauthorized("Su sesión ha expirado por límite de tiempo (5h).");
        }

        // Opcional: Actualizar last_activity para que sea 5h desde la ÚLTIMA acción
        // Si prefieres que sean 5h fijas desde el login, comenta la siguiente línea:
        $_SESSION['last_activity'] = time();

        return true;
    }

    private function unauthorized($message = 'Sesión expirada o no válida'): bool
    {
        // Si es una petición AJAX/API, retornar JSON
        if (strpos($_SERVER['REQUEST_URI'], '/api/') !== false || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => $message,
                'redirect' => url('login')
            ]);
        } else {
            header('Location: ' . url('login'));
        }
        
        return false;
    }
}

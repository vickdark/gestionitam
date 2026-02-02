<?php

namespace App\Core;

abstract class Controller
{
    /**
     * Renderiza una vista dentro de un layout
     */
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);
        
        $viewPath = __DIR__ . '/../../app/Views/' . $view . '.php';
        if (file_exists($viewPath)) {
            ob_start();
            require $viewPath;
            $content = ob_get_clean();
        } else {
            $content = "Vista no encontrada: {$view}";
        }

        // Cargar el layout
        // Ahora cualquier variable definida dentro de la vista (como $scripts)
        // estará disponible en este scope para el layout.
        $layoutPath = __DIR__ . '/../../app/Views/layouts/' . $layout . '.php';
        if (file_exists($layoutPath)) {
            require $layoutPath;
        } else {
            echo $content;
        }
    }

    /**
     * Renderiza una vista y retorna el contenido como string (sin layout)
     */
    protected function render(string $view, array $data = []): string
    {
        extract($data);
        
        $viewPath = __DIR__ . '/../../app/Views/' . $view . '.php';
        if (file_exists($viewPath)) {
            ob_start();
            require $viewPath;
            return ob_get_clean();
        }
        
        return "Vista no encontrada: {$view}";
    }

    /**
     * Retorna JSON
     */
    protected function json($data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Redirecciona a una URL
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Obtiene datos POST
     */
    protected function post(string $key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }

    /**
     * Obtiene datos GET
     */
    protected function get(string $key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }

    /**
     * Verifica permisos y bloquea si no tiene acceso
     */
    protected function authorize(string $slug): void
    {
        if (!hasPermission($slug)) {
            // Si es una petición API/JSON
            if (strpos($_SERVER['REQUEST_URI'], '/api/') !== false || 
                (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)) {
                $this->json([
                    'success' => false,
                    'message' => 'No tienes permisos para realizar esta acción'
                ], 403);
            }

            // Si es una navegación normal
            http_response_code(403);
            $title = 'Acceso Denegado';
            require __DIR__ . '/../../app/Views/errors/403.php';
            exit;
        }
    }

    /**
     * Obtiene el body JSON de la petición
     */
    protected function getJsonBody(): array
    {
        $json = file_get_contents('php://input');
        return json_decode($json, true) ?? [];
    }
}

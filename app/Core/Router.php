<?php

namespace App\Core;

class Router
{
    private array $routes = [];
    private array $middlewares = [];

    /**
     * Registra una ruta GET
     */
    public function get(string $path, $handler, array $middlewares = []): void
    {
        $this->addRoute('GET', $path, $handler, $middlewares);
    }

    /**
     * Registra una ruta POST
     */
    public function post(string $path, $handler, array $middlewares = []): void
    {
        $this->addRoute('POST', $path, $handler, $middlewares);
    }

    /**
     * Registra una ruta PUT
     */
    public function put(string $path, $handler, array $middlewares = []): void
    {
        $this->addRoute('PUT', $path, $handler, $middlewares);
    }

    /**
     * Registra una ruta DELETE
     */
    public function delete(string $path, $handler, array $middlewares = []): void
    {
        $this->addRoute('DELETE', $path, $handler, $middlewares);
    }

    /**
     * Agrega una ruta al registro
     */
    private function addRoute(string $method, string $path, $handler, array $middlewares): void
    {
        $pattern = $this->convertToRegex($path);
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'pattern' => $pattern,
            'handler' => $handler,
            'middlewares' => $middlewares
        ];
    }

    /**
     * Convierte una ruta con parámetros a expresión regular
     * Ejemplo: /usuarios/{id} -> /usuarios/([^/]+)
     */
    private function convertToRegex(string $path): string
    {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    /**
     * Ejecuta el router
     */
    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Remover el prefijo del proyecto si existe
        $basePath = rtrim(BASE_URL, '/');
        if (!empty($basePath) && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        // Asegurar que siempre empiece con /
        if (empty($uri) || $uri[0] !== '/') {
            $uri = '/' . $uri;
        }

        // Eliminar trailing slash excepto para la raíz
        if ($uri !== '/' && substr($uri, -1) === '/') {
            $uri = rtrim($uri, '/');
        }

        $pathMatched = false;
        foreach ($this->routes as $route) {
            $patternMatch = preg_match($route['pattern'], $uri, $matches);
            
            if ($patternMatch) {
                $pathMatched = true;
                
                if ($route['method'] === $method) {
                    array_shift($matches); // Remover el match completo

                    // Ejecutar middlewares
                    foreach ($route['middlewares'] as $middleware) {
                        $middlewareInstance = new $middleware();
                        $result = $middlewareInstance->handle();
                        
                        // Si el middleware retorna false, detener ejecución
                        if ($result === false) {
                            return;
                        }
                    }

                    // Ejecutar handler
                    if (is_array($route['handler'])) {
                        [$controller, $method] = $route['handler'];
                        $controllerInstance = new $controller();
                        call_user_func_array([$controllerInstance, $method], $matches);
                    } else {
                        call_user_func_array($route['handler'], $matches);
                    }

                    return;
                }
            }
        }

        // Si llegamos aquí, hubo un error (404 o 405)
        $isApi = strpos($uri, '/api/') !== false;
        
        if ($pathMatched) {
            // 405 - Método no permitido (la ruta existe pero no para este método)
            http_response_code(405);
            if ($isApi) {
                echo json_encode(['success' => false, 'message' => 'Método no permitido para esta ruta']);
            } else {
                $title = '405 Método No Permitido';
                require __DIR__ . '/../../app/Views/errors/405.php';
            }
        } else {
            // 404 - Ruta no encontrada
            http_response_code(404);
            if ($isApi) {
                echo json_encode(['success' => false, 'message' => 'Ruta no encontrada', 'path' => $uri]);
            } else {
                $title = '404 No Encontrado';
                require __DIR__ . '/../../app/Views/errors/404.php';
            }
        }
    }
    public function getRoutes(): array
    {
        return $this->routes;
    }
}

<?php
// Definir la URL base del proyecto
define('BASE_URL', $_ENV['APP_BASE_PATH'] ?? '/gestionitam');

/**
 * Helper para generar URLs relativas al proyecto
 */
function url($path = '') {
    $baseUrl = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');
    return $baseUrl . '/' . $path;
}

/**
 * Helper para assets (CSS, JS, imágenes)
 */
function asset($path) {
    $baseUrl = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');
    return $baseUrl . '/public/dist/' . $path;
}

/**
 * Verifica si el usuario actual tiene un permiso específico
 */
function hasPermission($slug) {
    if (!isset($_SESSION['user_id'])) return false;
    
    $db = \App\Core\Database::getInstance()->getConnection();
    
    $sql = "SELECT COUNT(*) FROM permisos p 
            JOIN permisos_roles pr ON p.id = pr.permiso_id 
            JOIN usuarios u ON pr.role_id = u.role_id 
            WHERE u.id = :user_id AND p.slug = :slug";
            
    $stmt = $db->prepare($sql);
    $stmt->execute([
        'user_id' => $_SESSION['user_id'],
        'slug' => $slug
    ]);
    
    return $stmt->fetchColumn() > 0;
}

/**
 * Escapa HTML para prevenir XSS
 */
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Obtiene o genera el token CSRF actual
 */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Genera el input hidden con el token CSRF
 */
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';

// Cargar variables de entorno
$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

require_once __DIR__ . '/../app/Core/helpers.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\LandingController;
use App\Controllers\UsuarioController;
use App\Controllers\RoleController;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\CsrfMiddleware;

// Inicializar router
$router = new Router();

// ==========================================
// RUTAS PÚBLICAS
// ==========================================

$router->get('/', [LandingController::class, 'index']);

// ==========================================
// AUTENTICACIÓN
// ==========================================

$router->get('/login', [\App\Controllers\AuthController::class, 'showLogin']);
$router->post('/api/login', [\App\Controllers\AuthController::class, 'login']);
$router->post('/api/auth/renew', [\App\Controllers\AuthController::class, 'renew'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/auth/forgot-password', [\App\Controllers\AuthController::class, 'forgotPassword']);
$router->post('/api/auth/reset-password', [\App\Controllers\AuthController::class, 'resetPassword']);
$router->get('/logout', [\App\Controllers\AuthController::class, 'logout']);

// Perfil y Configuración (Protegido)
$router->get('/mis-documentos', [\App\Controllers\DocumentoController::class, 'bandeja'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/profile', [\App\Controllers\ProfileController::class, 'getProfile'], [AuthMiddleware::class]);
$router->post('/api/profile/password', [\App\Controllers\ProfileController::class, 'changePassword'], [AuthMiddleware::class, CsrfMiddleware::class]);

// ==========================================
// RUTAS PROTEGIDAS (requieren autenticación)
// ==========================================

$router->get('/dashboard', [HomeController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Gestión de Usuarios
$router->get('/usuarios', [UsuarioController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/usuarios', [UsuarioController::class, 'listar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/usuarios/buscar', [UsuarioController::class, 'buscar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/usuarios', [UsuarioController::class, 'crear'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->put('/api/usuarios/{id}', [UsuarioController::class, 'actualizar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->delete('/api/usuarios/{id}', [UsuarioController::class, 'eliminar'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Gestión de Roles
$router->get('/roles', [RoleController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/roles/{id}/permisos', [RoleController::class, 'permisos'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/roles', [RoleController::class, 'listar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/roles', [RoleController::class, 'crear'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/roles/{id}', [RoleController::class, 'obtener'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->put('/api/roles/{id}', [RoleController::class, 'actualizar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/roles/{id}/permisos', [RoleController::class, 'obtenerPermisos'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/roles/{id}/permisos', [RoleController::class, 'guardarPermisos'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/roles/sincronizar', [RoleController::class, 'sincronizarPermisos'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->delete('/api/roles/{id}', [RoleController::class, 'eliminar'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Gestión de Activos IT (ITAM)
$router->get('/activos', [\App\Controllers\ActivoController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/activos/configuracion', [\App\Controllers\ActivoController::class, 'configuracion'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/activos', [\App\Controllers\ActivoController::class, 'listar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/activos', [\App\Controllers\ActivoController::class, 'crear'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/activos/importar', [\App\Controllers\ActivoController::class, 'importar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/activos/firmar/{id}', [\App\Controllers\ActivoController::class, 'firmar']); // Vista de firma pública/guest
$router->post('/api/activos/firmar/{id}', [\App\Controllers\ActivoController::class, 'guardarFirma']); // Guardar firma
$router->put('/api/activos/{id}', [\App\Controllers\ActivoController::class, 'actualizar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->delete('/api/activos/{id}', [\App\Controllers\ActivoController::class, 'eliminar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/activos/hoja-vida/{id}', [\App\Controllers\ActivoController::class, 'hojaDeVida'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Catálogo de Especificaciones
$router->get('/api/catalogo-specs', [\App\Controllers\ActivoController::class, 'listarCatalogo'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/catalogo-specs', [\App\Controllers\ActivoController::class, 'guardarCampoCatalogo'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->delete('/api/catalogo-specs/{id}', [\App\Controllers\ActivoController::class, 'eliminarCampoCatalogo'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Categorías (Submódulo de Activos)
//$router->get('/categorias', [\App\Controllers\CategoriaController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/categorias', [\App\Controllers\CategoriaController::class, 'listar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/categorias', [\App\Controllers\CategoriaController::class, 'crear'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->put('/api/categorias/{id}', [\App\Controllers\CategoriaController::class, 'actualizar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->delete('/api/categorias/{id}', [\App\Controllers\CategoriaController::class, 'eliminar'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Ubicaciones (Submódulo de Activos)
//$router->get('/ubicaciones', [\App\Controllers\UbicacionController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/ubicaciones', [\App\Controllers\UbicacionController::class, 'listar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/ubicaciones', [\App\Controllers\UbicacionController::class, 'crear'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->put('/api/ubicaciones/{id}', [\App\Controllers\UbicacionController::class, 'actualizar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->delete('/api/ubicaciones/{id}', [\App\Controllers\UbicacionController::class, 'eliminar'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Mantenimientos
$router->get('/mantenimientos', [\App\Controllers\MantenimientoController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/mantenimientos/calendario', [\App\Controllers\MantenimientoController::class, 'calendario'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/mantenimientos', [\App\Controllers\MantenimientoController::class, 'listar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/mantenimientos/eventos', [\App\Controllers\MantenimientoController::class, 'getEventos'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/mantenimientos', [\App\Controllers\MantenimientoController::class, 'crear'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/mantenimientos/programar-masivo', [\App\Controllers\MantenimientoController::class, 'programarMasivo'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->put('/api/mantenimientos/{id}', [\App\Controllers\MantenimientoController::class, 'actualizar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/mantenimientos/{id}', [\App\Controllers\MantenimientoController::class, 'actualizar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->delete('/api/mantenimientos/{id}', [\App\Controllers\MantenimientoController::class, 'eliminar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/mantenimientos/firmar/{id}', [\App\Controllers\MantenimientoController::class, 'firmar']);
$router->post('/api/mantenimientos/firmar/{id}', [\App\Controllers\MantenimientoController::class, 'guardarFirma']);

// Funcionarios
$router->get('/funcionarios', [\App\Controllers\FuncionarioController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/funcionarios', [\App\Controllers\FuncionarioController::class, 'listar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/funcionarios/buscar', [\App\Controllers\FuncionarioController::class, 'buscar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/funcionarios', [\App\Controllers\FuncionarioController::class, 'crear'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->put('/api/funcionarios/{id}', [\App\Controllers\FuncionarioController::class, 'actualizar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->delete('/api/funcionarios/{id}', [\App\Controllers\FuncionarioController::class, 'eliminar'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Asignaciones y Custodia
$router->get('/asignaciones', [\App\Controllers\AsignacionController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/asignaciones', [\App\Controllers\AsignacionController::class, 'listar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/asignaciones', [\App\Controllers\AsignacionController::class, 'asignar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/asignaciones/retirar/{id}', [\App\Controllers\AsignacionController::class, 'retirar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/asignaciones/retirar/{id}', [\App\Controllers\AsignacionController::class, 'retirar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/asignaciones/firmar/{id}', [\App\Controllers\AsignacionController::class, 'firmar']); // Pública para el funcionario
$router->post('/api/asignaciones/firmar/{id}', [\App\Controllers\AsignacionController::class, 'guardarFirma']);

// Módulo de Bajas
$router->get('/bajas', [\App\Controllers\BajaController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/bajas', [\App\Controllers\BajaController::class, 'listar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/bajas', [\App\Controllers\BajaController::class, 'crear'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/bajas/firmar/{id}', [\App\Controllers\BajaController::class, 'firmar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/bajas/firmar/{id}', [\App\Controllers\BajaController::class, 'guardarFirma'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Módulo de Tickets (Mesa de Ayuda)
$router->get('/tickets', [\App\Controllers\TicketController::class, 'index'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/mis-tickets', [\App\Controllers\TicketController::class, 'misTickets'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/tickets', [\App\Controllers\TicketController::class, 'listar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/tickets/propios', [\App\Controllers\TicketController::class, 'listarPropios'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/tickets', [\App\Controllers\TicketController::class, 'crear'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/tickets/{id}', [\App\Controllers\TicketController::class, 'actualizar'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/api/tickets-sla', [\App\Controllers\TicketController::class, 'obtenerSlas'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/api/tickets-sla', [\App\Controllers\TicketController::class, 'actualizarSla'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Notificaciones
$router->post('/api/notificaciones/recordar', [\App\Controllers\NotificacionController::class, 'recordarPendientes'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->run();

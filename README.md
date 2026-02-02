# 🏢 GestionITAM - Control Integral de Infraestructura

Sistema avanzado para la gestión del ciclo de vida de activos tecnológicos (**ITAM**). Diseñado para departamentos de TI que requieren control total sobre su inventario, asignaciones a funcionarios, mantenimientos y trazabilidad.

## 🧩 Módulos Funcionales

### 🖥️ Inventario & Activos
- **Hoja de Vida Digital**: Historial completo de cada equipo (compras, garantías, specs).
- **Especificaciones Dinámicas**: Campos personalizados según la categoría (RAM, Disco, Procesador, etc.).
- **Códigos QR/Barras**: Integración para etiquetado y búsqueda rápida.
- **ETL Masivo**: Importación inteligente desde CSV que detecta, crea y normaliza categorías y ubicaciones automáticamente.

### 🤝 Asignaciones & Custodia
- **Trazabilidad de Responsables**: Sepa exactamente quién tiene cada equipo y desde cuándo.
- **Actas Digitales**: Generación de documentos de entrega y devolución.
- **Firmas**: Soporte para firmas digitales en los movimientos.

### 🛠️ Mantenimientos
- **Calendario Preventivo**: Programación de revisiones periódicas.
- **Bitácora de Soportes**: Registro de reparaciones, cambios de piezas y costos asociados.
- **Alertas**: Notificaciones de garantías por vencer o mantenimientos pendientes.

### 👥 Administración
- **Gestión de Funcionarios**: Base de datos de empleados vinculada a los activos.
- **Roles y Permisos (RBAC)**: Control granular de acceso a cada módulo del sistema.
- **Auditoría**: Logs de seguridad y cambios críticos.

---

## 🛠️ Stack Tecnológico (Base Técnica)

## 🛠️ Stack Tecnológico

### Frontend
- **Vite** - Build tool moderno y rápido
- **Bootstrap 5** - Framework CSS responsive
- **jQuery** - Manipulación DOM
- **DataTables** - Tablas interactivas con paginación y búsqueda
- **SweetAlert2** - Alertas y modales premium (Optimizado con `heightAuto: false`)
- **FontAwesome** - Iconografía completa
- **Chart.js** - Gráficos y visualizaciones
- **Select2** - Selects avanzados con búsqueda
- **Axios** - Cliente HTTP moderno para AJAX

### Backend
- **PHP 8+** - Lenguaje base
- **MVC** - Patrón de arquitectura (Model-View-Controller)
- **Router** - Sistema de rutas con parámetros dinámicos, regex y middlewares
- **Middlewares** - Autenticación, CSRF, RBAC, validaciones
- **PHPMailer** - Sistema de notificaciones por correo vía SMTP (Gmail/OAuth)
- **Composer** - Autoloading PSR-4
- **Helpers** - Funciones globales para URLs y assets

## 📂 Estructura del Proyecto

```
infraestructuratech/
│
├─ app/
│   ├─ Core/
│   │   ├─ Router.php          # Sistema de rutas con regex
│   │   ├─ Controller.php      # Base con seguridad y renderizado (Vistas/JSON/Emails)
│   │   ├─ Mailer.php          # Motor de envío de correos SMTP (PHPMailer)
│   │   ├─ Menu.php            # Configuración del Sidebar
│   │   ├─ Database.php        # Singleton de conexión PDO
│   │   └─ helpers.php         # Funciones globales (hasPermission, url, asset)
│   │
│   ├─ Controllers/
│   │   ├─ LandingController.php    # Manejo de la página pública (Landing)
│   │   ├─ AuthController.php       # Gestión de sesiones y recuperación (PIN 6 dígitos)
│   │   ├─ ProfileController.php    # Gestión de perfil y seguridad de usuario
│   │   ├─ RoleController.php       # RBAC y Permisos
│   │   └─ UsuarioController.php    # CRUD de usuarios
│   │
│   ├─ Models/                 # Modelos (Usuario, Role, Permiso)
│   └─ Views/                  # Vistas PHP (Bootstrap 5)
│       ├─ emails/             # Plantillas HTML para correos
│       ├─ layouts/            # Layouts: main, guest (landing), auth
│       ├─ errors/             # Vistas de error 403, 404, 405
│       ├─ roles/              # Dashboard de permisos
│       ├─ usuarios/           # Gestión de usuarios
│       └─ landing.php         # Landing page pública premium
│
├─ public/
│   ├─ dist/                   # Assets compilados por Vite
│   │   ├─ main.js             # JavaScript bundleado
│   │   ├─ main.css            # CSS compilado
│   │   └─ *.woff2             # Fuentes de FontAwesome
│   ├─ .htaccess               # Reglas de rewrite internas
│   └─ index.php               # Punto de entrada del router
│
├─ src/
│   ├─ js/
│   │   └─ main.js             # Entry point JS (importa librerías)
│   └─ css/
│       └─ main.css            # Estilos personalizados
│
├─ vendor/                     # Composer autoload
├─ node_modules/               # Dependencias npm
├─ .htaccess                   # Rewrite rules principales
├─ composer.json               # Configuración de Composer
├─ package.json                # Dependencias npm
├─ vite.config.js              # Configuración de Vite
└─ README.md                   # Este archivo
```

## 🚀 Instalación

### 1. Instalar dependencias

```bash
# Dependencias de Node.js
npm install

# Generar autoload de Composer
composer dump-autoload
```

### 2. Compilar assets

```bash
# Desarrollo (con watch para cambios en tiempo real)
npm run dev

# Producción (minificado y optimizado)
npm run build
```

### 3. Configurar servidor

**Opción A: XAMPP/Apache**
- Coloca el proyecto en `C:\xampp\htdocs\infraestructuratech`
- Asegúrate de que `mod_rewrite` esté habilitado en Apache
- Accede a: `http://localhost/infraestructuratech/`

**Opción B: Servidor PHP integrado**
```bash
php -S localhost:8000 -t public
```
Luego accede a: `http://localhost:8000/`

### 4. Configuración .env (SMTP & DB)
Asegúrate de configurar las credenciales de correo para que la recuperación de contraseña funcione:
```env
SMTP_HOST=smtp.gmail.com
SMTP_USERNAME=tu_correo@gmail.com
SMTP_PASSWORD=tu_app_password
SMTP_PORT=465
SMTP_SECURE=ssl
```

## 🎯 Características

### ✅ Router Profesional

El router soporta:
- **Métodos HTTP**: GET, POST, PUT, DELETE
- **Parámetros dinámicos**: `/usuarios/{id}`, `/productos/{categoria}/{id}`
- **Middlewares por ruta**: Autenticación, validación, CORS, CSRF
- **404 automático**: Respuesta JSON cuando no se encuentra la ruta

**Ejemplo de rutas:**
```php
// Ruta pública (Landing)
$router->get('/', [LandingController::class, 'index']);

// Ruta protegida (Dashboard)
$router->get('/dashboard', [HomeController::class, 'index'], [AuthMiddleware::class]);

// Ruta con parámetro
$router->get('/usuarios/{id}', [UsuarioController::class, 'show']);

// Ruta con middleware CSRF
$router->post('/api/usuarios', [UsuarioController::class, 'crear'], [
    AuthMiddleware::class,
    CsrfMiddleware::class
]);
```

### ✅ Página de Aterrizaje (Landing Page)
- **Diseño de Impacto**: Vitrina profesional que describe el stack técnico.
- **Detección de Sesión**: Los usuarios logueados son redirigidos automáticamente al dashboard.

### ✅ Recuperación de Contraseña (PIN 6 Dígitos)
- **PIN Numérico**: Genera códigos de 6 dígitos amigables para el usuario.
- **Mailer Core**: Integración con PHPMailer para envíos seguros vía SMTP.
- **Plantillas HTML**: Correos con diseño premium y marca personalizada.

### ✅ Sistema de Middlewares

Los middlewares se ejecutan **antes** del controlador y pueden:
- Validar autenticación (`AuthMiddleware`)
- Verificar tokens de seguridad (`CsrfMiddleware`)
- Verificar permisos RBAC
- Manejar CORS
- Validar datos de entrada
- Registrar logs

**Crear un middleware:**
```php
<?php
namespace App\Middlewares;

use App\Core\Middleware;

class AdminMiddleware implements Middleware
{
    public function handle(): bool
    {
        session_start();
        
        if (!isset($_SESSION['is_admin'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Acceso denegado']);
            return false; // Detiene la ejecución
        }
        
        return true; // Continúa al controlador
    }
}
```

### ✅ Controladores con Helpers

Los controladores heredan de `Controller` y tienen acceso a:

```php
// Renderizar vista completa (con Layout)
$this->view('usuarios/index', ['title' => 'Usuarios']);

// Renderizar contenido parcial (útil para emails o modales)
$html = $this->render('emails/forgot_password', $data);

// Retornar JSON
$this->json(['success' => true, 'data' => $usuarios]);

// Redireccionar
$this->redirect('/login');

// Obtener datos POST y GET
$nombre = $this->post('nombre');
$page = $this->get('page', 1);

// Obtener JSON del body
$data = $this->getJsonBody();
```

### ✅ Helpers Globales

**`url($path)`** - Genera URLs del proyecto:
```php
url('dashboard')       // → /infraestructuratech/dashboard
url('api/productos')   // → /infraestructuratech/api/productos
url('')                // → /infraestructuratech/ (Página de inicio)
```

**`asset($path)`** - Genera URLs de assets:
```php
asset('main.css')      // → /infraestructuratech/public/dist/main.css
asset('main.js')       // → /infraestructuratech/public/dist/main.js
asset('logo.png')      // → /infraestructuratech/public/dist/logo.png
```

**Uso en vistas:**
```html
<link rel="stylesheet" href="<?= asset('main.css') ?>">
<script src="<?= asset('main.js') ?>"></script>
<a href="<?= url('usuarios') ?>">Ver Usuarios</a>
```

### ✅ CRUD Completo de Ejemplo

El módulo de usuarios incluye:
- **Vista HTML** con DataTables
- **API REST** con endpoints JSON
- **AJAX** con Axios
- **Confirmaciones** con SweetAlert2
- **Validación** básica

**Endpoints disponibles:**
```
GET    /dashboard          → Vista Dashboard principal
GET    /usuarios           → Vista HTML Usuarios
GET    /api/usuarios       → Listar usuarios (JSON)
POST   /api/usuarios       → Crear usuario
PUT    /api/usuarios/{id}  → Actualizar usuario
DELETE /api/usuarios/{id}  → Eliminar usuario
```

## 📖 Cómo Usar

### Crear una nueva ruta

En `public/index.php`:

```php
use App\Controllers\ProductoController;

$router->get('/productos', [ProductoController::class, 'index'], [AuthMiddleware::class]);
$router->post('/api/productos', [ProductoController::class, 'crear'], [AuthMiddleware::class, CsrfMiddleware::class]);
```

### Crear un controlador

```php
<?php
namespace App\Controllers;

use App\Core\Controller;

class ProductoController extends Controller
{
    public function index()
    {
        $this->authorize('producto.index');
        $this->view('productos/index', [
            'title' => 'Productos'
        ]);
    }

    public function show($id)
    {
        $this->json(['id' => $id, 'nombre' => 'Producto ' . $id]);
    }

    public function crear()
    {
        $data = $this->getJsonBody();
        if (empty($data['nombre'])) {
            $this->json(['success' => false, 'message' => 'El nombre es requerido'], 400);
        }
        $this->json(['success' => true, 'message' => 'Producto creado']);
    }
}
```

### Crear una vista

En `app/Views/productos/index.php`:

```html
<div class="container mt-5">
    <h1><?= $title ?></h1>
    <!-- Tu contenido aquí -->
</div>
```

### Aplicar middleware a una ruta

```php
use App\Middlewares\AuthMiddleware;
use App\Middlewares\CsrfMiddleware;

// Una sola middleware
$router->get('/perfil', [UserController::class, 'perfil'], [
    AuthMiddleware::class
]);

// Múltiples middlewares
$router->post('/api/accion', [ApiController::class, 'ejecutar'], [
    AuthMiddleware::class,
    CsrfMiddleware::class
]);
```

## ️ Ciclo de Vida para Crear un Módulo Nuevo

Para mantener la seguridad y coherencia del sistema, sigue estos 5 pasos:

### 1. Crear el Controlador
Define tus métodos y protégelos con `$this->authorize('modulo.accion')`.
```php
public function index() {
    $this->authorize('inventario.index');
    $this->view('inventario/index');
}
```

### 2. Registrar Rutas
En `public/index.php`, agrega la ruta con el middleware de autenticación.
```php
$router->get('/inventario', [InventarioController::class, 'index'], [AuthMiddleware::class]);
```

### 3. Sincronizar Permisos
Ve al módulo de **Roles** en la aplicación y pulsa el botón **"Sincronizar Permisos"**. El sistema detectará automáticamente tus nuevos métodos basándose en el nombre del Controlador y sus funciones públicas.

### 4. Asignar Accesos
En la misma gestión de **Roles**, entra a configurar los permisos del rol (ej: Admin), busca el nuevo módulo y activa los permisos que desees otorgar.

### 5. Agregar al Menú
En `app/Core/Menu.php`, añade la entrada del menú al array de configuración para que aparezca en el Sidebar:
```php
['label' => 'Inventario', 'icon' => 'fas fa-warehouse', 'url' => 'inventario', 'perm' => 'inventario.index']
```

---

## 🔧 Cómo Funciona

### 1. Flujo de una Petición

```
Usuario solicita: /infraestructuratech/dashboard
         ↓
.htaccess (raíz) → Verifica si existe en public/
         ↓
No existe → Redirige a public/index.php
         ↓
Router.php → Elimina prefijo /infraestructuratech
         ↓
Queda: /dashboard
         ↓
Router busca coincidencia en rutas registradas
         ↓
Encuentra: $router->get('/dashboard', [HomeController::class, 'index'])
         ↓
Ejecuta middlewares (si hay)
         ↓
Ejecuta HomeController@index
         ↓
Renderiza app/Views/home/admin.php
         ↓
Usuario ve la página
```

### 2. Carga de Assets

```
Vista solicita: <?= asset('main.css') ?>
         ↓
Helper genera: /infraestructuratech/public/dist/main.css
         ↓
.htaccess (raíz) → Verifica si existe en public/
         ↓
Existe → Sirve public/dist/main.css directamente
         ↓
Usuario recibe el CSS
```

### 3. Petición AJAX

```javascript
// En la vista
axios.post("<?= url('api/usuarios') ?>", {
    nombre: "Juan",
    email: "juan@mail.com"
})
```

```
JavaScript envía POST a: /infraestructuratech/api/usuarios
         ↓
Router → /api/usuarios
         ↓
Ejecuta CorsMiddleware (permite CORS)
         ↓
Ejecuta UsuarioController@crear
         ↓
Retorna JSON: {"success": true, "message": "Usuario creado"}
         ↓
JavaScript recibe respuesta
```

## 🔥 Próximos Pasos Sugeridos

- [x] **Conexión a Base de Datos** → Clase Database con PDO Singleton
- [x] **Modelos** → Clase Model con métodos CRUD base
- [x] **Autenticación Completa** → Login, Logout y Sesiones
- [x] **Layout Base** → Sidebar dinámico, Navbar y Breadcrumbs
- [x] **Sistema de Permisos (RBAC)** → Sincronización automática y gestión centralizada
- [x] **Correo & Recuperación** → Integración PHPMailer y PIN de 6 dígitos
- [x] **Landing Page Premium** → Vitrina profesional para presentación
- [x] **Gestión de Perfil** → Cambio de contraseña seguro
- [x] **Gestión de Activos IT (ITAM)** → Control de infraestructura, hojas de vida y mantenimientos
- [x] **Importación Masiva (ETL)** → Carga de activos vía CSV con normalización inteligente y reporte de errores
- [ ] **Validación de Formularios** → Clase Validator profesional
- [ ] **Manejo de Archivos** → Upload de imágenes y optimización
- [ ] **Logs de Sistema** → Registro de actividades y auditoría

## 📝 Notas Importantes

### Rutas Amigables
- El sistema usa `.htaccess` para URLs limpias
- No necesitas `/public/` ni `/index.php` en las URLs
- Todas las rutas pasan por el router

### Assets
- Los archivos CSS/JS se compilan en `public/dist/`
- Usa `asset()` en las vistas para referenciarlos
- Vite genera archivos sin hash para facilitar el desarrollo

### Autoloading
- Usa PSR-4 con namespace `App\`
- No necesitas `require` manual de clases
- Composer maneja el autoload automáticamente

### Sin CDN
- Todas las librerías están locales en `node_modules/`
- Vite las bundlea en `public/dist/main.js` y `main.css`
- No dependes de internet para desarrollo

### Configuración Base
- `BASE_URL` está definida en `app/Core/helpers.php`
- Cambia `/infraestructuratech` si usas otro nombre de carpeta
- O elimínalo si usas el proyecto como raíz del servidor

## 🐛 Troubleshooting

**Problema: 404 en todas las rutas**
- Verifica que `mod_rewrite` esté habilitado en Apache
- Revisa que `.htaccess` tenga permisos de lectura
- Comprueba que `AllowOverride All` esté en la configuración de Apache

**Problema: CSS/JS no cargan**
- Ejecuta `npm run build` para compilar assets
- Verifica que existan en `public/dist/`
- Revisa la consola del navegador para ver la ruta exacta

**Problema: Clase no encontrada**
- Ejecuta `composer dump-autoload`
- Verifica que el namespace coincida con la estructura de carpetas
- Asegúrate de usar `use` al inicio del archivo

**Problema: Middleware no funciona**
- Verifica que implemente la interface `Middleware`
- Asegúrate de retornar `true` o `false`
- Revisa que esté en el array de middlewares de la ruta

---

**Desarrollado con Vite + PHP MVC + Router + Middlewares** 🚀

Sistema profesional, escalable y sin dependencias de CDN.

<nav class="navbar navbar-expand-lg navbar-light bg-transparent py-4 position-absolute w-100">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold fs-3 text-primary" href="#">
            <i class="fas fa-layer-group me-2"></i>InfrastructureTech
        </a>
        <a href="<?= url('login') ?>" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-lg">
            Login <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
</nav>

<section class="hero-section min-vh-100 d-flex align-items-center position-relative overflow-hidden pt-5">
    <!-- Decoración de fondo -->
    <div class="position-absolute top-0 end-0 translate-middle pointer-events-none opacity-25" style="z-index: -1;">
        <div class="rounded-circle bg-primary" style="width: 600px; height: 600px; filter: blur(150px);"></div>
    </div>
    
    <div class="container mt-5">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill mb-4 fw-600 animate__animated animate__fadeInDown">
                    <i class="fas fa-bolt me-2"></i> Desarrollo Ágil & Robusto
                </span>
                <h1 class="display-3 fw-800 mb-4 animate__animated animate__fadeInUp" style="letter-spacing: -2px; line-height: 1.1;">
                    Tu próxima gran idea comienza con una <span class="text-primary text-gradient">Base Sólida.</span>
                </h1>
                <p class="lead text-muted mb-5 fs-5 pe-lg-5 animate__animated animate__fadeInUp animate__delay-1s">
                    He construido la infraestructura perfecta para que dejes de perder tiempo configurando lo básico y empieces a programar lo que importa.
                </p>
                <div class="d-flex gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                    <a href="<?= url('login') ?>" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold shadow-xl">
                        Comenzar Ahora
                    </a>
                    <a href="#features" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold border">
                        Ver Stack
                    </a>
                </div>
                
                <div class="mt-5 pt-4 d-flex align-items-center gap-4 text-muted animate__animated animate__fadeInUp animate__delay-3s">
                    <div class="d-flex align-items-center"><i class="fab fa-php fs-2 me-2"></i> PHP 8.2+</div>
                    <div class="d-flex align-items-center"><i class="fas fa-shield-alt fs-2 me-2"></i> Seguro</div>
                    <div class="d-flex align-items-center"><i class="fas fa-rocket fs-2 me-2"></i> Optimizado</div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="position-relative animate__animated animate__zoomIn">
                    <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&q=80&w=800" class="img-fluid rounded-4 shadow-2xl rotate-3 border" alt="Code Preview">
                    <div class="position-absolute bottom-0 start-0 translate-middle-x bg-white p-4 rounded-4 shadow-xl border mb-5 ms-5" style="width: 280px;">
                        <div class="d-flex align-items-center mb-3">
                            <div class="p-2 bg-success-soft rounded-3 text-success me-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="fw-bold">Seguridad Lista</div>
                        </div>
                        <p class="small text-muted mb-0">CSRF, Middlewares, BCrypt y Sesiones controladas en tiempo real.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Tech Stack (Moved here under image/text) -->
        <div class="row g-4 mt-5 pt-lg-5 animate__animated animate__fadeInUp animate__delay-4s">
            <!-- Backend Core -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card p-4 rounded-4 border bg-white h-100 shadow-sm hover-translate">
                    <div class="icon-box mb-3 text-primary">
                        <i class="fas fa-server fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Backend PHP 8+ MVC</h5>
                    <ul class="list-unstyled mb-0 text-muted small">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Router con Regex y Parámetros</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Middlewares de Seguridad</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> PDO Singleton (Protección SQLi)</li>
                        <li><i class="fas fa-check text-success me-2"></i> Autoloading PSR-4 Profesional</li>
                    </ul>
                </div>
            </div>

            <!-- Frontend Stack -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card p-4 rounded-4 border bg-white h-100 shadow-sm hover-translate">
                    <div class="icon-box mb-3 text-primary">
                        <i class="fas fa-terminal fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Frontend Vite & UI</h5>
                    <ul class="list-unstyled mb-0 text-muted small">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Vite Build Tool (JS/CSS Bundle)</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Bootstrap 5 & FontAwesome</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> DataTables con AJAX Integrado</li>
                        <li><i class="fas fa-check text-success me-2"></i> Axios para Peticiones REST</li>
                    </ul>
                </div>
            </div>

            <!-- Security & UX -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card p-4 rounded-4 border bg-white h-100 shadow-sm hover-translate">
                    <div class="icon-box mb-3 text-primary">
                        <i class="fas fa-user-shield fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Seguridad & UX Premium</h5>
                    <ul class="list-unstyled mb-0 text-muted small">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Protección CSRF Automática</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> RBAC (Permisos Dinámicos)</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> PHPMailer (Recovery System)</li>
                        <li><i class="fas fa-check text-success me-2"></i> SweetAlert2 & Toasts en Vértice</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="features" class="py-10 bg-white">
    <div class="container">
        <!-- Ciclo de Vida del Módulo (README Info) -->
        <div class="bg-light p-5 rounded-5 border-0 shadow-none">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <h3 class="fw-800 mb-4">Arquitectura de Módulos Ágil</h3>
                    <p class="text-muted mb-4 pe-md-4">
                        Añadir funcionalidad al sistema es un proceso de solo 5 pasos, garantizando que el sistema sea escalable para cualquier tamaño de proyecto corporativo.
                    </p>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-primary rounded-circle p-2">1</span>
                            <span class="fw-600">Crear Controlador & Métodos</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-primary rounded-circle p-2">2</span>
                            <span class="fw-600">Registrar Rutas con Middlewares</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-primary rounded-circle p-2">3</span>
                            <span class="fw-600">Sincronizar Permisos RBAC</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-7 mt-4 mt-md-0">
                    <div class="card bg-dark text-white p-4 rounded-4 border-0 shadow-xl overflow-hidden shadow-2xl">
                        <div class="d-flex gap-2 mb-3">
                            <div class="rounded-circle bg-danger" style="width: 12px; height: 12px;"></div>
                            <div class="rounded-circle bg-warning" style="width: 12px; height: 12px;"></div>
                            <div class="rounded-circle bg-success" style="width: 12px; height: 12px;"></div>
                        </div>
                        <pre class="mb-0 small" style="color: #a5d6ff; font-family: 'Fira Code', monospace;">
<span style="color: #ff7b72;">$router</span>-><span style="color: #d2a8ff;">get</span>(<span style="color: #a5d6ff;">'/inventario'</span>, [<span style="color: #ffa657;">InventarioController</span>::class, <span style="color: #a5d6ff;">'index'</span>], [
    <span style="color: #ffa657;">AuthMiddleware</span>::class,
    <span style="color: #ffa657;">CsrfMiddleware</span>::class
]);

<span style="color: #79c0ff;">public function</span> <span style="color: #d2a8ff;">index</span>() {
    <span style="color: #79c0ff;">$this</span>-><span style="color: #d2a8ff;">authorize</span>(<span style="color: #a5d6ff;">'inventario.index'</span>);
    <span style="color: #79c0ff;">$this</span>-><span style="color: #d2a8ff;">view</span>(<span style="color: #a5d6ff;">'inventario/index'</span>);
}</pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container text-center">
        <div class="bg-primary rounded-5 p-5 p-md-10 shadow-2xl position-relative overflow-hidden">
            <div class="position-relative z-index-1">
                <h2 class="display-4 text-white fw-800 mb-4">¿Listo para escalar tu desarrollo?</h2>
                <p class="text-white opacity-75 fs-5 mb-5 px-lg-10">
                    Únete a la comunidad que está construyendo el futuro del software con bases sólidas y escalables.
                </p>
                <a href="<?= url('login') ?>" class="btn btn-white btn-lg px-5 py-3 rounded-pill fw-bold">
                    Acceder al Panel
                </a>
            </div>
        </div>
    </div>
</section>

<footer class="py-5 text-center text-muted">
    <div class="container border-top pt-5">
        <p>&copy; <?= date('Y') ?> InfrastructureTech - Diseñado para Creadores.</p>
    </div>
</footer>

<style>
    .bg-primary-soft { background: rgba(79, 70, 229, 0.1); }
    .bg-success-soft { background: rgba(16, 185, 129, 0.1); }
    .text-gradient { background: linear-gradient(135deg, #4f46e5, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .btn-white { background: white; color: #4f46e5; border: none; }
    .btn-white:hover { background: #f8fafc; color: #4338ca; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .py-10 { padding-top: 6rem; padding-bottom: 6rem; }
    .shadow-2xl { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
    .hover-translate { transition: transform 0.3s ease; }
    .hover-translate:hover { transform: translateY(-10px); }
    .rotate-3 { transform: rotate(3deg); transition: transform 0.5s ease; }
    .rotate-3:hover { transform: rotate(0deg); }
    .fw-800 { font-weight: 800; }
</style>

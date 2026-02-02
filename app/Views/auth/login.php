<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login' ?> | InfraestructuraTech</title>
    
    <!-- Assets locales compilados -->
    <link rel="stylesheet" href="<?= asset('main.css') ?>">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
        }
        body {
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden; /* Evita cualquier scroll accidental en el login */
        }

        /* Fondo fijo para evitar saltos al abrir modales */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            z-index: -1;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            position: relative;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.4);
        }
        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            border-color: var(--primary-color);
        }
        .logo-box {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 1.5rem;
            transform: rotate(-10deg);
        }

        /* Prevenir que SweetAlert2 altere el alto de la página y cause saltos */
        html.swal2-height-auto, body.swal2-height-auto {
            height: 100% !important;
        }

        /* Mantener el espacio del scrollbar siempre para evitar saltos laterales */
        html {
            scrollbar-gutter: stable;
        }

        body.swal2-shown {
            padding-right: 0 !important;
        }
    </style>
</head>
<body>
    
    <div class="login-card">
        <div class="logo-box">
            <i class="fas fa-layer-group"></i>
        </div>
        <h3 class="text-center fw-bold mb-1">Bienvenido</h3>
        <p class="text-center text-muted small mb-4">Ingresa tus credenciales para continuar</p>
        
        <form id="loginForm">
            <div class="mb-3">
                <label class="form-label small fw-bold">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted small">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input type="email" id="email" class="form-control border-start-0" placeholder="admin@mail.com" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted small">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" id="password" class="form-control border-start-0" placeholder="********" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 mb-3" id="btnSubmit">
                <span>Acceder al Sistema</span>
            </button>
            <div class="text-center">
                <a href="javascript:void(0)" onclick="forgotPassword()" class="text-primary small text-decoration-none fw-bold">¿Olvidaste tu contraseña?</a>
            </div>
        </form>
    </div>

    <!-- Scripts locales compilados -->
    <script src="<?= asset('main.js') ?>"></script>
    <script>
        // Configuración Global de SweetAlert para evitar saltos de página
        const SwalCustom = Swal.mixin({
            heightAuto: false
        });

        // Configuración Global de Axios para CSRF
        if (typeof axios !== 'undefined') {
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = meta.getAttribute('content');
            }
        }
    </script>
    
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSubmit');
            const originalText = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Cargando...';

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            axios.post('<?= url('api/login') ?>', { email, password })
                .then(response => {
                    window.location.href = response.data.redirect;
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                    SwalCustom.fire({
                        icon: 'error',
                        title: 'Error de acceso',
                        text: error.response?.data?.message || 'Ocurrió un error inesperado'
                    });
                });
        });

        function forgotPassword() {
            SwalCustom.fire({
                title: 'Recuperar Contraseña',
                text: 'Ingresa tu correo electrónico',
                input: 'email',
                inputPlaceholder: 'tu@correo.com',
                showCancelButton: true,
                confirmButtonText: 'Enviar Enlace',
                confirmButtonColor: '#4f46e5',
                cancelButtonText: 'Cancelar',
                showLoaderOnConfirm: true,
                preConfirm: (email) => {
                    return axios.post('<?= url('api/auth/forgot-password') ?>', { email })
                        .then(response => response.data)
                        .catch(error => {
                            Swal.showValidationMessage(error.response.data.message || 'Error al enviar');
                        });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    SwalCustom.fire({
                        title: 'Token de Recuperación',
                        html: `
                            <p class="small text-muted mb-3">Ingresa el código de 6 dígitos enviado a tu correo.</p>
                            <input type="text" id="reset_token" class="form-control mb-3 text-center fw-bold" placeholder="000 000" maxlength="6" style="letter-spacing: 5px; font-size: 1.2rem;">
                            <input type="password" id="reset_password" class="form-control" placeholder="Nueva contraseña">
                        `,
                        showCancelButton: true,
                        confirmButtonText: 'Cambiar Contraseña',
                        confirmButtonColor: '#4f46e5',
                        preConfirm: () => {
                            const token = document.getElementById('reset_token').value;
                            const password = document.getElementById('reset_password').value;
                            if (!token || !password) {
                                Swal.showValidationMessage('Ambos campos son obligatorios');
                                return false;
                            }
                            return axios.post('<?= url('api/auth/reset-password') ?>', { token, password })
                                .then(response => response.data)
                                .catch(error => {
                                    Swal.showValidationMessage(error.response.data.message || 'Error al resetear');
                                });
                        }
                    }).then((resetResult) => {
                        if (resetResult.isConfirmed) {
                            SwalCustom.fire('¡Éxito!', resetResult.value.message, 'success');
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>

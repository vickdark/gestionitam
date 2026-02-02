<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Método No Permitido | InfraestructuraTech</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .error-card {
            max-width: 500px;
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .icon-box {
            width: 100px;
            height: 100px;
            background: #fef3c7;
            color: #d97706;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 2rem;
        }
        .error-code {
            font-size: 6rem;
            font-weight: 800;
            color: #e2e8f0;
            line-height: 1;
            margin-bottom: 1rem;
        }
        .btn-primary {
            background-color: #4f46e5;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-code">405</div>
        <div class="icon-box">
            <i class="fas fa-ban"></i>
        </div>
        <h1 class="fw-bold text-dark mb-3">Método No Permitido</h1>
        <p class="text-muted mb-4">La solicitud fue rechazada porque el método utilizado no es válido para esta ruta.</p>
        <div class="d-grid gap-2">
            <a href="<?= url('') ?>" class="btn btn-primary">
                <i class="fas fa-home me-2"></i> Ir al Dashboard
            </a>
            <button onclick="history.back()" class="btn btn-light border">
                Regresar
            </button>
        </div>
        <p class="mt-4 small text-muted font-monospace">Error Code: 405 Method Not Allowed</p>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Bienvenido' ?> - InfraestructuraTech</title>
    <link rel="shortcut icon" href="<?= url('favicon.ico') ?>" type="image/x-icon">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <link rel="stylesheet" href="<?= asset('main.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 0;
            background: #f8fafc;
            color: #1e293b;
        }
    </style>
</head>
<body>
    <?= $content ?>
    <script src="<?= asset('main.js') ?>"></script>
    <?= $scripts ?? '' ?>
</body>
</html>

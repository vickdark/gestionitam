<?php
$pageTitle = "Bienvenido";
$pageSubtitle = "Has ingresado correctamente al sistema.";
?>

<div class="row">
    <div class="col-md-12">
        <div class="card card-app border-0 p-5 text-center bg-white">
            <div class="mb-4">
                <i class="fas fa-rocket fa-4x text-primary opacity-25"></i>
            </div>
            <h2 class="fw-bold">¡Hola, <?= e($_SESSION['user_name']) ?>!</h2>
            <p class="text-muted fs-5">
                Utiliza el menú lateral para navegar por las funciones disponibles según tu perfil de <strong><?= e($_SESSION['user_rol']) ?></strong>.
            </p>
            <div class="mt-4">
                <span class="badge bg-light text-primary border px-3 py-2">
                    Sesión activa como: <?= e($_SESSION['user_nickname']) ?>
                </span>
            </div>
        </div>
    </div>
</div>

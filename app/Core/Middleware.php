<?php

namespace App\Core;

interface Middleware
{
    /**
     * Maneja la petición
     * Retorna true para continuar, false para detener
     */
    public function handle(): bool;
}

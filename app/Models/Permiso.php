<?php

namespace App\Models;

use App\Core\Model;

class Permiso extends Model
{
    protected $table = 'permisos';

    /**
     * Obtiene todos los permisos disponibles
     */
    public function getAll()
    {
        return $this->all();
    }
}

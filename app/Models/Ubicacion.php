<?php

namespace App\Models;

use App\Core\Model;

class Ubicacion extends Model
{
    protected $table = 'ubicaciones';
    protected $fillable = ['nombre', 'descripcion'];
}

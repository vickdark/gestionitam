<?php

namespace App\Models;

use App\Core\Model;

class EspecificacionCatalogo extends Model
{
    protected $table = 'especificaciones_catalogo';
    protected $fillable = ['campo', 'tipo', 'opciones'];

    public function all()
    {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY campo ASC")->fetchAll();
    }
}

<?php

namespace App\Core;

use PDO;
use App\Core\Database;

/**
 * Modelo Base para interactuar con la Base de Datos
 */
abstract class Model
{
    protected $db;
    protected $table;
    protected $fillable = []; // Campos permitidos para inserción masiva

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Filtra los datos según los campos permitidos en $fillable
     */
    protected function filterFillable(array $data): array
    {
        if (empty($this->fillable)) return $data;
        
        return array_intersect_key($data, array_flip($this->fillable));
    }

    /**
     * Obtiene todos los registros de la tabla
     */
    public function all()
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }

    /**
     * Busca un registro por su ID
     */
    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Inserta un nuevo registro filtrando por fillable
     */
    public function create(array $data)
    {
        $data = $this->filterFillable($data);
        
        $keys = array_keys($data);
        $fields = implode(', ', $keys);
        $placeholders = ':' . implode(', :', $keys);

        $sql = "INSERT INTO {$this->table} ({$fields}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza un registro filtrando por fillable
     */
    public function update($id, array $data)
    {
        $data = $this->filterFillable($data);
        
        $fields = "";
        foreach ($data as $key => $value) {
            $fields .= "{$key} = :{$key}, ";
        }
        $fields = rtrim($fields, ', ');

        $sql = "UPDATE {$this->table} SET {$fields} WHERE id = :id";
        $data['id'] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Elimina un registro por su ID
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Busca registros que coincidan con una condición simple (columna = valor)
     */
    public function where($column, $value)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$column} = :val");
        $stmt->execute(['val' => $value]);
        return $stmt->fetchAll();
    }

    /**
     * Ejecuta una consulta personalizada
     */
    public function query($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}

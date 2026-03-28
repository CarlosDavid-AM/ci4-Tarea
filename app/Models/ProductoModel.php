<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table            = 'productos';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['nombre', 'descripcion', 'stock', 'precio', 'create_at', 'update_at'];
    protected $useTimestamps    = true;
    protected $createdField     = 'create_at';
    protected $updatedField     = 'update_at';

    public function obtenerProductos(): array
    {
        return $this->orderBy('id', 'DESC')->findAll();
    }
}

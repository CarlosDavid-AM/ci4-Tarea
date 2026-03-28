<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductoModel;

class Producto extends BaseController
{
    public function index(): string
    {
        $data = [
            'header' => view('Partials/header'),
            'footer' => view('Partials/footer'),
        ];

        return view('Modulos/productos/index', $data);
    }

    public function getProductos()
    {
        $producto = new ProductoModel();

        return $this->response->setJSON($producto->obtenerProductos());
    }

    public function registrarProducto()
    {
        $producto = new ProductoModel();
        $data     = $this->request->getJSON(true);

        if ($data === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Solicitud inválida',
            ]);
        }

        $payload = [
            'nombre'      => $data['nombre'] ?? '',
            'descripcion' => $data['descripcion'] ?? null,
            'stock'       => isset($data['stock']) ? (int) $data['stock'] : 0,
            'precio'      => $data['precio'] ?? '0',
        ];

        if ($producto->insert($payload)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Registrado correctamente',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error al registrar el producto',
        ]);
    }
}

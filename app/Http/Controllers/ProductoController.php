<?php

namespace App\Http\Controllers;

use App\Models\Producto;

use Illuminate\Http\Request;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $orden = $request->get('orden', 'nombre');

        $dir = $request->get('dir', 'asc');

        $porPagina = $request->get('por_pagina', 15);

        $columnasPermitidas = [
            'nombre',
            'precio',
            'stock',
            'created_at'
        ];

        if (!in_array($orden, $columnasPermitidas)) {
            $orden = 'nombre';
        }

        if (!in_array($dir, ['asc', 'desc'])) {
            $dir = 'asc';
        }

        $productos = Producto::query()
            ->with('categoria')
            ->buscar($request->busqueda)
            ->deCategoria($request->categoria_id)
            ->rangoPrecio(
                $request->precio_min,
                $request->precio_max
            )
            ->orderBy($orden, $dir)
            ->paginate($porPagina);

        $productos->getCollection()->transform(function ($producto) {

            $producto->imagen_url = $producto->imagen
                ? asset('storage/' . $producto->imagen)
                : null;

            return $producto;
        });

        return response()->json($productos, 200);
    }

    public function store(StoreProductoRequest $request)
    {
        $data = $request->except('imagen');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')
                ->store('productos', 'public');
        }

        $producto = Producto::create($data);

        $producto->load('categoria');

        $producto->imagen_url = $producto->imagen
            ? asset('storage/' . $producto->imagen)
            : null;

        return response()->json($producto, 201);
    }

    public function show(Producto $producto)
    {
        $producto->load('categoria');

        $producto->imagen_url = $producto->imagen
            ? asset('storage/' . $producto->imagen)
            : null;

        return response()->json($producto, 200);
    }

    public function update(
        UpdateProductoRequest $request,
        Producto $producto
    ) {
        $this->authorize('update', $producto);

        $data = $request->except('imagen');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')
                ->store('productos', 'public');
        }

        $producto->update($data);

        $producto->load('categoria');

        $producto->imagen_url = $producto->imagen
            ? asset('storage/' . $producto->imagen)
            : null;

        return response()->json($producto, 200);
    }

    public function destroy(Producto $producto)
    {
        $this->authorize('delete', $producto);

        $producto->delete();

        return response()->json(null, 204);
    }
}
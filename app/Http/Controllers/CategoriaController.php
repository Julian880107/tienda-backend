<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Cache;

class CategoriaController extends Controller
{
    /**
     * Mostrar categorías con caché
     */
    public function index()
    {
        $categorias = Cache::remember(
            'categorias.todas',
            3600,
            function () {

                return Categoria::with('productos')
                    ->get()
                    ->map(function ($categoria) {

                        $categoria->productos->map(function ($producto) {

                            $producto->imagen_url = $producto->imagen
                                ? asset('storage/' . $producto->imagen)
                                : null;

                            return $producto;
                        });

                        return $categoria;
                    });

            }
        );

        return response()->json($categorias, 200);
    }

    /**
     * Crear categoría
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categorias',
            'descripcion' => 'nullable|string',
        ]);

        $categoria = Categoria::create($request->all());

        Cache::forget('categorias.todas');

        return response()->json($categoria, 201);
    }

    /**
     * Mostrar una categoría
     */
    public function show(Categoria $categoria)
    {
        $categoria->load('productos');

        $categoria->productos->map(function ($producto) {

            $producto->imagen_url = $producto->imagen
                ? asset('storage/' . $producto->imagen)
                : null;

            return $producto;
        });

        return response()->json($categoria, 200);
    }

    /**
     * Actualizar categoría
     */
    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categorias,slug,' . $categoria->id,
            'descripcion' => 'nullable|string',
        ]);

        $categoria->update($request->all());

        Cache::forget('categorias.todas');

        return response()->json($categoria, 200);
    }

    /**
     * Eliminar categoría
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        Cache::forget('categorias.todas');

        return response()->json(null, 204);
    }

    /**
     * Productos por categoría
     */
    public function productos(Categoria $categoria)
    {
        $productos = $categoria->productos()
            ->with('categoria')
            ->get()
            ->map(function ($producto) {

                $producto->imagen_url = $producto->imagen
                    ? asset('storage/' . $producto->imagen)
                    : null;

                return $producto;
            });

        return response()->json($productos, 200);
    }
}
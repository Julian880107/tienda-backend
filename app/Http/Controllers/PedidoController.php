<?php

namespace App\Http\Controllers;

use App\Events\NuevoPedidoRecibido;

use App\Jobs\EnviarConfirmacionPedido;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'email_cliente' => 'required|email',
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.cantidad' => 'required|integer|min:1',
        ]);

        $pedido = DB::transaction(function () use ($request) {

            $total = 0;

            foreach ($request->items as $item) {

                $producto = Producto::findOrFail(
                    $item['producto_id']
                );

                $total +=
                    $producto->precio *
                    $item['cantidad'];
            }

            $user = User::firstOrCreate(
                [
                    'email' => $request->email_cliente,
                ],
                [
                    'name' => $request->nombre_cliente,
                    'password' => bcrypt('password'),
                    'rol' => 'cliente',
                ]
            );

            $pedido = Pedido::create([
                'user_id' => $user->id,
                'nombre_cliente' => $request->nombre_cliente,
                'email_cliente' => $request->email_cliente,
                'total' => $total,
                'estado' => 'procesando',
            ]);

            foreach ($request->items as $item) {

                $producto = Producto::findOrFail(
                    $item['producto_id']
                );

                $pedido->items()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $producto->precio,
                ]);

                $producto->decrement(
                    'stock',
                    $item['cantidad']
                );
            }

            return $pedido;
        });

        $pedido->load('user', 'items.producto');

        broadcast(
            new NuevoPedidoRecibido($pedido)
        );

        EnviarConfirmacionPedido::dispatch($pedido)
            ->delay(now()->addSeconds(5));

        return response()->json([
            'message' => 'Pedido creado correctamente',
            'pedido_id' => $pedido->id,
        ], 201);
    }

    public function show(Pedido $pedido)
    {
        $pedido->load('items.producto');

        return response()->json($pedido, 200);
    }
}
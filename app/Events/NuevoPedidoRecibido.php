<?php

namespace App\Events;

use App\Models\Pedido;

use Illuminate\Broadcasting\Channel;

use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

use Illuminate\Foundation\Events\Dispatchable;

use Illuminate\Broadcasting\InteractsWithSockets;

use Illuminate\Queue\SerializesModels;

class NuevoPedidoRecibido implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Pedido $pedido
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('admin-panel'),
        ];
    }

    public function broadcastWith(): array
    {
        return [

            'id' => $this->pedido->id,

            'total' => $this->pedido->total,

            'cliente' => $this->pedido->user->name,

            'items_count' => $this->pedido->items->count(),

            'created_at' => $this->pedido
                ->created_at
                ->format('H:i:s'),

            'productos' => $this->pedido
                ->items
                ->map(function ($item) {

                    return [

                        'nombre' => $item->producto->nombre,

                        'descripcion' => $item->producto->descripcion,

                        'imagen_url' => $item->producto->imagen
                            ? asset('storage/' . $item->producto->imagen)
                            : null,

                        'cantidad' => $item->cantidad,

                        'precio' => $item->precio_unitario,

                    ];

                }),

        ];
    }
}
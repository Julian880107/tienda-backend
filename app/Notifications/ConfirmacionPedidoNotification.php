<?php

namespace App\Notifications;

use App\Models\Pedido;

use Illuminate\Bus\Queueable;

use Illuminate\Contracts\Queue\ShouldQueue;

use Illuminate\Notifications\Messages\MailMessage;

use Illuminate\Notifications\Notification;

class ConfirmacionPedidoNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Pedido $pedido
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->pedido->load('items.producto');

        $mail = (new MailMessage)
            ->subject('Compra realizada correctamente ✅')
            ->greeting('¡Hola, ' . $notifiable->name . '!')
            ->line('Tu compra fue procesada exitosamente.')
            ->line('Estos son los productos que compraste:');

        foreach ($this->pedido->items as $item) {
            $producto = $item->producto;

            $mail->line('━━━━━━━━━━━━━━━━━━━━')
                ->line('Producto: ' . $producto->nombre)
                ->line('Descripción: ' . $producto->descripcion)
                ->line('Cantidad: ' . $item->cantidad)
                ->line('Precio unitario: $' . number_format($item->precio_unitario, 2))
                ->line('Subtotal: $' . number_format($item->precio_unitario * $item->cantidad, 2));
        }

        $mail->line('━━━━━━━━━━━━━━━━━━━━')
            ->line('Total: $' . number_format($this->pedido->total, 2))
            ->line('Estado: ' . $this->pedido->estado)
            ->line('Gracias por comprar con nosotros.');

        return $mail;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'pedido_id' => $this->pedido->id,
        ];
    }
}
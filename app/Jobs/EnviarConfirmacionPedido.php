<?php

namespace App\Jobs;

use App\Models\Pedido;
use App\Notifications\ConfirmacionPedidoNotification;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Throwable;

class EnviarConfirmacionPedido implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(
        public Pedido $pedido
    ) {}

    public function handle(): void
    {
        $this->pedido->user->notify(
            new ConfirmacionPedidoNotification($this->pedido)
        );

        $this->pedido->update([
            'estado' => 'completado',
            'email_enviado_at' => now()->toDateTimeString(),
        ]);
    }

    public function failed(Throwable $e): void
    {
        Log::error(
            'Falló el envío del email del pedido ' . $this->pedido->id
        );
    }
}
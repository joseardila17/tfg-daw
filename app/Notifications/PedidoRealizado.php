<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PedidoRealizado extends Notification
{
    protected $pedidoId;
    protected $total;

    public function __construct($pedidoId, $total)
    {
        $this->pedidoId = $pedidoId;
        $this->total = $total;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('✅ ¡Pedido confirmado en Sportify!')
            ->greeting('Hola, ' . $notifiable->nombre . ' 👋')
            ->line('🎉 ¡Gracias por tu compra en **Sportify**!')
            ->line('Tu pedido ha sido procesado correctamente y se encuentra en preparación.')
            ->line("🛒 **Número de pedido:** #{$this->pedidoId}")
            ->line("💰 **Total:** {$this->total} €")
            ->line('📦 Te notificaremos cuando tu pedido esté en camino.')
            ->salutation('¡Gracias por confiar en nosotros! 🧡');
    }

    public function toDatabase($notifiable)
    {
        return [
            'mensaje' => '🎉 ¡Hola, ' . $notifiable->nombre . '! Tu pedido número **' . $this->pedidoId . '** ha sido realizado con éxito. 💰 Total: **' . $this->total . ' €**. ¡Gracias por comprar en Sportify!',
            'pedido_id' => $this->pedidoId,
            'total' => $this->total,
        ];
    }
}

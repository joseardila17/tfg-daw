<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Messages\MailMessage;

class SolicitudDevolucion extends Notification
{
    protected $pedidoId;
    protected $motivo;

    public function __construct($pedidoId, $motivo)
    {
        $this->pedidoId = $pedidoId;
        $this->motivo = $motivo;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Enviar la notificación por correo electrónico.
     *
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('📦 Pedido devuelto correctamente')
            ->greeting('Hola, ' . $notifiable->nombre . ' 👋')
            ->line('Hemos procesado correctamente la devolución de tu pedido.')
            ->line('🔁 **Motivo de la devolución:**')
            ->line("> {$this->motivo}")
            ->line('🆔 **ID del pedido:**')
            ->line("> {$this->pedidoId}")
            ->line('Si tienes alguna duda o necesitas asistencia adicional, no dudes en contactarnos.')
            ->salutation('Gracias por confiar en Sportify 💪');
    }

    public function toDatabase($notifiable)
    {
        return [
            'pedido_id' => $this->pedidoId,
            'motivo' => $this->motivo,
            'mensaje' => '✅ ¡Hola, ' . $notifiable->nombre . '! La devolución del pedido **' . $this->pedidoId . '** ha sido realizada con éxito. Motivo de la devolución: **' . $this->motivo . '**. Gracias por confiar en Sportify.',
        ];
    }
}

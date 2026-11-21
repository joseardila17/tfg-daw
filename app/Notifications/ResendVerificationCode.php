<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Contracts\Queue\ShouldQueue;

class ResendVerificationCode extends Notification implements ShouldQueue
{

    protected $codigo;

    public function __construct($codigo)
    {
        $this->codigo = $codigo;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🔁 Reenvío de código de verificación')
            ->greeting('Hola, ' . $notifiable->nombre . ' 👋')
            ->line('Has solicitado el reenvío de tu **código de verificación**.')
            ->line('Aquí tienes tu nuevo código:')
            ->line("> 🔐 **{$this->codigo}**")
            ->line('Por favor, introduce este código en la plataforma para verificar tu cuenta.')
            ->line('Si no realizaste esta solicitud, puedes ignorar este correo.')
            ->salutation('¡Gracias por confiar en Sportify! 💪');
    }
}

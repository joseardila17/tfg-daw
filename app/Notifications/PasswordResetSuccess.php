<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordResetSuccess extends Notification
{
    public function __construct() {}

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Enviar la notificación por correo electrónico.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🔐 Restablecimiento de contraseña exitoso')
            ->greeting('Hola, ' . $notifiable->nombre . ' 👋')
            ->line('✅ Tu contraseña ha sido restablecida correctamente.')
            ->line('Si **no solicitaste** este cambio, te recomendamos ponerte en contacto con nuestro equipo de soporte lo antes posible.')
            ->line('🔒 Mantén tu cuenta segura actualizando regularmente tu contraseña.')
            ->salutation('¡Gracias por ser parte de Sportify! 🧡');
    }

    public function toDatabase($notifiable)
    {
        return [
            'mensaje' => '🔐 ¡Hola, ' . $notifiable->nombre . '! Tu contraseña ha sido restablecida correctamente. Si no realizaste esta acción, contacta con nuestro equipo de soporte.',
        ];
    }
}

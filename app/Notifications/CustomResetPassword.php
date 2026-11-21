<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomResetPassword extends Notification
{
    // El token para enviarlo al correo para el uso en los parámetros
    protected $token;

    // Constructor para inicializar el token
    public function __construct($token)
    {
        $this->token = $token;
    }

    // Decidir donde se guarda/envía la notificación
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Enviar la notificación por correo electrónico.
     *
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🔐 Restablece tu contraseña en Sportify')
            ->greeting('Hola, ' . $notifiable->nombre . ' 👋')
            ->line('Hemos recibido una solicitud para restablecer tu contraseña.')
            ->line('Haz clic en el botón a continuación para continuar:')
            ->action('🔁 Restablecer contraseña', url(route('password.reset', [
                'token' => $this->token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false)))
            ->line('⚠️ Si no solicitaste este cambio, ignora este mensaje. Tu cuenta seguirá segura.')
            ->salutation('¡Gracias por confiar en Sportify! 🧡');
    }
}

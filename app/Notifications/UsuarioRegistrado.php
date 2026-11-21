<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class UsuarioRegistrado extends Notification
{
    // Código de verificación
    public $codigo;

    // Constructor para inicializar el código
    public function __construct($codigo)
    {
        $this->codigo = $codigo;
    }

    // Decidir donde se guarda/envía la notificación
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
            ->subject('🎉 ¡Bienvenido/a a Sportify!')
            ->greeting('Hola, ' . $notifiable->nombre . ' 👋')
            ->line('Gracias por unirte a **Sportify**, tu tienda de deportes favorita.')
            ->line('🎯 Aquí tienes tu **código de verificación**:')
            ->line("> 🔐 **{$this->codigo}**")
            ->line('Ingresa este código en la plataforma para activar tu cuenta y empezar a disfrutar de nuestras ofertas y productos exclusivos.')
            ->line('Si no fuiste tú quien se registró, puedes ignorar este mensaje.')
            ->salutation('¡Te damos la bienvenida a la familia Sportify! 💪');
    }

    /**
     * Enviar la notificación a la base de datos.
     *
     * @return array
     */
    public function toDatabase($notifiable)
    {
        return [
            'mensaje' => '🎉 ¡Bienvenido a Sportify, ' . $notifiable->nombre . '! Tu cuenta ha sido creada con éxito y ahora puedes disfrutar de nuestros productos exclusivos. 🏅',
            'codigo' => $this->codigo,
        ];
    }
}

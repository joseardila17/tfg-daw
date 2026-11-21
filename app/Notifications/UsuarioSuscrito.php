<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class UsuarioSuscrito extends Notification
{
    // Determina los canales por los que se enviará la notificación
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Notificación vía correo electrónico.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('✅ ¡Te has suscrito a nuestras novedades y ofertas!')
            ->greeting('Hola 👋')
            ->line('Gracias por suscribirte a las novedades y promociones de **Sportify**.')
            ->line('🏷️ Serás de los primeros en enterarte de nuestras ofertas exclusivas, lanzamientos de nuevos productos y eventos especiales.')
            ->line('⛹️‍♀️ Prepárate para disfrutar de lo mejor del deporte con descuentos únicos.')
            ->line('Si no solicitaste esta suscripción, puedes ignorar este mensaje.')
            ->salutation('¡Gracias por unirte a la comunidad Sportify! 💪');
    }
}

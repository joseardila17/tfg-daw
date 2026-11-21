<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class Contacto extends Notification
{
    protected $mensaje;
    protected $nombre;

    // Constructor para pasar el mensaje del usuario y su nombre al notificar
    public function __construct($mensaje, $nombre)
    {
        $this->mensaje = $mensaje;
        $this->nombre = $nombre;
    }

    // Determina los canales por los que se enviará la notificación
    public function via($notifiable)
    {
        return ['mail', 'database'];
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
            ->subject('¡Gracias por contactarnos! 🤝')
            ->greeting('Hola, ' . $this->nombre . ' 👋')  // Usamos $this->nombre
            ->line('Gracias por ponerte en contacto con nosotros. Hemos recibido tu mensaje y nuestro equipo de atención al cliente se pondrá en contacto contigo lo antes posible.')
            ->line('Aquí tienes un resumen de tu consulta:')
            ->line('Mensaje: ' . $this->mensaje)  // Añade el mensaje del usuario
            ->line('Nuestro equipo responderá a tu consulta en breve. ¡Gracias por tu paciencia!')
            ->salutation('¡Gracias por elegirnos! 🏅');
    }

    /**
     * Notificación vía base de datos.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toDatabase($notifiable)
    {
        return [
            'mensaje' => '✅ ¡Hola, ' . $notifiable->nombre . '! Nuevo mensaje de contacto recibido. Contactaremos de vuelta contigo en la menor brevedad de tiempo posible. Gracias por la paciencia.',
        ];
    }
}

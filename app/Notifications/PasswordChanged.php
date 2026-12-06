<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordChanged extends Notification
{
    use Queueable;

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tu contraseña de Facade cambió')
            ->greeting('Hola '.$notifiable->username)
            ->line('La contraseña de tu cuenta fue actualizada correctamente.')
            ->line('Si no realizaste este cambio, recupera tu cuenta de inmediato.')
            ->action('Iniciar sesión', route('login'))
            ->salutation('Facade');
    }
}

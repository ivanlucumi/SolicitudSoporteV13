<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends Notification
{
    /**
     * The password reset token.
     *
     * @var string
     */
    public $token;

    /**
     * Create a notification instance.
     *
     * @param  string  $token
     * @return void
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's channels.
     *
     * @param  mixed  $notifiable
     * @return array|string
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
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject('Restablecimiento de Contraseña - SIRIS')
            ->greeting('Cordial Saludo ' . $notifiable->name)
            ->line('Se ha remitido este correo por solicitud de restablecimiento de contraseña.')
            ->action('Restablecer Contraseña', $resetUrl)
            ->line('Este enlace para restablecer la contraseña caducará en ' . config('auth.passwords.users.expire', 60) . ' minutos.')
            ->line('Si no realizaste esta solicitud, puedes omitir este mensaje.')
            ->salutation('Atentamente, Equipo SIRIS');
    }
}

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
     * Optional mailer code to force during multi-account failover.
     */
    public ?string $mailerName = null;

    /**
     * Create a notification instance.
     *
     * @param  string  $token
     * @return void
     */
    public function __construct($token, ?string $mailerName = null)
    {
        $this->token = $token;
        $this->mailerName = $mailerName;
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
        $rawEmail = (string) $notifiable->getEmailForPasswordReset();
        $safeEmail = mb_check_encoding($rawEmail, 'UTF-8')
            ? $rawEmail
            : mb_convert_encoding($rawEmail, 'UTF-8', 'ISO-8859-1, WINDOWS-1252, UTF-8');

        $rawName = (string) ($notifiable->name ?? 'Usuario');
        $safeName = mb_check_encoding($rawName, 'UTF-8')
            ? $rawName
            : mb_convert_encoding($rawName, 'UTF-8', 'ISO-8859-1, WINDOWS-1252, UTF-8');

        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $safeEmail,
        ]);

        $mailMessage = (new MailMessage)
            ->subject('Restablecimiento de Contraseña - SIRIS')
            ->greeting('Cordial Saludo ' . $safeName)
            ->line('Se ha remitido este correo por solicitud de restablecimiento de contraseña.')
            ->action('Restablecer Contraseña', $resetUrl)
            ->line('Este enlace para restablecer la contraseña caducará en ' . config('auth.passwords.users.expire', 60) . ' minutos.')
            ->line('Si no realizaste esta solicitud, puedes omitir este mensaje.')
            ->salutation('Atentamente, Equipo SIRIS');

        if ($this->mailerName) {
            $mailMessage->mailer($this->mailerName);
        }

        return $mailMessage;
    }
}

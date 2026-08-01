<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LienReinitialisation extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $jeton) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('mot-de-passe.reinitialiser', $this->jeton));

        return (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe - SkillShare')
            ->greeting('Bonjour '.$notifiable->nom.' !')
            ->line('Vous recevez cet e-mail car une demande de réinitialisation de mot de passe a été faite pour votre compte.')
            ->line('Ce lien expire dans 60 minutes.')
            ->action('Réinitialiser mon mot de passe', $url)
            ->line('Si vous n\'êtes pas à l\'origine de cette demande, ignorez cet e-mail.');
    }
}

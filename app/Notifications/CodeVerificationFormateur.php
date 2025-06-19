<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CodeVerificationFormateur extends Notification
{
    use Queueable;

    public $formateur;
    public $code;

    public function __construct($formateur, $code)
    {
        $this->formateur = $formateur;
        $this->code = $code;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Votre code de vérification formateur')
            ->greeting('Bonjour ' . $this->formateur->prenom . ' ' . $this->formateur->nom . ',')
            ->line('Votre demande pour devenir formateur a été acceptée.')
            ->line('Voici votre code de vérification :' . $this->code . ' pour finaliser votre inscription.')
            ->line('Merci de le saisir lors de votre première connexion.');
    }
}
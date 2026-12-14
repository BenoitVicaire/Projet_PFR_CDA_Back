<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** EF-A05 : confirmation envoyée après la suppression du compte. */
class AccountDeleted extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Votre compte a été supprimé')
            ->greeting('Bonjour !')
            ->line('Votre compte et toutes ses données (catégories, opérations, budgets) ont été supprimés.')
            ->salutation('Cordialement');
    }
}

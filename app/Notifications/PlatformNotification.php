<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/**
 * Notification interne de la plateforme (BF19), enregistrée dans la table notifications.
 * Exemples : nouvelle annonce, nouveau devoir, devoir corrigé, réponse au forum.
 */
class PlatformNotification extends Notification
{
    public function __construct(
        public string $message,
        public string $url,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'url' => $this->url,
        ];
    }
}

<?php

namespace App\Notifications;

use App\Models\Chariot;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ClotureManquante extends Notification
{
    use Queueable;

    public function __construct(
        public Chariot $chariot,
        public string $date
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'chariot_id' => $this->chariot->id,
            'chariot_nom' => $this->chariot->nom,
            'date' => $this->date,
            'message' => "Le chariot « {$this->chariot->nom} » n'a pas déclaré sa clôture du {$this->date}.",
        ];
    }
}
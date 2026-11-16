<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewReservationNotification extends Notification
{
    use Queueable;

    protected $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Nouvelle réservation',
            'message' => 'Une nouvelle réservation #' .
                $this->reservation->user->name . '-' .
                $this->reservation->user->firstname . '' ,
                ' a été créée par un client.',
            'reservation_id' => $this->reservation->id,
            'montant' => $this->reservation->montant_total,
            'type' => 'new_reservation',
        ];
    }
}

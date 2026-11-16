<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReservationStatusNotification extends Notification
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
        if ($this->reservation->status === 'confirmed') {
            return [
                'title' => 'Réservation confirmée',
                'message' => 'Votre réservation' .
                    $this->reservation->name .
                    ' a été confirmée par l’administrateur.',
                'reservation_id' => $this->reservation->id,
                'type' => 'reservation_confirmed',
            ];
        }

        if ($this->reservation->status === 'cancelled') {
            return [
                'title' => 'Réservation annulée',
                'message' => 'Votre réservation' .
                    $this->reservation->id .
                    ' a été annulée par l’administrateur.',
                'reservation_id' => $this->reservation->id,
                'type' => 'reservation_cancelled',
            ];
        }

        return [
            'title' => 'Mise à jour de réservation',
            'message' => 'Votre réservation' .
                $this->reservation->id .
                ' a été mise à jour.',
            'reservation_id' => $this->reservation->id,
            'type' => 'reservation_update',
        ];
    }
}

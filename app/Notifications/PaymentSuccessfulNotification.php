<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentSuccessfulNotification extends Notification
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
        if ($notifiable->role === 'ADMIN') {
            return [
                'title' => 'Nouveau paiement',
                'message' => 'La réservation ' .
                    $this->reservation->user->name . '-' .
                    $this->reservation->user->firstname . '' ,
                    ' vient d’être payée par le client.',
                'reservation_id' => $this->reservation->id,
                'montant' => $this->reservation->montant_total,
                'type' => 'payment_received',
            ];
        }

        return [
            'title' => 'Paiement effectué',
            'message' => 'Votre paiement pour la réservation #' .
                $this->reservation->id .
                ' a été effectué avec succès.',
            'reservation_id' => $this->reservation->id,
            'montant' => $this->reservation->montant_total,
            'type' => 'payment_success',
        ];
    }
}

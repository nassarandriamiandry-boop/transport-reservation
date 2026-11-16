<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Notifications\ReservationStatusNotification;

class AdminReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['user', 'trajet'])
            ->latest()
            ->get();

        return view('admin.reservation.index', [
            'reservations'=> $reservations
        ]);
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'trajet']);

        return view('admin.reservation.show', [
            'reservation' => $reservation
        ]);
    }

    public function confirm(Reservation $reservation)
    {
        $reservation->status = 'confirmed';
        $reservation->save();

        $reservation->user->notify(
            new ReservationStatusNotification($reservation)
    );

    return redirect()
        ->route('admin.reservations.show', $reservation)
        ->with('success', 'La réservation a été confirmée avec succès.');
    }

    public function cancel(Reservation $reservation)
    {
        $reservation->status = 'cancelled';
        $reservation->save();

        $reservation->user->notify(
            new ReservationStatusNotification($reservation)
    );

    return redirect()
        ->route('admin.reservations.show', $reservation)
        ->with('success', 'La réservation a été annulée avec succès.');
    }
}

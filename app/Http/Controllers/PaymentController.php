<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservation;
use App\Notifications\PaymentSuccessfulNotification;

class PaymentController extends Controller
{
    public function show(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status !== 'confirmed') {
            return redirect()
                ->back()
                ->with('error', 'La réservation doit être confirmée avant le paiement.');
        }

        if ($reservation->payment_status === 'paid') {
            return redirect()
                ->route('reservations.show', $reservation)
                ->with('success', 'Cette réservation est déjà payée.');
        }

        $reservation->load('trajet');

        return view('payment.show', [
            'reservation' => $reservation
        ]);
    }


    public function process(Request $request, Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status !== 'confirmed') {
            return redirect()
                ->back()
                ->with('error', 'La réservation doit être confirmée avant le paiement.');
        }

        if ($reservation->payment_status === 'paid') {
            return redirect()
                ->route('reservations.show', $reservation)
                ->with('success', 'Cette réservation est déjà payée.');
        }


        $request->validate([
            'payment_method' => 'required|in:orange_money,mvola,airtel_money',
        ]);

        $reservation->load('trajet');

        return view('payment.form', [
            'reservation' => $reservation,
            'payment_method' => $request->payment_method,
        ]);
    }


    public function pay(Request $request, Reservation $reservation)
    {

        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }


        if ($reservation->status !== 'confirmed') {
            return redirect()
                ->back()
                ->with('error', 'La réservation doit être confirmée avant le paiement.');
        }


        if ($reservation->payment_status === 'paid') {
            return redirect()
                ->route('reservations.show', $reservation)
                ->with('success', 'Cette réservation est déjà payée.');
        }


        $request->validate([
            'payment_method' => 'required|in:orange_money,mvola,airtel_money',

            'telephone' => [
                'required',
                'string',
                'max:20'
            ],
        ]);

        $reservation->update([
            'payment_method' => $request->payment_method,
            'payment_status' => 'paid',
    ]);

    \App\Models\User::where('role', 'ADMIN')
    ->get()
    ->each(function ($admin) use ($reservation) {
        $admin->notify(
            new PaymentSuccessfulNotification($reservation)
        );
    });

        $reservation->user->notify(
        new PaymentSuccessfulNotification($reservation)
    );

        return view('payment.receipt', [
                'reservation' => $reservation
    ]);
        }
    }

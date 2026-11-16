<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Trajet;
use App\Models\User;
use App\Notifications\NewReservationNotification;

class ReservationController extends Controller
{
    public function reservation($id)
    {
        $trajet = Trajet::findOrFail($id);

        $reservations = Reservation::where('trajet_id', $id)
            ->pluck('places')
            ->toArray();

        $placesReservees = [];

        foreach ($reservations as $places) {
                $placesReservees = array_merge(
                $placesReservees,
                json_decode($places, true)
            );
        }

        return view('reservation.index', [
            'trajet' => $trajet,
            'placesReservees' => $placesReservees
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'trajet_id' => 'required',
            'nombre_places' => 'required',
            'places' => 'required|array|min:1',
            'telephone' => 'required',
        ]);

        $trajet = Trajet::findOrFail($request->trajet_id);

        $total = $trajet->prix * $request->nombre_places;

        if ($request->has('assurance')) {
            $total += 2000;
        }

        if ($request->has('bagage')) {
            $total += 1500;
        }

        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'trajet_id' => $request->trajet_id,
            'nombre_places' => $request->nombre_places,
            'places' => json_encode($request->places),
            'telephone' => $request->telephone,
            'assurance' => $request->has('assurance'),
            'bagage' => $request->has('bagage'),
            'montant_total' => $total,
            'status' => 'pending',
        ]);

        User::where('role', 'ADMIN')
            ->get()
            ->each(function ($admin) use ($reservation) {
                $admin->notify(
                    new NewReservationNotification($reservation)
                );
            });

        return redirect()
            ->route('profil')
            ->with(
                'success',
                'Réservation enregistrée avec succès'
            );
    }
}

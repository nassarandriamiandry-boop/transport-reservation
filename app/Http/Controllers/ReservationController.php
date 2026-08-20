<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Trajet;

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


    // Maka le trajet
    $trajet = Trajet::findOrFail($request->trajet_id);


    // Calcul prix
    $total = $trajet->prix * $request->nombre_places;


    // Assurance
    if ($request->has('assurance')) {
        $total += 2000;
    }


    // Bagage
    if ($request->has('bagage')) {
        $total += 1500;
    }


    Reservation::create([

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


    return redirect()
        ->route('profil')
        ->with(
            'success',
            'Réservation enregistrée avec succès'
        );
}
}

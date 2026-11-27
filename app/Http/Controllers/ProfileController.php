<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservation;

class ProfileController extends Controller
{

    public function index()
{
    $user = Auth::user();

    // Maka ny réservations rehetra an'ilay utilisateur
    $reservations = $user->reservations()
        ->with('trajet')
        ->latest()
        ->get();

    // Isan'ny réservations rehetra
    $totalReservations = $user->reservations()->count();

    // Isan'ny trajets efa lasa sy voamarina
    $trajetsTermines = $user->reservations()
        ->where('status', 'confirmed')
        ->whereHas('trajet', function ($query) {
            $query->whereDate('date_depart', '<', now()->toDateString());
        })
        ->count();

    // Totalin'ny vola efa naloa
    $totalDepense = $user->reservations()
        ->where('payment_status', 'paid')
        ->sum('montant_total');

    // Réservation manaraka
    $nextReservation = $user->reservations()
        ->with('trajet')
        ->whereIn('status', ['pending', 'confirmed'])
        ->whereHas('trajet', function ($query) {
            $query->whereDate('date_depart', '>=', now()->toDateString());
        })
        ->whereHas('trajet')
        ->join('trajets', 'reservations.trajet_id', '=', 'trajets.id')
        ->orderBy('trajets.date_depart')
        ->orderBy('trajets.heure_depart')
        ->select('reservations.*')
        ->first();

    return view('profile.index')
        ->with('user', $user)
        ->with('reservations', $reservations)
        ->with('totalReservations', $totalReservations)
        ->with('trajetsTermines', $trajetsTermines)
        ->with('totalDepense', $totalDepense)
        ->with('nextReservation', $nextReservation);
}

    public function reservations()
    {
        $reservations = Auth::user()
            ->reservations()
            ->with('trajet')
            ->latest()
            ->get();

        return view('profile.reservations', [
            'reservations' => $reservations
        ]);
    }


    public function reservationShow(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        $reservation->load('trajet');

        return view('profile.reservation-show', [
            'reservation' => $reservation
        ]);
    }

    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', [
            'user' => $user
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->email = $request->email;

        $user->save();

        return redirect()
            ->route('profil')
            ->with('success', 'Profil modifié avec succès');
    }
}

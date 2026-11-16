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

        return view('profile.index', [
            'user' => $user
        ]);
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

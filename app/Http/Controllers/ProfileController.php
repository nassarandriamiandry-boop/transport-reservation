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

            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email'

        ]);



        return redirect()
            ->route('profil')
            ->with('success','Profil modifié avec succès');

    }

}

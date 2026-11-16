<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class TrajetController extends Controller
{
    public function index()
    {
        $trajets = Trajet::latest()->get();

        return view('trajets.index')
            ->with('trajets', $trajets);
    }

    public function front()
    {
        $trajets = Trajet::latest()->get();

        return view('trajets.front')
            ->with('trajets', $trajets);
    }

    public function show($id)
    {
        $trajet = Trajet::findOrFail($id);

        return view('trajets.show')
            ->with('trajet', $trajet);
    }

    public function create()
    {
        $vehicules = Vehicule::latest()->get();

        return view('trajets.create')
            ->with('vehicules', $vehicules);
    }

    public function store(Request $request)
    {
        $request->validate([
            'depart' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
            'prix' => 'required|numeric',
            'vehicule_id' => 'required|exists:vehicules,id'
        ]);

        Trajet::create([
            'depart' => $request->depart,
            'destination' => $request->destination,
            'date_depart' => $request->date_depart,
            'heure_depart' => $request->heure_depart,
            'prix' => $request->prix,
            'vehicule_id' => $request->vehicule_id
        ]);

        return redirect()
            ->route('trajets.index')
            ->with('success', 'Trajet ajouté avec succès.');
    }

    public function edit($id)
    {
        $trajet = Trajet::findOrFail($id);

        $vehicules = Vehicule::latest()->get();

        return view('trajets.edit')
            ->with('trajet', $trajet)
            ->with('vehicules', $vehicules);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'depart' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
            'prix' => 'required|numeric',
            'vehicule_id' => 'required|exists:vehicules,id'
        ]);

        $trajet = Trajet::findOrFail($id);

        $trajet->update([
            'depart' => $request->depart,
            'destination' => $request->destination,
            'date_depart' => $request->date_depart,
            'heure_depart' => $request->heure_depart,
            'prix' => $request->prix,
            'vehicule_id' => $request->vehicule_id
        ]);

        return redirect()
            ->route('trajets.index')
            ->with('success', 'Trajet modifié avec succès.');
    }

    public function destroy($id)
    {
        $trajet = Trajet::findOrFail($id);

        $trajet->delete();

        return redirect()
            ->route('trajets.index')
            ->with('success', 'Trajet supprimé avec succès.');
    }
}

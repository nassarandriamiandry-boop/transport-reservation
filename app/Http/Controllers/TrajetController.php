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


    public function recherche(Request $request)
{
    $request->validate([
        'depart' => 'nullable|string|max:255',
        'destination' => 'nullable|string|max:255',
        'date_depart' => 'nullable|date',
        'nombre_places' => 'nullable|integer|min:1',
    ]);

    $trajets = Trajet::with('vehicule')

        // Fikarohana ny toerana iaingana
        ->when($request->filled('depart'), function ($query) use ($request) {
            $query->where('depart', 'LIKE', '%' . $request->depart . '%');
        })

        // Fikarohana ny toerana haleha
        ->when($request->filled('destination'), function ($query) use ($request) {
            $query->where('destination', 'LIKE', '%' . $request->destination . '%');
        })

        // Fikarohana araka ny daty
        ->when($request->filled('date_depart'), function ($query) use ($request) {
            $query->whereDate('date_depart', $request->date_depart);
        })

        // Fanamarinana ny isan'ny toerana mbola malalaka
        ->when($request->filled('nombre_places'), function ($query) use ($request) {

            $nombrePlaces = (int) $request->nombre_places;

            $query->whereHas('vehicule', function ($vehiculeQuery) use ($nombrePlaces) {

                $vehiculeQuery->whereRaw(
                    "vehicules.nombre_places - (
                        SELECT COALESCE(SUM(reservations.nombre_places), 0)
                        FROM reservations
                        WHERE reservations.trajet_id = trajets.id
                        AND reservations.status IN ('pending', 'confirmed')
                    ) >= ?",
                    [$nombrePlaces]
                );

            });

        })

        ->latest()
        ->get();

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

<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use Illuminate\Http\Request;

class TrajetController extends Controller
{
    /**
     * Afficher tous les trajets
     */
    public function index()
    {
        $trajets = Trajet::latest()->get();

        return view('trajets.index')->with('trajets', $trajets);
    }

    public function front()
    {
        $trajets = Trajet::latest()->get();

        return view('trajets.front')->with('trajets', $trajets);
    }


    public function show($id)
{
    $trajet = Trajet::findOrFail($id);

    return view('trajets.show', [
        'trajet' => $trajet
    ]);
}

    /**
     * Formulaire d'ajout
     */
    public function create()
    {
        return view('trajets.create');
    }

    /**
     * Enregistrer un trajet
     */
    public function store(Request $request)
    {
        $request->validate([
            'depart' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
            'prix' => 'required|numeric'
        ]);

        Trajet::create([
            'depart' => $request->depart,
            'destination' => $request->destination,
            'date_depart' => $request->date_depart,
            'heure_depart' => $request->heure_depart,
            'prix' => $request->prix
        ]);

        return redirect()->route('trajets.index')
            ->with('success', 'Trajet ajouté avec succès.');
    }

    /**
     * Formulaire de modification
     */
    public function edit($id)
    {
        $trajet = Trajet::findOrFail($id);

        return view('trajets.edit', [
            'trajet' => $trajet
        ]);
    }

    /**
     * Modifier un trajet
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'depart' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
            'prix' => 'required|numeric'
        ]);

        $trajet = Trajet::findOrFail($id);

        $trajet->update([
            'depart' => $request->depart,
            'destination' => $request->destination,
            'date_depart' => $request->date_depart,
            'heure_depart' => $request->heure_depart,
            'prix' => $request->prix
        ]);

        return redirect()->route('trajets.index')
            ->with('success', 'Trajet modifié avec succès.');
    }

    /**
     * Supprimer un trajet
     */
    public function destroy($id)
    {
        $trajet = Trajet::findOrFail($id);

        $trajet->delete();

        return redirect()->route('trajets.index')
            ->with('success', 'Trajet supprimé avec succès.');
    }
}

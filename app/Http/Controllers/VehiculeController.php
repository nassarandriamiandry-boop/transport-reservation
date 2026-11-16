<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehiculeController extends Controller
{
    public function index()
    {
        $vehicules = Vehicule::latest()->get();

        return view('admin.vehicules.index', compact('vehicules'));
    }

    public function create()
    {
        return view('admin.vehicules.create');
    }

    public function front()
    {
    $vehicules = Vehicule::latest()->get();

    return view('vehicules.index')
        ->with('vehicules', $vehicules);
    }

    public function store(Request $request)
    {
        $request->validate([
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'immatriculation' => 'required|string|max:255|unique:vehicules,immatriculation',
            'nombre_places' => 'required|integer|min:1',
            'couleur' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'statut' => 'required|in:disponible,en_service,maintenance',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('vehicules', 'public');
        }

        Vehicule::create($data);

        return redirect()
            ->route('admin.vehicules.index')
            ->with('success', 'Véhicule ajouté avec succès.');
    }

    public function show(Vehicule $vehicule)
    {
        return view('admin.vehicules.show', compact('vehicule'));
    }

    public function edit(Vehicule $vehicule)
    {
        return view('admin.vehicules.edit', compact('vehicule'));
    }

    public function update(Request $request, Vehicule $vehicule)
    {
        $request->validate([
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'immatriculation' => 'required|string|max:255|unique:vehicules,immatriculation,' . $vehicule->id,
            'nombre_places' => 'required|integer|min:1',
            'couleur' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'statut' => 'required|in:disponible,en_service,maintenance',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            if ($vehicule->photo) {
                Storage::disk('public')->delete($vehicule->photo);
            }

            $data['photo'] = $request->file('photo')->store('vehicules', 'public');
        }

        $vehicule->update($data);

        return redirect()
            ->route('admin.vehicules.index')
            ->with('success', 'Véhicule modifié avec succès.');
    }

    public function destroy(Vehicule $vehicule)
    {
        if ($vehicule->photo) {
            Storage::disk('public')->delete($vehicule->photo);
        }

        $vehicule->delete();

        return redirect()
            ->route('admin.vehicules.index')
            ->with('success', 'Véhicule supprimé avec succès.');
    }
}

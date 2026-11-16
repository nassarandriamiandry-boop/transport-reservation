<?php

namespace App\Http\Controllers;

use App\Models\Chauffeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChauffeurController extends Controller
{
    public function index()
    {
        $chauffeurs = Chauffeur::latest()->get();

        return view('admin.chauffeurs.index',[
            'chauffeurs'=> $chauffeurs
        ]);
    }

    public function create()
    {
        return view('admin.chauffeurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'telephone' => 'required|string|max:30|unique:chauffeurs,telephone',
            'email' => 'nullable|email|max:255|unique:chauffeurs,email',
            'numero_permis' => 'required|string|max:255|unique:chauffeurs,numero_permis',
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'statut' => 'required|in:disponible,en_course,indisponible',
        ]);

        $data = $request->only([
            'nom',
            'prenom',
            'telephone',
            'email',
            'numero_permis',
            'date_naissance',
            'adresse',
            'statut',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request
                ->file('photo')
                ->store('chauffeurs', 'public');
        }

        Chauffeur::create($data);

        return redirect()
            ->route('admin.chauffeurs.index')
            ->with('success', 'Chauffeur ajouté avec succès.');
    }

    public function show(Chauffeur $chauffeur)
    {
        return view('admin.chauffeurs.show',[
            'chauffeur'=> $chauffeur
        ]);
    }

    public function edit(Chauffeur $chauffeur)
    {
        return view('admin.chauffeurs.edit', [
            'chauffeur'=> $chauffeur
        ]);
    }

    public function update(Request $request, Chauffeur $chauffeur)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'telephone' => 'required|string|max:30|unique:chauffeurs,telephone,' . $chauffeur->id,
            'email' => 'nullable|email|max:255|unique:chauffeurs,email,' . $chauffeur->id,
            'numero_permis' => 'required|string|max:255|unique:chauffeurs,numero_permis,' . $chauffeur->id,
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'statut' => 'required|in:disponible,en_course,indisponible',
        ]);

        $data = $request->only([
            'nom',
            'prenom',
            'telephone',
            'email',
            'numero_permis',
            'date_naissance',
            'adresse',
            'statut',
        ]);

        if ($request->hasFile('photo')) {

            if (
                $chauffeur->photo &&
                Storage::disk('public')->exists($chauffeur->photo)
            ) {
                Storage::disk('public')->delete($chauffeur->photo);
            }

            $data['photo'] = $request
                ->file('photo')
                ->store('chauffeurs', 'public');
        }

        $chauffeur->update($data);

        return redirect()
            ->route('admin.chauffeurs.index')
            ->with('success', 'Chauffeur modifié avec succès.');
    }

    public function destroy(Chauffeur $chauffeur)
    {
        if (
            $chauffeur->photo &&
            Storage::disk('public')->exists($chauffeur->photo)
        ) {
            Storage::disk('public')->delete($chauffeur->photo);
        }

        $chauffeur->delete();

        return redirect()
            ->route('admin.chauffeurs.index')
            ->with('success', 'Chauffeur supprimé avec succès.');
    }
}

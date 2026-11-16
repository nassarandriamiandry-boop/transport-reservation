<?php

namespace App\Http\Controllers;

use App\Models\Chauffeur;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function accueil()
    {
        $chauffeurs = Chauffeur::latest()->get();

        return view('accueil', compact('chauffeurs'));
    }

    public function showChauffeur(Chauffeur $chauffeur)
    {
        return view('chauffeur.show', compact('chauffeur'));
    }
}

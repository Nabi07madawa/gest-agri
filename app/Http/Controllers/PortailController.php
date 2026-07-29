<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortailController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $producteur = $user->producteur;

        if (!$producteur) {
            return redirect('/')->with('error', 'Aucun producteur associé à ce compte.');
        }

        $producteur->load(['cooperative', 'parcelles.productions', 'distributions.intrant']);

        $totalSuperficie = $producteur->parcelles->sum('superficie');
        $totalProductions = $producteur->parcelles->flatMap->productions->count();
        $totalDistributions = $producteur->distributions->count();

        return view('portail.dashboard', compact('producteur', 'totalSuperficie', 'totalProductions', 'totalDistributions'));
    }

    public function parcelles()
    {
        $producteur = Auth::user()->producteur;
        $parcelles = $producteur->parcelles()->with('productions')->get();

        return view('portail.parcelles', compact('producteur', 'parcelles'));
    }

    public function distributions()
    {
        $producteur = Auth::user()->producteur;
        $distributions = $producteur->distributions()->with('intrant')->latest('date_distribution')->get();

        return view('portail.distributions', compact('producteur', 'distributions'));
    }

    public function profil()
    {
        $producteur = Auth::user()->producteur;
        $producteur->load('cooperative');

        return view('portail.profil', compact('producteur'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Producteur;
use App\Models\Production;
use App\Models\Finance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function ficheProducteur(Producteur $producteur)
    {
        $producteur->load(['cooperative', 'parcelles.productions', 'distributions.intrant']);

        $pdf = Pdf::loadView('pdf.fiche-producteur', compact('producteur'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("fiche-producteur-{$producteur->nom}-{$producteur->prenom}.pdf");
    }

    public function listeProducteurs()
    {
        $producteurs = Producteur::with('cooperative', 'parcelles')->get();

        $pdf = Pdf::loadView('pdf.liste-producteurs', compact('producteurs'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('liste-producteurs.pdf');
    }

    public function rapportProduction(Request $request)
    {
        $campagne = $request->get('campagne', '2025/2026');
        $productions = Production::with('parcelle.producteur')
            ->where('campagne', $campagne)
            ->get();

        $pdf = Pdf::loadView('pdf.rapport-production', compact('productions', 'campagne'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("rapport-production-{$campagne}.pdf");
    }

    public function rapportFinancier(Request $request)
    {
        $campagne = $request->get('campagne', '2025/2026');
        $finances = Finance::with('parcelle.producteur')
            ->where('campagne', $campagne)
            ->get();

        $revenus = $finances->where('type', 'Revenu')->sum('montant');
        $depenses = $finances->where('type', 'Dépense')->sum('montant');

        $pdf = Pdf::loadView('pdf.rapport-financier', compact('finances', 'campagne', 'revenus', 'depenses'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("rapport-financier-{$campagne}.pdf");
    }
}

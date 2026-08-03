<?php

namespace App\Http\Controllers\Comptabilite;

use App\Domain\Comptabilite\Models\EcritureComptable;
use Illuminate\Http\Request;

class EcritureImpressionController
{
    public function __invoke(Request $request)
    {
        $query = EcritureComptable::with(['journal', 'lignes.compte']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('numero_ecriture', 'like', '%' . $request->search . '%')
                  ->orWhere('libelle', 'like', '%' . $request->search . '%')
                  ->orWhere('reference_piece', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('journal')) {
            $query->where('journal_id', $request->journal);
        }

        if ($request->filled('module')) {
            $query->where('module_source', $request->module);
        }

        if ($request->filled('debut')) {
            $query->whereDate('date_ecriture', '>=', $request->debut);
        }

        if ($request->filled('fin')) {
            $query->whereDate('date_ecriture', '<=', $request->fin);
        }

        $ecritures = $query->orderBy('date_ecriture', 'desc')->orderBy('id', 'desc')->get();

        return view('comptabilite.ecritures-impression', compact('ecritures'));
    }
}

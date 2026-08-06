<?php

namespace App\Http\Controllers\Comptabilite;

use App\Domain\Comptabilite\Models\EcritureComptable;
use Illuminate\Http\Request;

class EcritureImpressionController
{
    public function __invoke(Request $request)
    {
        abort_unless($request->user()?->can('compabilite.ecriture.imprimer') && $request->user()->entite_id, 403);

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'statut' => ['nullable', 'in:BROUILLON,VALIDE,COMPTABILISE,ANNULE'],
            'journal' => ['nullable', 'integer'],
            'module' => ['nullable', 'string', 'max:30'],
            'debut' => ['nullable', 'date'],
            'fin' => ['nullable', 'date', 'after_or_equal:debut'],
        ]);

        $query = EcritureComptable::with(['journal', 'lignes.compte'])
            ->whereHas('journal', fn ($journal) => $journal->where('entite_id', $request->user()->entite_id));

        if (!empty($validated['search'])) {
            $query->where(function ($q) use ($validated) {
                $q->where('numero_ecriture', 'like', '%' . $validated['search'] . '%')
                  ->orWhere('libelle', 'like', '%' . $validated['search'] . '%')
                  ->orWhere('reference_piece', 'like', '%' . $validated['search'] . '%');
            });
        }

        if (!empty($validated['statut'])) {
            $query->where('statut', $validated['statut']);
        }

        if (!empty($validated['journal'])) {
            $query->where('journal_id', $validated['journal']);
        }

        if (!empty($validated['module'])) {
            $query->where('module_source', $validated['module']);
        }

        if (!empty($validated['debut'])) {
            $query->whereDate('date_ecriture', '>=', $validated['debut']);
        }

        if (!empty($validated['fin'])) {
            $query->whereDate('date_ecriture', '<=', $validated['fin']);
        }

        $ecritures = $query->orderBy('date_ecriture', 'desc')->orderBy('id', 'desc')->get();

        return view('comptabilite.ecritures-impression', compact('ecritures'));
    }
}

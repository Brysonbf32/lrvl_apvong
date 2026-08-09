<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Conge;
use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\Evaluation;
use Livewire\Attributes\Computed;
use Livewire\Component;

class RhRapportList extends Component
{
    #[Computed(persist: false)]
    public function stats(): array
    {
        $employes = Employe::with(['poste.departement', 'departement'])->get();
        $congesAnnee = Conge::with('employe')->whereYear('date_debut', now()->year)->get();
        $evaluations = Evaluation::with(['employe', 'evaluateur'])->whereYear('date_evaluation', now()->year)->get();

        return [
            'effectif' => $employes->count(),
            'actifs' => $employes->where('statut', 'ACTIF')->count(),
            'en_conge' => $employes->where('statut', 'CONGE')->count(),
            'suspendus' => $employes->where('statut', 'SUSPENDU')->count(),
            'sortis' => $employes->where('statut', 'SORTIE')->count(),
            'par_departement' => $employes->groupBy(fn ($e) => $e->departement?->nom ?? 'Sans département')->map->count(),
            'conges_total' => $congesAnnee->count(),
            'conges_approuves' => $congesAnnee->where('statut', 'APPROUVE')->count(),
            'conges_en_attente' => $congesAnnee->where('statut', 'EN_ATTENTE')->count(),
            'conges_refuses' => $congesAnnee->where('statut', 'REFUSE')->count(),
            'conges_jours' => (float) $congesAnnee->where('statut', 'APPROUVE')->sum('nb_jours'),
            'evaluations_total' => $evaluations->count(),
            'evaluations_moyenne' => round((float) ($evaluations->avg('note_globale') ?? 0), 2),
        ];
    }

    #[Computed(persist: false)]
    public function urlExportPdf(): string
    {
        return route('rh.rapports.export-pdf');
    }

    #[Computed(persist: false)]
    public function urlExportExcel(): string
    {
        return route('rh.rapports.export-excel');
    }

    public function render()
    {
        $departements = Departement::withCount('employes')->orderBy('nom')->get();
        $stats = $this->stats;

        return view('livewire.rh.rh-rapport-list', compact('departements', 'stats'))
            ->layout('layouts.erp');
    }
}

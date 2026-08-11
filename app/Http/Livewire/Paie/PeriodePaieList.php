<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\PeriodePaie;
use App\Services\PayrollService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PeriodePaieList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    protected $queryString = ['search', 'selectedStatut'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    #[On('periode-paie-saved')]
    public function refreshList(): void {}

    public function generer($id): void
    {
        $periode = PeriodePaie::findOrFail($id);

        if (! $periode->peutCalculer()) {
            $this->dispatch('notify', type: 'error', message: 'La période doit être en BROUILLON pour être calculée.');

            return;
        }

        $resultat = app(PayrollService::class)->genererPeriode($periode);

        if ($resultat['employes'] === 0) {
            $this->dispatch('notify', type: 'info', message: 'Aucun employé actif avec contrat pour cette période.');

            return;
        }

        if ($periode->statut !== 'CALCULEE') {
            $periode->transitionner('CALCULEE', auth()->id());
        }

        if ($resultat['anomalie_count'] > 0) {
            $this->dispatch('notify', type: 'warning', message: $resultat['employes'].' bulletin(s) généré(s), '.$resultat['anomalie_count'].' avec anomalie(s) bloquante(s). Corrigez-les avant validation.');
        } else {
            $this->dispatch('notify', type: 'success', message: $resultat['employes'].' bulletin(s) généré(s) sans anomalie bloquante.');
        }
    }

    public function transitionner($id, $statut): void
    {
        $periode = PeriodePaie::findOrFail($id);
        $payroll = app(PayrollService::class);

        $postValidation = in_array($statut, ['VERIFIEE', 'VALIDEE', 'APPROUVEE', 'PAYEE', 'COMPTABILISEE', 'CLOTUREE'], true);

        if ($postValidation) {
            $avecAnomalies = $periode->bulletins()
                ->get()
                ->filter(fn ($bulletin) => $payroll->aAnomaliesBloquantes($bulletin->anomalies ?? []))
                ->count();

            if ($avecAnomalies > 0) {
                $this->dispatch('notify', type: 'error', message: 'Validation impossible : '.$avecAnomalies.' bulletin(s) présentent des anomalies bloquantes.');

                return;
            }
        }

        if ($statut === 'PAYEE') {
            $nonPayes = $periode->bulletins()->where('statut', '!=', 'PAYE')->count();

            if ($nonPayes > 0) {
                $this->dispatch('notify', type: 'error', message: 'Tous les bulletins doivent être payés avant de marquer la période comme payée ('.$nonPayes.' restant(s)).');

                return;
            }
        }

        try {
            $periode->transitionner($statut, auth()->id());
            $this->dispatch('notify', type: 'success', message: 'Période passée au statut « '.$periode->statutLabel().' ».');
        } catch (\Throwable $e) {
            $this->dispatch('notify', type: 'error', message: $e->getMessage());
        }
    }

    public function supprimer($id): void
    {
        $periode = PeriodePaie::findOrFail($id);

        if (! $periode->estModifiable()) {
            $this->dispatch('notify', type: 'error', message: 'Seules les périodes en BROUILLON peuvent être supprimées.');

            return;
        }

        $periode->delete();
        $this->dispatch('notify', type: 'success', message: 'Période supprimée avec succès.');
    }

    public function render()
    {
        $query = PeriodePaie::query()->withCount('bulletins');

        if ($this->search) {
            $query->where(fn ($q) => $q->where('periode', 'like', '%'.$this->search.'%')
                ->orWhere('libelle', 'like', '%'.$this->search.'%'));
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        $periodes = $query->orderByDesc('periode')->paginate(10);

        return view('livewire.paie.periode-paie-list', compact('periodes'))
            ->layout('layouts.erp');
    }
}

<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\PeriodePaie;
use App\Services\PayrollService;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CalculPaieWorkspace extends Component
{
    public string $periode_id = '';

    public function updatedPeriodeId(): void
    {
        unset($this->periode, $this->bulletins, $this->totaux);
    }

    public function generer(): void
    {
        if (! $this->periode_id) {
            $this->dispatch('notify', type: 'error', message: 'Sélectionnez une période à calculer.');

            return;
        }

        $periode = PeriodePaie::findOrFail($this->periode_id);

        if (! $periode->peutCalculer()) {
            $this->dispatch('notify', type: 'error', message: 'La période doit être en BROUILLON ou CALCULEE pour être (re)calculée.');

            return;
        }

        $resultat = app(PayrollService::class)->genererPeriode($periode);

        unset($this->periode, $this->bulletins, $this->totaux);

        if ($resultat['employes'] === 0) {
            $this->dispatch('notify', type: 'info', message: 'Aucun employé actif avec contrat pour cette période.');

            return;
        }

        if ($periode->statut !== 'CALCULEE') {
            $periode->transitionner('CALCULEE', auth()->id());
        }

        if ($resultat['anomalie_count'] > 0) {
            $this->dispatch('notify', type: 'warning', message: $resultat['employes'].' bulletin(s) calculé(s), '.$resultat['anomalie_count'].' avec anomalie(s) bloquante(s). Corrigez-les avant validation.');
        } else {
            $this->dispatch('notify', type: 'success', message: $resultat['employes'].' bulletin(s) calculé(s) sans anomalie bloquante.');
        }
    }

    #[Computed(persist: false)]
    public function periodes(): Collection
    {
        return PeriodePaie::orderByDesc('periode')->get();
    }

    #[Computed(persist: false)]
    public function periode(): ?PeriodePaie
    {
        return $this->periode_id ? PeriodePaie::find($this->periode_id) : null;
    }

    #[Computed(persist: false)]
    public function bulletins(): Collection
    {
        if (! $this->periode) {
            return collect();
        }

        return BulletinPaie::with('employe.departement')
            ->where('periode_paie_id', $this->periode->id)
            ->orderBy('employe_id')
            ->get();
    }

    #[Computed(persist: false)]
    public function totaux(): array
    {
        $b = $this->bulletins;

        return [
            'brut' => (float) $b->sum('salaire_brut'),
            'net' => (float) $b->sum('salaire_net'),
            'deductions' => (float) $b->sum('total_deductions'),
            'charges' => (float) $b->sum('charges_patronales'),
            'effectifs' => $b->count(),
            'anomalies' => $b->filter(fn ($x) => ! empty($x->anomalies))->count(),
        ];
    }

    public function render()
    {
        return view('livewire.paie.calcul-paie-workspace');
    }
}

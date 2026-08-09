<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\CloturePaie;
use App\Events\PayrollProcessed;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class CloturePaieForm extends Component
{
    public ?int $cloture_id = null;

    public string $periode = '';

    public string $statut = 'CLOTURE';

    public $cloture_par = '';

    public ?string $date_cloture = null;

    public bool $showModal = false;

    protected $rules = [
        'periode' => 'required|string|max:7',
        'statut' => 'required|string|in:CLOTURE,ROUVRIR',
        'cloture_par' => 'required|exists:users,id',
        'date_cloture' => 'nullable|date',
    ];

    #[Computed(persist: false)]
    public function bulletinsPeriod(): array
    {
        if (! $this->periode) {
            return ['count' => 0, 'total_brut' => 0, 'total_net' => 0, 'total_charges_patronales' => 0];
        }

        $bulletins = BulletinPaie::with('lignes.rubrique')
            ->where('periode', $this->periode)
            ->get();

        $totalBrut = (float) $bulletins->sum('salaire_brut');
        $totalNet = (float) $bulletins->sum('salaire_net');

        $totalChargesPatronales = 0;
        foreach ($bulletins as $bulletin) {
            foreach ($bulletin->lignes as $ligne) {
                if ($ligne->rubrique && $ligne->rubrique->type_rubrique === 'COTISATION') {
                    $totalChargesPatronales += (float) $ligne->montant;
                }
            }
        }

        return [
            'count' => $bulletins->count(),
            'total_brut' => $totalBrut,
            'total_net' => $totalNet,
            'total_charges_patronales' => $totalChargesPatronales,
        ];
    }

    #[On('openCreateCloturePaie')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditCloturePaie')]
    public function openEdit($id): void
    {
        $cloture = CloturePaie::findOrFail($id);
        $this->cloture_id = $cloture->id;
        $this->periode = $cloture->periode;
        $this->statut = $cloture->statut;
        $this->cloture_par = $cloture->cloture_par;
        $this->date_cloture = $cloture->date_cloture?->format('Y-m-d\TH:i');
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->cloture_id = null;
        $this->periode = '';
        $this->statut = 'CLOTURE';
        $this->cloture_par = '';
        $this->date_cloture = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'periode' => $this->periode,
            'statut' => $this->statut,
            'cloture_par' => $this->cloture_par,
            'date_cloture' => $this->date_cloture ?: null,
        ];

        DB::transaction(function () use ($data) {
            if ($this->cloture_id) {
                $cloture = CloturePaie::findOrFail($this->cloture_id);
                $cloture->update($data);
                $message = 'Clôture mise à jour avec succès.';
            } else {
                $cloture = CloturePaie::create($data);

                if ($this->statut === 'CLOTURE') {
                    $totals = $this->bulletinsPeriod;

                    if ($totals['count'] > 0) {
                        PayrollProcessed::dispatch(
                            totalGross: $totals['total_brut'],
                            totalNet: $totals['total_net'],
                            totalEmployerCharges: $totals['total_charges_patronales'],
                            period: $this->periode,
                            payrollId: $cloture->id,
                            userId: $this->cloture_par,
                        );
                    }
                }

                $message = 'Clôture créée avec succès.'.
                    ($totals['count'] ?? 0 > 0 ? ' Écritures comptables générées pour '.($totals['count'] ?? 0).' bulletin(s).' : '');
            }

            $this->showModal = false;
            $this->dispatch('cloture-paie-saved');
            $this->dispatch('notify', type: 'success', message: $message);
        });
    }

    public function render()
    {
        $users = User::orderBy('nom')->orderBy('prenom')->get();

        return view('livewire.paie.cloture-paie-form', compact('users'));
    }
}

<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\CloturePaie;
use App\Domain\Paie\Models\PaiementSalaire;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Events\PayrollProcessed;
use App\Http\Livewire\Traits\HasBalance;
use App\Http\Livewire\Traits\WithFinancialValidation;
use App\Services\ReferenceGeneratorService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class PaiementSalaireForm extends Component
{
    use HasBalance, WithFinancialValidation;

    public ?int $paiement_id = null;

    public $bulletin_id = '';

    public string $date_paiement = '';

    public string $mode_paiement = '';

    public string $reference = '';

    public string $statut = 'EN_ATTENTE';

    public ?int $financial_account_id = null;

    public bool $showModal = false;

    protected $rules = [
        'bulletin_id' => 'required|exists:bulletins_paie,id',
        'date_paiement' => 'required|date',
        'mode_paiement' => 'required|string|in:VIREMENT,CHEQUE,ESPECES',
        'reference' => 'nullable|string|max:100',
        'statut' => 'required|string|in:EFFECTUE,EN_ATTENTE,ECHOUE',
        'financial_account_id' => 'nullable|exists:financial_accounts,id',
    ];

    protected $validationAttributes = [
        'bulletin_id' => 'bulletin de paie',
        'date_paiement' => 'date de paiement',
        'mode_paiement' => 'mode de paiement',
        'financial_account_id' => 'compte financier',
    ];

    #[Computed(persist: false)]
    public function bulletin(): ?BulletinPaie
    {
        if (! $this->bulletin_id) {
            return null;
        }

        return BulletinPaie::with('employe')->find($this->bulletin_id);
    }

    #[Computed(persist: false)]
    public function salaireNet(): float
    {
        return (float) ($this->bulletin?->salaire_net ?? 0);
    }

    #[Computed(persist: false)]
    public function salaireBrut(): float
    {
        return (float) ($this->bulletin?->salaire_brut ?? 0);
    }

    #[Computed(persist: false)]
    public function cotisations(): float
    {
        return $this->salaireBrut - $this->salaireNet;
    }

    #[Computed(persist: false)]
    public function estEffectue(): bool
    {
        return $this->statut === 'EFFECTUE';
    }

    #[Computed(persist: false)]
    public function prochaineReference(): string
    {
        return app(ReferenceGeneratorService::class)->preview('paiement_salaire');
    }

    #[Computed(persist: false)]
    public function soldeInsuffisant(): bool
    {
        if (! $this->estEffectue) {
            return false;
        }
        $net = $this->salaireNet;
        if ($net <= 0) {
            return false;
        }
        if ($this->financial_account_id) {
            $this->balanceAccountId = $this->financial_account_id;
            unset($this->soldeCompte);

            return $net > $this->soldeCompte;
        }

        return false;
    }

    #[Computed(persist: false)]
    public function peutSauvegarder(): bool
    {
        if ($this->soldeInsuffisant) {
            return false;
        }

        return true;
    }

    public function updatedFinancialAccountId($value): void
    {
        if ($value) {
            $this->balanceAccountId = (int) $value;
        }
    }

    #[On('openCreatePaiementSalaire')]
    public function openCreate($bulletinId = null): void
    {
        $this->resetForm();
        if ($bulletinId) {
            $this->bulletin_id = $bulletinId;
        }
        $this->showModal = true;
    }

    #[On('openEditPaiementSalaire')]
    public function openEdit($id): void
    {
        $paiement = PaiementSalaire::findOrFail($id);
        $this->paiement_id = $paiement->id;
        $this->bulletin_id = $paiement->bulletin_id;
        $this->date_paiement = $paiement->date_paiement?->format('Y-m-d');
        $this->mode_paiement = $paiement->mode_paiement;
        $this->reference = $paiement->reference;
        $this->statut = $paiement->statut;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->paiement_id = null;
        $this->bulletin_id = '';
        $this->date_paiement = '';
        $this->mode_paiement = '';
        $this->reference = '';
        $this->statut = 'EN_ATTENTE';
        $this->financial_account_id = null;
        $this->balanceAccountId = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if (CloturePaie::periodeFermee($this->bulletin?->periode ?? '')) {
            $this->addError('bulletin_id', 'La période de ce bulletin est clôturée. Paiement impossible.');
            $this->dispatch('notify', type: 'error', message: 'La période de ce bulletin est clôturée. Paiement impossible.');

            return;
        }

        if ($this->soldeInsuffisant) {
            $this->dispatch('notify', type: 'error', message: 'Solde du compte insuffisant pour ce paiement de '.usd($this->salaireNet).'.');

            return;
        }

        $this->demandeConfirmation(
            action: 'executerSave',
            title: 'Confirmer le paiement',
            message: 'Voulez-vous vraiment effectuer ce paiement de '.usd($this->salaireNet).' pour '.($this->bulletin?->employe?->nom ?? '').' ?'.
                "\nCette opération créera automatiquement :\n- une écriture comptable,\n- un mouvement de trésorerie,\n- la mise à jour du Grand Livre,\n- les rapports financiers.",
            type: 'danger',
        );
    }

    public function executerSave(): void
    {
        $this->validate();

        if (CloturePaie::periodeFermee($this->bulletin?->periode ?? '')) {
            $this->dispatch('notify', type: 'error', message: 'La période de ce bulletin est clôturée. Paiement impossible.');

            return;
        }

        DB::transaction(function () {
            $data = [
                'bulletin_id' => $this->bulletin_id,
                'date_paiement' => $this->date_paiement,
                'mode_paiement' => $this->mode_paiement,
                'reference' => $this->reference ?: null,
                'statut' => $this->statut,
            ];

            if ($this->paiement_id) {
                $paiement = PaiementSalaire::findOrFail($this->paiement_id);
                $oldStatut = $paiement->statut;
                $paiement->update($data);
                $message = 'Paiement mis à jour avec succès.';

                if ($this->statut === 'EFFECTUE' && $oldStatut !== 'EFFECTUE') {
                    $this->dispatchPayrollEvent($paiement);
                }
            } else {
                $paiement = PaiementSalaire::create($data);
                $message = 'Paiement créé avec succès.';

                if ($this->statut === 'EFFECTUE') {
                    $this->dispatchPayrollEvent($paiement);
                }
            }

            if ($this->statut === 'EFFECTUE') {
                BulletinPaie::whereKey($this->bulletin_id)->where('statut', '!=', 'PAYE')->update(['statut' => 'PAYE']);
            }

            $this->showModal = false;
            $this->dispatch('paiement-salaire-saved');
            $this->dispatch('notify', type: 'success', message: $message);
        });
    }

    private function dispatchPayrollEvent($paiement): void
    {
        $bulletin = $this->bulletin;
        $periode = $bulletin?->periode ?? now()->format('Y-m');

        PayrollProcessed::dispatch(
            totalGross: $this->salaireBrut,
            totalNet: $this->salaireNet,
            totalEmployerCharges: $this->cotisations,
            period: $periode,
            payrollId: $paiement->id,
            userId: auth()->id(),
        );
    }

    public function render()
    {
        $bulletins = BulletinPaie::with('employe')->orderByDesc('id')->get();
        $comptes = FinancialAccount::where('statut', 'ACTIVE')->orderBy('type')->orderBy('nom')->get();

        return view('livewire.paie.paiement-salaire-form', compact('bulletins', 'comptes'));
    }
}

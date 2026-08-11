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
        'mode_paiement' => 'required|string|in:BANQUE,MOBILE_MONEY,ESPECES,VIREMENT,CHEQUE',
        'reference' => 'nullable|string|max:100',
        'statut' => 'required|string|in:EFFECTUE,EN_ATTENTE,ECHOUE',
        'financial_account_id' => 'required_if:statut,EFFECTUE|exists:financial_accounts,id',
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
        if (! $this->estEffectue || $this->salaireNet <= 0) {
            return false;
        }

        if (! $this->financial_account_id) {
            return false;
        }

        $this->balanceAccountId = $this->financial_account_id;
        unset($this->soldeDisponibleCompte);

        return $this->salaireNet > $this->soldeDisponibleCompte;
    }

    #[Computed(persist: false)]
    public function soldeApresPaiement(): float
    {
        if (! $this->financial_account_id) {
            return 0;
        }

        $this->balanceAccountId = $this->financial_account_id;
        unset($this->soldeDisponibleCompte);

        return max(0, $this->soldeDisponibleCompte - $this->salaireNet);
    }

    #[Computed(persist: false)]
    public function comptesFiltres(): \Illuminate\Support\Collection
    {
        $types = in_array($this->mode_paiement, ['BANQUE', 'VIREMENT', 'CHEQUE'], true)
            ? [FinancialAccount::TYPE_BANK]
            : [FinancialAccount::TYPE_CASH];

        return FinancialAccount::where('statut', 'ACTIVE')
            ->whereIn('type', $types)
            ->orderBy('nom')
            ->get();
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
            $bulletin = BulletinPaie::with('employe')->find($bulletinId);

            if (! $bulletin || ! in_array($bulletin->statut, ['VALIDE', 'PAYE'], true)) {
                $this->dispatch('notify', type: 'error', message: 'Seuls les bulletins validés peuvent être payés.');

                return;
            }

            if ($bulletin->estPaye() || PaiementSalaire::where('bulletin_id', $bulletin->id)->exists()) {
                $this->dispatch('notify', type: 'error', message: 'Un paiement existe déjà pour ce bulletin.');

                return;
            }

            $this->bulletin_id = $bulletin->id;
            $this->mode_paiement = $bulletin->employe?->mode_paiement ?? '';
            $this->financial_account_id = $bulletin->employe?->compte_financier_id ?: null;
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

        if ($this->bulletin && ! in_array($this->bulletin->statut, ['VALIDE', 'PAYE'], true)) {
            $this->dispatch('notify', type: 'error', message: 'Seuls les bulletins validés peuvent être payés.');

            return;
        }

        if ($this->estEffectue && $this->bulletin?->estPaye()) {
            $this->dispatch('notify', type: 'error', message: 'Ce bulletin a déjà été payé.');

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

        try {
            DB::transaction(function () {
                // Verrouillage optimiste : le bulletin est rechargé sous transaction
                // pour empêcher tout double paiement concurrent.
                $bulletin = BulletinPaie::with('employe')->lockForUpdate()->findOrFail($this->bulletin_id);

                if (! in_array($bulletin->statut, ['VALIDE', 'PAYE'], true)) {
                    throw new \RuntimeException('Seuls les bulletins validés peuvent être payés.');
                }

                if ($this->statut === 'EFFECTUE') {
                    if ($bulletin->estPaye()) {
                        throw new \RuntimeException('Ce bulletin a déjà été payé.');
                    }

                    if (PaiementSalaire::where('bulletin_id', $bulletin->id)->where('statut', 'EFFECTUE')->exists()) {
                        throw new \RuntimeException('Un paiement effectué existe déjà pour ce bulletin.');
                    }

                    if (! $this->financial_account_id) {
                        throw new \RuntimeException('Un compte de paiement est obligatoire pour un paiement effectué.');
                    }

                    // Re-vérification du solde côté serveur (anti TOCTOU) :
                    // le moteur de posting la contrôle aussi (requires_balance_check).
                    $compte = FinancialAccount::find($this->financial_account_id);

                    if (! $compte || ! $compte->estSuffisant($this->salaireNet)) {
                        throw new \RuntimeException('Solde du compte insuffisant pour ce paiement de '.usd($this->salaireNet).'.');
                    }
                }

                $data = [
                    'bulletin_id' => $bulletin->id,
                    'employe_id' => $bulletin->employe_id,
                    'periode' => $bulletin->periode,
                    'montant' => $this->salaireNet,
                    'financial_account_id' => $this->financial_account_id,
                    'date_paiement' => $this->date_paiement,
                    'mode_paiement' => $this->mode_paiement,
                    'reference' => $this->reference ?: null,
                    'statut' => $this->statut,
                ];

                $payroll = app(\App\Services\PayrollService::class);

                if ($this->paiement_id) {
                    $paiement = PaiementSalaire::findOrFail($this->paiement_id);
                    $nouveau = false;
                } else {
                    // Réutilise un paiement en attente existant pour éviter la
                    // duplication (index unique bulletin_id).
                    $paiement = PaiementSalaire::where('bulletin_id', $bulletin->id)->first()
                        ?: new PaiementSalaire(['bulletin_id' => $bulletin->id, 'cree_par' => auth()->id()]);
                    $nouveau = ! $paiement->exists;
                }

                $oldStatut = $paiement->statut;

                if ($oldStatut === 'EFFECTUE' && $this->statut !== 'EFFECTUE') {
                    throw new \RuntimeException('Un paiement effectué ne peut pas être rétrogradé.');
                }

                $paiement->fill($data);
                $paiement->save();

                if ($this->statut === 'EFFECTUE' && $oldStatut !== 'EFFECTUE') {
                    $paiement = $payroll->payerBulletin($paiement);
                    $this->dispatchPayrollEvent($paiement);
                }

                if ($this->statut === 'EFFECTUE') {
                    BulletinPaie::whereKey($bulletin->id)->where('statut', '!=', 'PAYE')->update(['statut' => 'PAYE']);
                }

                $this->showModal = false;
                $this->dispatch('paiement-salaire-saved');
                $this->dispatch('notify', type: 'success', message: $nouveau ? 'Paiement créé avec succès.' : 'Paiement mis à jour avec succès.');
            });
        } catch (\Throwable $e) {
            $this->addError('bulletin_id', $e->getMessage());
            $this->dispatch('notify', type: 'error', message: $e->getMessage());
        }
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
        $bulletins = BulletinPaie::with('employe')
            ->whereIn('statut', ['VALIDE', 'PAYE'])
            ->orderByDesc('id')
            ->get();
        $comptes = $this->comptesFiltres;

        return view('livewire.paie.paiement-salaire-form', compact('bulletins', 'comptes'));
    }
}

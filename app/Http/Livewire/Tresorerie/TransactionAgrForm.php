<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\ActiviteAgr;
use App\Domain\Tresorerie\Models\TransactionAgr;
use App\Http\Livewire\Traits\HasBalance;
use App\Http\Livewire\Traits\WithFinancialValidation;
use App\Services\TreasuryService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class TransactionAgrForm extends Component
{
    use HasBalance, WithFinancialValidation;

    public ?int $transaction_id = null;

    public ?int $activite_agr_id = null;

    public string $date_transaction = '';

    public string $montant = '';

    public string $tiers = '';

    public string $mode_paiement = 'especes';

    public string $statut = 'valide';

    public ?int $caisse_id = null;

    public ?int $banque_id = null;

    public bool $showModal = false;

    protected $rules = [
        'activite_agr_id' => 'required|exists:activites_agr,id',
        'date_transaction' => 'required|date|before_or_equal:today',
        'montant' => 'required|numeric|min:0.01',
        'tiers' => 'nullable|string|max:255',
        'mode_paiement' => 'required|string|in:especes,cheque,virement,carte,mobile',
        'statut' => 'required|string|max:20',
        'caisse_id' => 'nullable|exists:caisses,id',
        'banque_id' => 'nullable|exists:banques,id',
    ];

    protected $validationAttributes = [
        'activite_agr_id' => 'activité AGR',
        'date_transaction' => 'date transaction',
        'montant' => 'montant',
        'mode_paiement' => 'mode de paiement',
        'caisse_id' => 'caisse',
        'banque_id' => 'banque',
    ];

    public function updatedCaisseId($value): void
    {
        $this->balanceCaisseId = $value;
        $this->banque_id = null;
        $this->balanceBanqueId = null;
    }

    public function updatedBanqueId($value): void
    {
        $this->balanceBanqueId = $value;
        $this->caisse_id = null;
        $this->balanceCaisseId = null;
    }

    #[Computed(persist: false)]
    public function activite(): ?ActiviteAgr
    {
        if (!$this->activite_agr_id) return null;
        return ActiviteAgr::find($this->activite_agr_id);
    }

    #[Computed(persist: false)]
    public function totalVentes(): float
    {
        if (!$this->activite_agr_id) return 0;
        return (float) TransactionAgr::where('activite_agr_id', $this->activite_agr_id)
            ->where('statut', 'valide')
            ->sum('montant');
    }

    #[On('openCreateTransactionAgr')]
    public function openCreate($activiteId): void
    {
        $this->resetForm();
        $this->activite_agr_id = $activiteId;
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->transaction_id = null;
        $this->activite_agr_id = null;
        $this->date_transaction = now()->format('Y-m-d');
        $this->montant = '';
        $this->tiers = '';
        $this->mode_paiement = 'especes';
        $this->statut = 'valide';
        $this->caisse_id = null;
        $this->banque_id = null;
        $this->balanceCaisseId = null;
        $this->balanceBanqueId = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->caisse_id && $this->banque_id) {
            $this->addError('banque_id', 'Choisissez une caisse OU une banque, pas les deux.');
            return;
        }
        if (!$this->caisse_id && !$this->banque_id) {
            $this->addError('caisse_id', 'Sélectionnez une caisse ou une banque.');
            return;
        }

        $activite = $this->activite;
        $this->demandeConfirmation(
            action: 'executerSave',
            title: 'Enregistrer la vente',
            message: "Confirmez la vente AGR de " . usd((float) $this->montant) . " ?\n\n" .
                "Activité : {$activite?->nom}\n" .
                "Mode : " . strtoupper($this->mode_paiement) . "\n\n" .
                "Un encaissement sera créé et l'écriture comptable générée.",
            type: 'info',
        );
    }

    public function executerSave(TreasuryService $treasury): void
    {
        $this->validate();

        DB::transaction(function () use ($treasury) {
            $activite = $this->activite;
            $amount = (float) $this->montant;
            $sourceUrl = request()?->url() . '?activite_id=' . $this->activite_agr_id;

            $mouvement = $treasury->creerEncaissement(
                module: SourceModule::AGR,
                montant: $amount,
                date: $this->date_transaction,
                caisseId: $this->caisse_id,
                banqueId: $this->banque_id,
                motif: 'Vente AGR: ' . ($activite?->nom ?? ''),
                tiers: $this->tiers,
                reference: 'AGR-' . $this->activite_agr_id . '-' . now()->format('YmdHis'),
                sourceId: $this->activite_agr_id,
                sourceUrl: $sourceUrl,
                paymentMethod: $this->mode_paiement,
            );

            $transaction = TransactionAgr::create([
                'activite_agr_id' => $this->activite_agr_id,
                'date_transaction' => $this->date_transaction,
                'montant' => $amount,
                'tiers' => $this->tiers ?: null,
                'mode_paiement' => $this->mode_paiement,
                'mouvement_id' => $mouvement->id,
                'statut' => $this->statut,
            ]);

            $this->showModal = false;
            $this->dispatch('transaction-saved', activiteId: $this->activite_agr_id);
            $this->dispatch('notify', type: 'success', message: 'Vente enregistrée. Écriture comptable et Grand Livre mis à jour.');
        });
    }

    public function render()
    {
        return view('livewire.tresorerie.transaction-agr-form', [
            'caisses' => \App\Domain\Tresorerie\Models\Caisse::where('statut', 'ACTIVE')->orderBy('nom')->get(),
            'banques' => \App\Domain\Tresorerie\Models\Banque::orderBy('nom_banque')->get(),
        ]);
    }
}

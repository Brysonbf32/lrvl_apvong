<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Http\Livewire\Traits\HasBalance;
use App\Http\Livewire\Traits\WithFinancialValidation;
use App\Services\ReferenceGeneratorService;
use App\Services\TransferEngine;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class TransfertForm extends Component
{
    use HasBalance;
    use WithFinancialValidation;

    public ?int $transfert_id = null;

    public string $montant = '';

    public string $date_transfert = '';

    public ?int $financial_account_source_id = null;

    public ?int $financial_account_dest_id = null;

    public string $motif = '';

    public string $notes = '';

    public bool $showModal = false;

    protected $rules = [
        'montant' => 'required|numeric|min:0.01',
        'date_transfert' => 'required|date|before_or_equal:today',
        'financial_account_source_id' => 'required|exists:financial_accounts,id',
        'financial_account_dest_id' => 'required|exists:financial_accounts,id|different:financial_account_source_id',
        'motif' => 'nullable|string|max:500',
        'notes' => 'nullable|string|max:1000',
    ];

    protected $validationAttributes = [
        'financial_account_source_id' => 'compte source',
        'financial_account_dest_id' => 'compte destination',
    ];

    public function updatedFinancialAccountSourceId($value): void
    {
        $this->balanceAccountId = $value;
    }

    public function updatedFinancialAccountDestId(): void
    {
        // Vérification auto si même compte (gérée par la règle different)
    }

    #[Computed(persist: false)]
    public function prochaineReference(): string
    {
        return app(ReferenceGeneratorService::class)->preview('posting', 'TRESORERIE');
    }

    #[Computed(persist: false)]
    public function sourceLabel(): string
    {
        $source = FinancialAccount::find($this->financial_account_source_id);
        $dest = FinancialAccount::find($this->financial_account_dest_id);

        if (! $source && ! $dest) {
            return '—';
        }

        $arrow = fn ($a) => $a?->estBanque() ? '🏦 Banque' : '💵 Caisse';

        return $source && $dest
            ? $arrow($source).' → '.$arrow($dest)
            : ($source ? $arrow($source).' → ?' : '? → '.$arrow($dest));
    }

    #[On('openCreateTransfert')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->transfert_id = null;
        $this->montant = '';
        $this->date_transfert = now()->format('Y-m-d');
        $this->financial_account_source_id = null;
        $this->financial_account_dest_id = null;
        $this->motif = '';
        $this->notes = '';
        $this->balanceAccountId = null;
        $this->resetErrorBag();
    }

    public function save(TransferEngine $engine): void
    {
        $this->validate();

        $this->demandeConfirmation(
            action: 'executerSave',
            title: 'Confirmer le transfert',
            message: 'Transfert de '.usd((float) $this->montant)."\n".
                $this->sourceLabel."\n\n".
                "Cette opération créera :\n- un décaissement sur la source\n- un encaissement sur la destination",
            type: 'info',
        );
    }

    public function executerSave(TransferEngine $engine): void
    {
        $this->validate();
        try {
            $engine->transferer(
                montant: (float) $this->montant,
                date: $this->date_transfert,
                accountSourceId: $this->financial_account_source_id,
                accountDestId: $this->financial_account_dest_id,
                motif: $this->motif,
                userId: auth()->id(),
            );

            $this->showModal = false;
            $this->dispatch('transfert-saved');
            $this->dispatch('notify', type: 'success', message: 'Transfert effectué avec succès.');
        } catch (\Exception $e) {
            $this->dispatch('notify', type: 'error', message: $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.tresorerie.transfert-form', [
            'accounts' => FinancialAccount::where('statut', 'ACTIVE')->orderBy('nom')->get(),
        ]);
    }
}

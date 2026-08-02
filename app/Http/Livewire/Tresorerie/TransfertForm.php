<?php

namespace App\Http\Livewire\Tresorerie;

use App\Services\TransferEngine;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class TransfertForm extends Component
{
    use \App\Http\Livewire\Traits\HasBalance;
    use \App\Http\Livewire\Traits\WithFinancialValidation;

    public ?int $transfert_id = null;
    public string $montant = '';
    public string $date_transfert = '';
    public string $type_transfert = 'caisse_to_caisse';
    public ?int $caisse_source_id = null;
    public ?int $banque_source_id = null;
    public ?int $caisse_dest_id = null;
    public ?int $banque_dest_id = null;
    public string $motif = '';
    public string $notes = '';
    public bool $showModal = false;

    protected $rules = [
        'montant' => 'required|numeric|min:0.01',
        'date_transfert' => 'required|date|before_or_equal:today',
        'type_transfert' => 'required|string|in:caisse_to_caisse,caisse_to_banque,banque_to_caisse,banque_to_banque',
        'caisse_source_id' => 'nullable|exists:caisses,id',
        'banque_source_id' => 'nullable|exists:banques,id',
        'caisse_dest_id' => 'nullable|exists:caisses,id',
        'banque_dest_id' => 'nullable|exists:banques,id',
        'motif' => 'nullable|string|max:500',
        'notes' => 'nullable|string|max:1000',
    ];

    protected $validationAttributes = [
        'caisse_source_id' => 'caisse source',
        'banque_source_id' => 'banque source',
        'caisse_dest_id' => 'caisse destination',
        'banque_dest_id' => 'banque destination',
    ];

    public function updatedTypeTransfert(): void
    {
        $this->caisse_source_id = null;
        $this->banque_source_id = null;
        $this->caisse_dest_id = null;
        $this->banque_dest_id = null;
    }

    public function updatedCaisseSourceId($value): void
    {
        $this->balanceCaisseId = $value;
    }

    public function updatedBanqueSourceId($value): void
    {
        $this->balanceBanqueId = $value;
    }

    public function updatedCaisseDestId(): void
    {
        // Vérification auto si même caisse
    }

    #[Computed(persist: false)]
    public function prochaineReference(): string
    {
        return app(\App\Services\ReferenceGeneratorService::class)->preview('posting', 'TRESORERIE');
    }

    #[Computed(persist: false)]
    public function sourceLabel(): string
    {
        return match ($this->type_transfert) {
            'caisse_to_caisse' => 'Caisse → Caisse',
            'caisse_to_banque' => 'Caisse → Banque',
            'banque_to_caisse' => 'Banque → Caisse',
            'banque_to_banque' => 'Banque → Banque',
            default => '—',
        };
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
        $this->type_transfert = 'caisse_to_caisse';
        $this->caisse_source_id = null;
        $this->banque_source_id = null;
        $this->caisse_dest_id = null;
        $this->banque_dest_id = null;
        $this->motif = '';
        $this->notes = '';
        $this->balanceCaisseId = null;
        $this->balanceBanqueId = null;
        $this->resetErrorBag();
    }

    public function save(TransferEngine $engine): void
    {
        $this->validate();

        if ($this->type_transfert === 'caisse_to_caisse' && $this->caisse_source_id === $this->caisse_dest_id) {
            $this->addError('caisse_dest_id', 'La caisse de destination doit être différente de la source.');
            return;
        }
        if ($this->type_transfert === 'banque_to_banque' && $this->banque_source_id === $this->banque_dest_id) {
            $this->addError('banque_dest_id', 'Le compte de destination doit être différent de la source.');
            return;
        }

        $this->demandeConfirmation(
            action: 'executerSave',
            title: 'Confirmer le transfert',
            message: "Transfert de " . usd((float) $this->montant) . "\n" .
                $this->sourceLabel . "\n\n" .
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
                caisseSourceId: $this->caisse_source_id,
                banqueSourceId: $this->banque_source_id,
                caisseDestId: $this->caisse_dest_id,
                banqueDestId: $this->banque_dest_id,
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
            'caisses' => \App\Domain\Tresorerie\Models\Caisse::where('statut', 'ACTIVE')->orderBy('nom')->get(),
            'banques' => \App\Domain\Tresorerie\Models\Banque::where('statut', 'ACTIVE')->orderBy('nom_banque')->get(),
        ]);
    }
}

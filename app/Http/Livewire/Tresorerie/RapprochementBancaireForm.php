<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Models\RapprochementBancaire;
use Livewire\Attributes\On;
use Livewire\Component;

class RapprochementBancaireForm extends Component
{
    public ?int $rapprochement_id = null;

    public ?int $financial_account_id = null;

    public string $periode = '';

    public string $solde_bancaire = '0.00';

    public string $solde_comptable = '0.00';

    public bool $showModal = false;

    protected $rules = [
        'financial_account_id' => 'required|exists:financial_accounts,id',
        'periode' => 'required|string|max:7',
        'solde_bancaire' => 'required|numeric',
        'solde_comptable' => 'required|numeric',
    ];

    #[On('openCreateRapprochement')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditRapprochement')]
    public function openEdit($id): void
    {
        $rapprochement = RapprochementBancaire::findOrFail($id);
        $this->rapprochement_id = $rapprochement->id;
        $this->financial_account_id = $rapprochement->financial_account_id ?? $rapprochement->banque?->financialAccount?->id;
        $this->periode = $rapprochement->periode;
        $this->solde_bancaire = $rapprochement->solde_bancaire;
        $this->solde_comptable = $rapprochement->solde_comptable;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->rapprochement_id = null;
        $this->financial_account_id = null;
        $this->periode = now()->format('Y-m');
        $this->solde_bancaire = '0.00';
        $this->solde_comptable = '0.00';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $compte = \App\Domain\Tresorerie\Models\FinancialAccount::find($this->financial_account_id);
        $data = [
            'financial_account_id' => $this->financial_account_id,
            'banque_id' => $compte?->estBanque() ? $compte->source_id : null,
            'periode' => $this->periode,
            'solde_bancaire' => $this->solde_bancaire,
            'solde_comptable' => $this->solde_comptable,
        ];

        if ($this->rapprochement_id) {
            $rapprochement = RapprochementBancaire::findOrFail($this->rapprochement_id);
            $rapprochement->update($data);
            $message = 'Rapprochement mis à jour avec succès.';
        } else {
            $data['date_rapprochement'] = now();
            $data['effectue_par'] = auth()->id();
            $data['statut'] = 'provisoire';
            RapprochementBancaire::create($data);
            $message = 'Rapprochement créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('rapprochement-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.tresorerie.rapprochement-bancaire-form', [
            'comptes' => \App\Domain\Tresorerie\Models\FinancialAccount::where('statut', 'ACTIVE')->orderBy('type')->orderBy('nom')->get(),
        ]);
    }
}

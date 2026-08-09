<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Tresorerie\Enums\SourceModule;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\TrancheFinancement;
use App\Http\Livewire\Traits\HasBalance;
use App\Http\Livewire\Traits\WithFinancialValidation;
use App\Services\AuditService;
use App\Services\ReferenceGeneratorService;
use App\Services\TreasuryService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class TrancheFinancementForm extends Component
{
    use HasBalance, WithFinancialValidation;

    public ?int $financement_id = null;

    public ?int $tranche_id = null;

    public string $numero_tranche = '';

    public string $montant_prevu = '';

    public string $date_prevue = '';

    public string $statut = 'prevu';

    public ?int $financial_account_id = null;

    public string $mode = 'create';

    public bool $showModal = false;

    protected $rules = [
        'financement_id' => 'required|exists:financements,id',
        'montant_prevu' => 'required|numeric|min:0.01',
        'date_prevue' => 'required|date',
        'statut' => 'required|string|in:prevu,debloque,annule',
        'numero_tranche' => 'required|string|max:50',
        'financial_account_id' => 'nullable|exists:financial_accounts,id',
    ];

    protected $validationAttributes = [
        'financement_id' => 'financement',
        'montant_prevu' => 'montant prévu',
        'date_prevue' => 'date prévue',
        'numero_tranche' => 'numéro de tranche',
        'financial_account_id' => 'compte de destination',
    ];

    public function updatedFinancialAccountId($value): void
    {
        $this->balanceAccountId = $value;
    }

    #[Computed(persist: false)]
    public function financement(): ?Financement
    {
        if (! $this->financement_id) {
            return null;
        }

        return Financement::with('bailleur')->find($this->financement_id);
    }

    #[Computed(persist: false)]
    public function montantRestantFinancement(): float
    {
        $f = $this->financement;
        if (! $f) {
            return 0;
        }
        $utilise = (float) TrancheFinancement::where('financement_id', $f->id)
            ->whereIn('statut', ['prevu', 'debloque'])
            ->sum('montant_prevu');

        return max(0, (float) $f->montant_accorde - $utilise);
    }

    #[On('openCreateTranche')]
    public function openCreate($financementId): void
    {
        $this->resetForm();
        $this->financement_id = $financementId;
        $this->mode = 'create';
        $this->numero_tranche = $this->prochaineReference;

        $this->showModal = true;
    }

    #[Computed(persist: false)]
    public function prochaineReference(): string
    {
        if (! $this->financement_id) {
            return 'T01';
        }

        return app(ReferenceGeneratorService::class)
            ->preview('tranche_financement', (string) $this->financement_id);
    }

    #[On('openDebloquerTranche')]
    public function openDebloquer($trancheId): void
    {
        $tranche = TrancheFinancement::findOrFail($trancheId);
        $this->tranche_id = $tranche->id;
        $this->financement_id = $tranche->financement_id;
        $this->numero_tranche = $tranche->numero_tranche;
        $this->montant_prevu = $tranche->montant_prevu;
        $this->date_prevue = $tranche->date_prevue?->format('Y-m-d');
        $this->statut = 'debloque';
        $this->mode = 'debloquer';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->tranche_id = null;
        $this->financement_id = null;
        $this->numero_tranche = '';
        $this->montant_prevu = '';
        $this->date_prevue = now()->format('Y-m-d');
        $this->statut = 'prevu';
        $this->financial_account_id = null;
        $this->balanceAccountId = null;
        $this->mode = 'create';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->mode === 'debloquer') {
            if (! $this->financial_account_id) {
                $this->addError('financial_account_id', 'Sélectionnez un compte financier de destination.');

                return;
            }

            $f = $this->financement;
            $this->demandeConfirmation(
                action: 'executerSave',
                title: 'Débloquer la tranche',
                message: "Confirmez le déblocage de la tranche {$this->numero_tranche} de ".
                    usd((float) $this->montant_prevu)." ?\n\n".
                    "Financement : {$f?->reference_contrat} ({$f?->bailleur?->nom})\n\n".
                    "Un encaissement sera créé, l'écriture comptable générée (débit 111, crédit 401).",
                type: 'info',
            );
        } else {
            $this->executerSave();
        }
    }

    public function executerSave(TreasuryService $treasury): void
    {
        $this->validate();

        DB::transaction(function () use ($treasury) {
            $data = [
                'financement_id' => $this->financement_id,
                'numero_tranche' => $this->numero_tranche,
                'montant_prevu' => $this->montant_prevu,
                'date_prevue' => $this->date_prevue,
                'statut' => $this->statut,
            ];

            if ($this->mode === 'debloquer') {
                $data['montant_recu'] = $this->montant_prevu;
                $data['date_reception'] = now()->format('Y-m-d');
            }

            if ($this->tranche_id) {
                $tranche = TrancheFinancement::findOrFail($this->tranche_id);

                if ($this->mode === 'debloquer' && $this->financial_account_id) {
                    $amount = (float) $this->montant_prevu;
                    $f = $this->financement;
                    $sourceUrl = request()?->url().'?id='.$this->financement_id;

                    $data['mouvement_id'] = $treasury->creerEncaissement(
                        module: SourceModule::TRANCHE_FINANCEMENT,
                        montant: $amount,
                        date: now()->format('Y-m-d'),
                        financialAccountId: $this->financial_account_id,
                        motif: 'Tranche reçue: '.($f?->reference_contrat ?? '').' - '.$this->numero_tranche,
                        reference: ($f?->reference_contrat ?? '').'-'.$this->numero_tranche,
                        sourceId: $this->financement_id,
                        sourceUrl: $sourceUrl,
                    )->id;
                }

                $old = $tranche->toArray();
                $tranche->update($data);
                $message = 'Tranche mise à jour avec succès.';

                app(AuditService::class)->logCustom(
                    action: $this->mode === 'debloquer' ? 'TRANCHE_DEBLOCAGE' : 'TRANCHE_MODIFICATION',
                    table: 'financements',
                    recordId: $this->financement_id,
                    oldValues: $old,
                    newValues: $data,
                );
            } else {
                $tranche = TrancheFinancement::create($data);
                $message = 'Tranche créée avec succès.';

                app(AuditService::class)->logCustom(
                    action: 'TRANCHE_AJOUT',
                    table: 'financements',
                    recordId: $this->financement_id,
                    newValues: $data,
                );
            }

            $this->showModal = false;
            $this->dispatch('tranche-saved', financementId: $this->financement_id);
            $this->dispatch('notify', type: 'success', message: $message);
        });
    }

    public function render()
    {
        return view('livewire.tresorerie.tranche-financement-form', [
            'accounts' => FinancialAccount::where('statut', 'ACTIVE')->orderBy('nom')->get(),
        ]);
    }
}

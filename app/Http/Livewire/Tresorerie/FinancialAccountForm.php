<?php

namespace App\Http\Livewire\Tresorerie;

use App\Domain\Core\Models\Devise;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\Banque;
use App\Domain\Tresorerie\Models\Caisse;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class FinancialAccountForm extends Component
{
    public ?int $account_id = null;

    public string $type = 'CASH';

    public string $nom = '';

    public ?int $responsable_id = null;

    public ?int $projet_id = null;

    public ?int $devise_id = null;

    public string $solde_ouverture = '0.00';

    public string $solde_actuel = '0.00';

    public string $solde_minimum = '0.00';

    public string $statut = 'ACTIVE';

    public string $date_ouverture = '';

    public string $date_cloture = '';

    public string $nom_banque = '';

    public string $numero_compte = '';

    public string $iban = '';

    public string $swift = '';

    public string $notes = '';

    public bool $showModal = false;

    protected $rules = [
        'type' => 'required|string|in:CASH,BANK',
        'nom' => 'required|string|max:255',
        'responsable_id' => 'nullable|exists:employes,id',
        'projet_id' => 'nullable|exists:financements,id',
        'devise_id' => 'nullable|exists:devises,id',
        'solde_ouverture' => 'required|numeric|min:0',
        'solde_actuel' => 'nullable|numeric|min:0',
        'solde_minimum' => 'required|numeric|min:0',
        'statut' => 'required|string|in:ACTIVE,INACTIVE,SUSPENDU',
        'date_ouverture' => 'nullable|date',
        'date_cloture' => 'nullable|date|after_or_equal:date_ouverture',
        'nom_banque' => 'nullable|string|max:255',
        'numero_compte' => 'nullable|string|max:100',
        'iban' => 'nullable|string|max:50',
        'swift' => 'nullable|string|max:20',
        'notes' => 'nullable|string|max:2000',
    ];

    protected $validationAttributes = [
        'type' => 'type de compte',
        'nom' => 'nom du compte',
        'devise_id' => 'devise',
        'solde_ouverture' => 'solde d\'ouverture',
        'solde_actuel' => 'solde actuel',
        'solde_minimum' => 'solde minimum',
        'nom_banque' => 'banque',
        'numero_compte' => 'numéro de compte',
        'date_ouverture' => 'date d\'ouverture',
        'date_cloture' => 'date de clôture',
    ];

    public function updatedType(): void
    {
        if ($this->type === 'CASH') {
            $this->nom_banque = '';
            $this->numero_compte = '';
            $this->iban = '';
            $this->swift = '';
        }
        $this->resetErrorBag('type');
    }

    #[On('openCreateCompteFinancier')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openCreateCaisse')]
    public function openCreateCaisse(): void
    {
        $this->resetForm();
        $this->type = 'CASH';
        $this->showModal = true;
    }

    #[On('openCreateBanque')]
    public function openCreateBanque(): void
    {
        $this->resetForm();
        $this->type = 'BANK';
        $this->showModal = true;
    }

    #[On('openEditCompteFinancier')]
    public function openEdit($id): void
    {
        $account = FinancialAccount::findOrFail($id);
        $this->loadAccount($account);
        $this->showModal = true;
    }

    #[On('openEditCaisse')]
    public function openEditCaisse($id): void
    {
        $account = FinancialAccount::where('source_table', 'caisses')->where('source_id', $id)->first();
        if (! $account) {
            $this->dispatch('notify', type: 'error', message: 'Aucun compte financier lié à cette caisse.');

            return;
        }
        $this->openEdit($account->id);
    }

    #[On('openEditBanque')]
    public function openEditBanque($id): void
    {
        $account = FinancialAccount::where('source_table', 'banques')->where('source_id', $id)->first();
        if (! $account) {
            $this->dispatch('notify', type: 'error', message: 'Aucun compte financier lié à cette banque.');

            return;
        }
        $this->openEdit($account->id);
    }

    private function loadAccount(FinancialAccount $account): void
    {
        $this->account_id = $account->id;
        $this->type = $account->type;
        $this->nom = $account->nom;
        $this->responsable_id = $account->responsable_id;
        $this->projet_id = $account->projet_id;
        $this->devise_id = $account->devise_id;
        $this->solde_ouverture = (string) (float) $account->solde_ouverture;
        $this->solde_actuel = (string) (float) $account->solde_actuel;
        $this->solde_minimum = (string) (float) $account->solde_minimum;
        $this->statut = $account->statut;
        $this->date_ouverture = $account->date_ouverture?->format('Y-m-d') ?? '';
        $this->date_cloture = $account->date_cloture?->format('Y-m-d') ?? '';
        $this->nom_banque = $account->nom_banque ?? '';
        $this->numero_compte = $account->numero_compte ?? '';
        $this->iban = $account->iban ?? '';
        $this->swift = $account->swift ?? '';
        $this->notes = $account->notes ?? '';
        $this->resetErrorBag();
    }

    public function resetForm(): void
    {
        $this->account_id = null;
        $this->type = 'CASH';
        $this->nom = '';
        $this->responsable_id = null;
        $this->projet_id = null;
        $this->devise_id = null;
        $this->solde_ouverture = '0.00';
        $this->solde_actuel = '0.00';
        $this->solde_minimum = '0.00';
        $this->statut = 'ACTIVE';
        $this->date_ouverture = '';
        $this->date_cloture = '';
        $this->nom_banque = '';
        $this->numero_compte = '';
        $this->iban = '';
        $this->swift = '';
        $this->notes = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $entiteId = auth()->user()?->entite_id ?? 1;
        $soldeActuel = $this->solde_actuel === '' ? $this->solde_ouverture : $this->solde_actuel;

        $data = [
            'nom' => $this->nom,
            'responsable_id' => $this->responsable_id ?: null,
            'projet_id' => $this->projet_id ?: null,
            'devise_id' => $this->devise_id ?: null,
            'solde_ouverture' => $this->solde_ouverture,
            'solde_actuel' => $soldeActuel,
            'solde_minimum' => $this->solde_minimum,
            'statut' => $this->statut,
            'date_ouverture' => $this->date_ouverture ?: null,
            'date_cloture' => $this->date_cloture ?: null,
            'notes' => $this->notes ?: null,
        ];

        if ($this->type === 'BANK') {
            $data['nom_banque'] = $this->nom_banque;
            $data['numero_compte'] = $this->numero_compte ?: null;
            $data['iban'] = $this->iban ?: null;
            $data['swift'] = $this->swift ?: null;
        }

        $message = '';

        DB::transaction(function () use ($data, $entiteId, &$message) {
            if ($this->account_id) {
                $account = FinancialAccount::findOrFail($this->account_id);
                $account->update($data);

                if ($account->source_table === 'caisses' && $account->source_id) {
                    $legacy = Caisse::find($account->source_id);
                    if ($legacy) {
                        $legacy->update($data);
                    }
                } elseif ($account->source_table === 'banques' && $account->source_id) {
                    $legacy = Banque::find($account->source_id);
                    if ($legacy) {
                        $legacy->update($data);
                    }
                }

                $message = 'Compte financier mis à jour avec succès.';
            } else {
                if ($this->type === 'CASH') {
                    $legacy = Caisse::create(array_merge($data, ['entite_id' => $entiteId]));
                    $sourceTable = 'caisses';
                } else {
                    $legacy = Banque::create(array_merge($data, ['entite_id' => $entiteId]));
                    $sourceTable = 'banques';
                }

                FinancialAccount::create(array_merge($data, [
                    'type' => $this->type,
                    'entite_id' => $entiteId,
                    'code' => $legacy->code,
                    'source_table' => $sourceTable,
                    'source_id' => $legacy->id,
                ]));

                $message = 'Compte financier créé avec succès.';
            }
        });

        $this->showModal = false;
        $this->dispatch('financial-account-saved');
        $this->dispatch('caisse-saved');
        $this->dispatch('banque-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.tresorerie.financial-account-form', [
            'responsables' => Employe::orderBy('nom')->get(),
            'devises' => Devise::orderBy('code')->get(),
            'projets' => Financement::orderBy('intitule')->get(),
        ]);
    }
}

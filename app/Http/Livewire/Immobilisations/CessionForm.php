<?php

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Cession;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class CessionForm extends Component
{
    public ?int $cession_id = null;

    public string $immobilisation_id = '';
    public string $date_cession = '';
    public string $valeur_cession = '';
    public string $motif = '';
    public string $acquereur = '';
    public string $valide_par = '';

    public bool $showModal = false;

    protected $rules = [
        'immobilisation_id' => 'required|exists:immobilisations,id',
        'date_cession' => 'required|date',
        'valeur_cession' => 'required|numeric|min:0',
        'motif' => 'required|string|max:500',
        'acquereur' => 'required|string|max:255',
        'valide_par' => 'nullable|exists:users,id',
    ];

    #[On('openCreateCession')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditCession')]
    public function openEdit($id): void
    {
        $item = Cession::findOrFail($id);
        $this->cession_id = $item->id;
        $this->immobilisation_id = (string) $item->immobilisation_id;
        $this->date_cession = $item->date_cession?->format('Y-m-d') ?? '';
        $this->valeur_cession = (string) $item->valeur_cession;
        $this->motif = $item->motif;
        $this->acquereur = $item->acquereur;
        $this->valide_par = (string) ($item->valide_par ?? '');
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->cession_id = null;
        $this->immobilisation_id = '';
        $this->date_cession = '';
        $this->valeur_cession = '';
        $this->motif = '';
        $this->acquereur = '';
        $this->valide_par = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'immobilisation_id' => $this->immobilisation_id,
            'date_cession' => $this->date_cession,
            'valeur_cession' => $this->valeur_cession,
            'motif' => $this->motif,
            'acquereur' => $this->acquereur,
            'valide_par' => $this->valide_par ?: null,
        ];

        if ($this->cession_id) {
            $item = Cession::findOrFail($this->cession_id);
            $item->update($data);
            $message = 'Cession mise à jour avec succès.';
        } else {
            Cession::create($data);
            $message = 'Cession créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('cession-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $immobilisations = Immobilisation::orderBy('designation')->get();
        $users = User::orderBy('nom')->orderBy('prenom')->get();

        return view('livewire.immobilisations.cession-form', compact('immobilisations', 'users'));
    }
}

<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\CloturePaie;
use App\Domain\Paie\Models\Prime;
use App\Domain\RH\Models\Employe;
use Livewire\Attributes\On;
use Livewire\Component;

class PrimeForm extends Component
{
    public ?int $prime_id = null;

    public $employe_id = '';

    public string $type_prime = '';

    public ?string $montant = null;

    public string $periode = '';

    public string $motif = '';

    public bool $showModal = false;

    protected $rules = [
        'employe_id' => 'required|exists:employes,id',
        'type_prime' => 'required|string|max:100',
        'montant' => 'required|numeric|min:0',
        'periode' => 'required|string|max:7',
        'motif' => 'nullable|string|max:500',
    ];

    #[On('openCreatePrime')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditPrime')]
    public function openEdit($id): void
    {
        $prime = Prime::findOrFail($id);
        $this->prime_id = $prime->id;
        $this->employe_id = $prime->employe_id;
        $this->type_prime = $prime->type_prime;
        $this->montant = $prime->montant;
        $this->periode = $prime->periode;
        $this->motif = $prime->motif;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->prime_id = null;
        $this->employe_id = '';
        $this->type_prime = '';
        $this->montant = null;
        $this->periode = '';
        $this->motif = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if (CloturePaie::periodeFermee($this->periode)) {
            $this->addError('periode', 'La période '.$this->periode.' est clôturée. Impossible d\'ajouter une prime.');
            $this->dispatch('notify', type: 'error', message: 'La période '.$this->periode.' est clôturée.');

            return;
        }

        $data = [
            'employe_id' => $this->employe_id,
            'type_prime' => $this->type_prime,
            'montant' => $this->montant,
            'periode' => $this->periode,
            'motif' => $this->motif ?: null,
        ];

        if ($this->prime_id) {
            $prime = Prime::findOrFail($this->prime_id);
            $prime->update($data);
            $message = 'Prime mise à jour avec succès.';
        } else {
            Prime::create($data);
            $message = 'Prime créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('prime-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $employes = Employe::orderBy('nom')->get();

        return view('livewire.paie.prime-form', compact('employes'));
    }
}

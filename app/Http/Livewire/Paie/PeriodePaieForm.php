<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\PeriodePaie;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class PeriodePaieForm extends Component
{
    public ?int $periode_id = null;

    public string $periode = '';

    public string $libelle = '';

    public string $date_debut = '';

    public string $date_fin = '';

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'periode' => ['required', 'string', 'max:7', Rule::unique('periodes_paie', 'periode')->ignore($this->periode_id)],
            'libelle' => ['required', 'string', 'max:150'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
        ];
    }

    protected $validationAttributes = [
        'periode' => 'période',
        'libelle' => 'libellé',
        'date_debut' => 'date de début',
        'date_fin' => 'date de fin',
    ];

    #[On('openCreatePeriodePaie')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->periode = now()->format('Y-m');
        $this->date_debut = now()->startOfMonth()->toDateString();
        $this->date_fin = now()->endOfMonth()->toDateString();
        $this->libelle = 'Paie de '.ucfirst(now()->translatedFormat('F Y'));
        $this->showModal = true;
    }

    #[On('openEditPeriodePaie')]
    public function openEdit($id): void
    {
        $periode = PeriodePaie::findOrFail($id);
        $this->periode_id = $periode->id;
        $this->periode = $periode->periode;
        $this->libelle = $periode->libelle;
        $this->date_debut = $periode->date_debut?->toDateString() ?? '';
        $this->date_fin = $periode->date_fin?->toDateString() ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->periode_id = null;
        $this->periode = '';
        $this->libelle = '';
        $this->date_debut = '';
        $this->date_fin = '';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'periode' => $this->periode,
            'libelle' => $this->libelle,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
        ];

        if ($this->periode_id) {
            $periode = PeriodePaie::findOrFail($this->periode_id);
            $periode->update($data);
            $message = 'Période mise à jour avec succès.';
        } else {
            $data['cree_par'] = auth()->id();
            PeriodePaie::create($data);
            $message = 'Période créée avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('periode-paie-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        return view('livewire.paie.periode-paie-form');
    }
}

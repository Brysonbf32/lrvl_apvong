<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\CloturePaie;
use App\Domain\RH\Models\Employe;
use Livewire\Attributes\On;
use Livewire\Component;

class BulletinPaieForm extends Component
{
    public ?int $bulletin_id = null;

    public $employe_id = '';

    public string $periode = '';

    public ?string $salaire_brut = null;

    public ?string $total_gains = null;

    public ?string $total_deductions = null;

    public ?string $salaire_net = null;

    public string $statut = 'BROUILLON';

    public ?int $document_id = null;

    public ?string $date_generation = null;

    public bool $showModal = false;

    protected $rules = [
        'employe_id' => 'required|exists:employes,id',
        'periode' => 'required|string|max:7',
        'salaire_brut' => 'nullable|numeric|min:0',
        'total_gains' => 'nullable|numeric|min:0',
        'total_deductions' => 'nullable|numeric|min:0',
        'salaire_net' => 'nullable|numeric|min:0',
        'statut' => 'required|string|in:BROUILLON,VALIDE,PAYE',
        'document_id' => 'nullable|exists:documents,id',
        'date_generation' => 'nullable|date',
    ];

    #[On('openCreateBulletinPaie')]
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('openEditBulletinPaie')]
    public function openEdit($id): void
    {
        $bulletin = BulletinPaie::findOrFail($id);
        $this->bulletin_id = $bulletin->id;
        $this->employe_id = $bulletin->employe_id;
        $this->periode = $bulletin->periode;
        $this->salaire_brut = $bulletin->salaire_brut;
        $this->total_gains = $bulletin->total_gains;
        $this->total_deductions = $bulletin->total_deductions;
        $this->salaire_net = $bulletin->salaire_net;
        $this->statut = $bulletin->statut;
        $this->document_id = $bulletin->document_id;
        $this->date_generation = $bulletin->date_generation?->format('Y-m-d\TH:i');
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->bulletin_id = null;
        $this->employe_id = '';
        $this->periode = '';
        $this->salaire_brut = null;
        $this->total_gains = null;
        $this->total_deductions = null;
        $this->salaire_net = null;
        $this->statut = 'BROUILLON';
        $this->document_id = null;
        $this->date_generation = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if (CloturePaie::periodeFermee($this->periode)) {
            $this->addError('periode', 'La période '.$this->periode.' est clôturée. Impossible d\'enregistrer un bulletin.');
            $this->dispatch('notify', type: 'error', message: 'La période '.$this->periode.' est clôturée.');

            return;
        }

        $data = [
            'employe_id' => $this->employe_id,
            'periode' => $this->periode,
            'salaire_brut' => $this->salaire_brut,
            'total_gains' => $this->total_gains,
            'total_deductions' => $this->total_deductions,
            'salaire_net' => $this->salaire_net,
            'statut' => $this->statut,
            'document_id' => $this->document_id ?: null,
            'date_generation' => $this->date_generation ?: null,
        ];

        if ($this->bulletin_id) {
            $bulletin = BulletinPaie::findOrFail($this->bulletin_id);
            $bulletin->update($data);
            $message = 'Bulletin mis à jour avec succès.';
        } else {
            BulletinPaie::create($data);
            $message = 'Bulletin créé avec succès.';
        }

        $this->showModal = false;
        $this->dispatch('bulletin-paie-saved');
        $this->dispatch('notify', type: 'success', message: $message);
    }

    public function render()
    {
        $employes = Employe::orderBy('nom')->get();

        return view('livewire.paie.bulletin-paie-form', compact('employes'));
    }
}

<?php

namespace App\Http\Livewire\RH;

use App\Domain\RH\Models\Conge;
use App\Domain\RH\Models\TypeConge;
use App\Services\AuditService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CongeList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    public string $selectedTypeConge = '';

    public int $total = 0;

    public int $enAttente = 0;

    public int $approuves = 0;

    public int $refuses = 0;

    public float $joursAnnee = 0;

    protected $queryString = ['search', 'selectedStatut', 'selectedTypeConge'];

    public function mount(): void
    {
        $this->loadStats();
    }

    public function loadStats(): void
    {
        $counts = Conge::selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $this->total = (int) $counts->sum();
        $this->enAttente = (int) ($counts['EN_ATTENTE'] ?? 0);
        $this->approuves = (int) ($counts['APPROUVE'] ?? 0);
        $this->refuses = (int) ($counts['REFUSE'] ?? 0);
        $this->joursAnnee = (float) Conge::where('statut', 'APPROUVE')
            ->whereYear('date_debut', now()->year)
            ->sum('nb_jours');
    }

    #[Computed(persist: false)]
    public function typesConge()
    {
        return TypeConge::orderBy('nom')->get();
    }

    #[Computed(persist: false)]
    public function urlExportPdf(): string
    {
        return route('rh.conges.export-pdf', [
            'search' => $this->search,
            'selectedStatut' => $this->selectedStatut,
            'selectedTypeConge' => $this->selectedTypeConge,
        ]);
    }

    #[Computed(persist: false)]
    public function urlExportExcel(): string
    {
        return route('rh.conges.export-excel', [
            'search' => $this->search,
            'selectedStatut' => $this->selectedStatut,
            'selectedTypeConge' => $this->selectedTypeConge,
        ]);
    }

    #[On('congeSaved')]
    public function refreshList(): void
    {
        $this->resetPage();
        $this->loadStats();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedTypeConge(): void
    {
        $this->resetPage();
    }

    public function approuver(int $id): void
    {
        $conge = Conge::findOrFail($id);

        if ($conge->statut !== 'EN_ATTENTE') {
            $this->dispatch('notify', type: 'error', message: 'Seuls les congés en attente peuvent être approuvés.');

            return;
        }

        $conge->valider(statut: 'APPROUVE');
        app(AuditService::class)->logCustom(
            action: 'APPROUVE',
            table: 'conges',
            recordId: $conge->id,
            oldValues: ['statut' => 'EN_ATTENTE'],
            newValues: ['statut' => 'APPROUVE'],
        );

        $this->loadStats();
        $this->dispatch('notify', type: 'success', message: 'Congé approuvé (jours : '.number_format((float) $conge->nb_jours, 1, ',', ' ').').');
    }

    public function refuser(int $id): void
    {
        $conge = Conge::findOrFail($id);

        if ($conge->statut !== 'EN_ATTENTE') {
            $this->dispatch('notify', type: 'error', message: 'Seuls les congés en attente peuvent être refusés.');

            return;
        }

        $conge->valider(statut: 'REFUSE');
        app(AuditService::class)->logCustom(
            action: 'REFUSE',
            table: 'conges',
            recordId: $conge->id,
            oldValues: ['statut' => 'EN_ATTENTE'],
            newValues: ['statut' => 'REFUSE'],
        );

        $this->loadStats();
        $this->dispatch('notify', type: 'success', message: 'Congé refusé.');
    }

    public function delete($id): void
    {
        $conge = Conge::findOrFail($id);

        if ($conge->statut === 'APPROUVE') {
            $this->dispatch('notify', type: 'error', message: 'Impossible de supprimer un congé approuvé.');

            return;
        }

        app(AuditService::class)->logDelete($conge);
        $conge->delete();
        $this->loadStats();
        $this->dispatch('notify', type: 'success', message: 'Congé supprimé avec succès.');
    }

    public function render()
    {
        $query = Conge::with(['employe', 'typeConge'])
            ->when($this->search, fn ($q) => $q->whereHas('employe', fn ($q) => $q->where('nom', 'like', '%'.$this->search.'%')->orWhere('prenom', 'like', '%'.$this->search.'%')))
            ->when($this->selectedStatut, fn ($q) => $q->where('statut', $this->selectedStatut))
            ->when($this->selectedTypeConge, fn ($q) => $q->where('type_conge_id', $this->selectedTypeConge))
            ->orderBy('created_at', 'desc');

        $conges = $query->paginate(10);

        return view('livewire.rh.conge-list', compact('conges'))
            ->layout('layouts.erp');
    }
}

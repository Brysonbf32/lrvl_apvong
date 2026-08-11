<?php

namespace App\Http\Livewire\Paie;

use App\Domain\Paie\Models\ParametrePaie;
use Livewire\Component;
use Livewire\WithPagination;

class ParametrePaieList extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sauver($id, $valeur): void
    {
        $parametre = ParametrePaie::findOrFail($id);

        if ($parametre->type === 'number' && ! is_numeric($valeur)) {
            $this->dispatch('notify', type: 'error', message: 'Valeur numérique requise pour « '.$parametre->libelle.' ».');

            return;
        }

        $parametre->update(['valeur' => (string) $valeur]);
        $this->dispatch('notify', type: 'success', message: 'Paramètre « '.$parametre->libelle.' » mis à jour.');
    }

    public function render()
    {
        $query = ParametrePaie::query();

        if ($this->search) {
            $query->where(fn ($q) => $q->where('cle', 'like', '%'.$this->search.'%')
                ->orWhere('libelle', 'like', '%'.$this->search.'%'));
        }

        $parametres = $query->orderBy('cle')->paginate(15);

        return view('livewire.paie.parametre-paie-list', compact('parametres'))
            ->layout('layouts.erp');
    }
}

<?php

namespace App\Http\Livewire\Comptabilite;

use App\Domain\Comptabilite\Models\EcritureComptable;
use App\Domain\Comptabilite\Models\Journal;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EcritureComptableList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedStatut = '';

    public string $selectedJournal = '';

    public string $selectedModule = '';

    public string $dateDebut = '';

    public string $dateFin = '';

    public ?int $detailId = null;

    protected $queryString = ['search', 'selectedStatut', 'selectedJournal', 'selectedModule', 'dateDebut', 'dateFin'];

    #[Computed]
    public function journaux()
    {
        return Journal::orderBy('code')->get();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatut(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedJournal(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedModule(): void
    {
        $this->resetPage();
    }

    public function updatingDateDebut(): void
    {
        $this->resetPage();
    }

    public function updatingDateFin(): void
    {
        $this->resetPage();
    }

    public function filter(): void
    {
        $this->resetPage();
    }

    #[On('ecriture-saved')]
    public function refreshList(): void
    {
    }

    public function showDetail($id): void
    {
        $this->detailId = (int) $id;
    }

    public function closeDetail(): void
    {
        $this->detailId = null;
    }

    public function delete($id): void
    {
        $ecriture = EcritureComptable::findOrFail($id);

        if (in_array($ecriture->statut, ['COMPTABILISE', 'ANNULE'])) {
            $this->dispatch('notify', type: 'error', message: 'Impossible de supprimer une écriture comptabilisée ou annulée. Utilisez une contre-passation (annulation).');
            return;
        }

        if (!$this->canSupprimer()) {
            $this->dispatch('notify', type: 'error', message: 'Vous n\'avez pas la permission de supprimer des écritures.');
            return;
        }

        $ecriture->lignes()->delete();
        $ecriture->delete();

        $this->dispatch('notify', type: 'success', message: 'Écriture supprimée avec succès.');
    }

    public function canCreer(): bool
    {
        return auth()->user()->can('compabilite.ecriture.creer');
    }

    public function canSupprimer(): bool
    {
        return auth()->user()->can('compabilite.ecriture.supprimer');
    }

    public function canExporter(): bool
    {
        return auth()->user()->can('compabilite.ecriture.exporter');
    }

    public function exportCsv(): StreamedResponse
    {
        if (!$this->canExporter()) {
            $this->dispatch('notify', type: 'error', message: 'Vous n\'avez pas la permission d\'exporter.');
            return response()->streamDownload(function () {
            }, 'vide.csv');
        }

        $ecritures = $this->query()->with(['journal', 'lignes'])->get();

        $filename = 'ecritures-comptables-' . now()->format('Y-m-d-Hi') . '.csv';

        return response()->streamDownload(function () use ($ecritures) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'N° écriture', 'Journal', 'Date', 'Libellé', 'Pièce', 'Module',
                'Débit', 'Crédit', 'Solde', 'Statut', 'Créé par', 'Validé par',
            ]);

            foreach ($ecritures as $ecriture) {
                $debit = (float) $ecriture->lignes->sum('debit');
                $credit = (float) $ecriture->lignes->sum('credit');
                fputcsv($handle, [
                    $ecriture->numero_ecriture,
                    $ecriture->journal?->code,
                    $ecriture->date_ecriture?->format('d/m/Y'),
                    $ecriture->libelle,
                    $ecriture->reference_piece,
                    $ecriture->module_source_label,
                    number_format($debit, 2, ',', ''),
                    number_format($credit, 2, ',', ''),
                    number_format($debit - $credit, 2, ',', ''),
                    $ecriture->statut,
                    $ecriture->creePar?->name,
                    $ecriture->validePar?->name,
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportExcel(): StreamedResponse
    {
        return $this->exportCsv();
    }

    public function imprimer(): void
    {
        $params = array_filter([
            'search' => $this->search ?: null,
            'statut' => $this->selectedStatut ?: null,
            'journal' => $this->selectedJournal ?: null,
            'module' => $this->selectedModule ?: null,
            'debut' => $this->dateDebut ?: null,
            'fin' => $this->dateFin ?: null,
        ]);

        $url = route('comptabilite.ecritures.impression', $params);

        $this->js("window.open('" . $url . "', '_blank', 'noopener')");
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        $query = EcritureComptable::query()->with(['journal']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('numero_ecriture', 'like', '%' . $this->search . '%')
                  ->orWhere('libelle', 'like', '%' . $this->search . '%')
                  ->orWhere('reference_piece', 'like', '%' . $this->search . '%')
                  ->orWhereHas('lignes', function ($l) {
                      $l->whereHas('compte', function ($c) {
                          $c->where('code', 'like', '%' . $this->search . '%')
                            ->orWhere('libelle', 'like', '%' . $this->search . '%');
                      });
                  });
            });
        }

        if ($this->selectedStatut) {
            $query->where('statut', $this->selectedStatut);
        }

        if ($this->selectedJournal) {
            $query->where('journal_id', $this->selectedJournal);
        }

        if ($this->selectedModule) {
            $query->where('module_source', $this->selectedModule);
        }

        if ($this->dateDebut) {
            $query->whereDate('date_ecriture', '>=', $this->dateDebut);
        }

        if ($this->dateFin) {
            $query->whereDate('date_ecriture', '<=', $this->dateFin);
        }

        return $query;
    }

    public function render()
    {
        $ecritures = $this->query()->orderBy('date_ecriture', 'desc')->orderBy('id', 'desc')->paginate(10);

        $detail = null;
        if ($this->detailId) {
            $detail = EcritureComptable::with(['lignes.compte', 'lignes.projet', 'lignes.bailleur', 'creePar', 'validePar', 'updatedPar'])
                ->find($this->detailId);
        }

        return view('livewire.comptabilite.ecriture-comptable-list', [
            'ecritures' => $ecritures,
            'detail' => $detail,
        ])->layout('layouts.erp');
    }
}

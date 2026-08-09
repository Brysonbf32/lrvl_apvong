<?php

declare(strict_types=1);

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Cession;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\ImmobilisationHistorique;
use App\Services\AuditService;
use Livewire\Attributes\On;
use Livewire\Component;

class CessionForm extends Component
{
    public ?int $immobilisation_id = null;

    public string $acquereur = '';

    public string $date_cession = '';

    public string $valeur_cession = '';

    public string $mode_paiement = 'ESPECES';

    public string $commentaire = '';

    public bool $suggestion_automatique = false;

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'acquereur' => 'required|string|max:150',
            'date_cession' => 'required|date',
            'valeur_cession' => 'required|numeric|min:0',
            'mode_paiement' => 'required|in:'.implode(',', Cession::MODES_PAIEMENT),
            'commentaire' => 'nullable|string|max:1000',
        ];
    }

    #[On('openCession')]
    public function open($id, $suggestion = false): void
    {
        $this->immobilisation_id = (int) $id;
        $immo = Immobilisation::findOrFail($this->immobilisation_id);

        $this->acquereur = '';
        $this->date_cession = now()->toDateString();
        $this->valeur_cession = (string) $immo->valeurResiduelle();
        $this->mode_paiement = 'ESPECES';
        $this->commentaire = '';
        $this->suggestion_automatique = (bool) $suggestion;
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->reset('acquereur', 'date_cession', 'valeur_cession', 'mode_paiement', 'commentaire');
        $this->suggestion_automatique = false;
        $this->immobilisation_id = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->authorize('immobilisation.cession.creer');
        $this->validate();

        $immo = Immobilisation::findOrFail($this->immobilisation_id);
        if ($immo->estFinalise()) {
            $this->dispatch('notify', type: 'error', message: 'Impossible de créer une cession sur un matériel déjà cédé ou mis au rebut.');

            return;
        }

        $cession = Cession::create([
            'immobilisation_id' => $immo->id,
            'date_cession' => $this->date_cession,
            'valeur_cession' => $this->valeur_cession,
            'motif' => $this->commentaire ?: null,
            'acquereur' => $this->acquereur,
            'mode_paiement' => $this->mode_paiement,
            'statut' => 'EN_ATTENTE',
            'commentaire' => $this->commentaire ?: null,
            'suggestion_automatique' => $this->suggestion_automatique,
            'cree_par' => auth()->id(),
        ]);

        if (! in_array($immo->statut, ['CEDE', 'MIS_AU_REBUT'], true)) {
            $immo->update(['statut' => 'A_CEDER']);
        }

        ImmobilisationHistorique::create([
            'immobilisation_id' => $immo->id,
            'user_id' => auth()->id(),
            'action' => 'CESSION',
            'libelle' => 'Cession n°'.$cession->id.' enregistrée pour '.$this->acquereur
                .($this->suggestion_automatique ? ' (proposition automatique)' : ''),
            'nouvelle_valeur' => $cession->toArray(),
            'date_evenement' => now(),
        ]);

        app(AuditService::class)->logCustom(
            action: $this->suggestion_automatique ? 'CESSION_SUGGEREE' : 'CESSION_CREEE',
            table: 'immobilisations',
            recordId: $immo->id,
            newValues: $cession->toArray(),
        );
        app(AuditService::class)->logCreate($cession);

        $this->showModal = false;
        $this->dispatch('immobilisation-refresh');
        $this->dispatch('notify', type: 'success', message: 'Cession enregistrée. Elle requiert une validation humaine.');
    }

    public function render()
    {
        return view('livewire.immobilisations.cession-form');
    }
}

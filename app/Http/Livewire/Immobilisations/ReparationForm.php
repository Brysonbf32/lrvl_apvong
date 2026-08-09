<?php

declare(strict_types=1);

namespace App\Http\Livewire\Immobilisations;

use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\ImmobilisationHistorique;
use App\Domain\Immobilisations\Models\Maintenance;
use App\Services\AuditService;
use Livewire\Attributes\On;
use Livewire\Component;

class ReparationForm extends Component
{
    public ?int $immobilisation_id = null;

    public ?int $maintenance_id = null;

    public string $mode = 'DEBUT';

    public string $motif = '';

    public string $date_maintenance = '';

    public string $date_retour = '';

    public string $prestataire = '';

    public string $cout_estime = '';

    public string $cout_reel = '';

    public string $description = '';

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'motif' => 'required|string|max:500',
            'date_maintenance' => 'required|date',
            'date_retour' => 'nullable|date|after_or_equal:date_maintenance',
            'prestataire' => 'nullable|string|max:150',
            'cout_estime' => 'nullable|numeric|min:0',
            'cout_reel' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ];
    }

    #[On('openReparation')]
    public function open($id): void
    {
        $this->mode = 'DEBUT';
        $this->maintenance_id = null;
        $this->immobilisation_id = (int) $id;
        $this->date_maintenance = now()->toDateString();
        $this->date_retour = '';
        $this->motif = '';
        $this->prestataire = '';
        $this->cout_estime = '';
        $this->cout_reel = '';
        $this->description = '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    #[On('openClotureReparation')]
    public function openCloture($id): void
    {
        $maintenance = Maintenance::with('immobilisation')->findOrFail($id);

        $this->mode = 'CLOTURE';
        $this->maintenance_id = (int) $maintenance->id;
        $this->immobilisation_id = (int) $maintenance->immobilisation_id;
        $this->motif = $maintenance->motif ?? '';
        $this->date_maintenance = $maintenance->date_maintenance?->format('Y-m-d') ?? now()->toDateString();
        $this->date_retour = $maintenance->date_retour?->format('Y-m-d') ?? now()->toDateString();
        $this->prestataire = $maintenance->prestataire ?? '';
        $this->cout_estime = $maintenance->cout_estime !== null ? (string) $maintenance->cout_estime : '';
        $this->cout_reel = $maintenance->cout_reel !== null ? (string) $maintenance->cout_reel : '';
        $this->description = $maintenance->description ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function resetForm(): void
    {
        $this->reset('motif', 'date_maintenance', 'date_retour', 'prestataire', 'cout_estime', 'cout_reel', 'description');
        $this->immobilisation_id = null;
        $this->maintenance_id = null;
        $this->mode = 'DEBUT';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        if ($this->mode === 'CLOTURE') {
            $this->cloturer();

            return;
        }

        $this->authorize('immobilisation.reparer');
        $this->validate();

        $immo = Immobilisation::findOrFail($this->immobilisation_id);
        if (! in_array($immo->statut, ['NEUF', 'EN_SERVICE', 'HORS_SERVICE'], true)) {
            $this->dispatch('notify', type: 'error', message: 'Impossible de démarrer une réparation : statut « '.$immo->statutLabel().' » incompatible.');

            return;
        }
        $avant = $immo->statut;

        $maintenance = Maintenance::create([
            'immobilisation_id' => $immo->id,
            'type_maintenance' => 'REPARATION',
            'motif' => $this->motif,
            'date_maintenance' => $this->date_maintenance,
            'cout_estime' => $this->cout_estime !== '' ? (float) $this->cout_estime : null,
            'prestataire' => $this->prestataire ?: null,
            'description' => $this->description ?: null,
            'statut' => 'EN_COURS',
            'cree_par' => auth()->id(),
        ]);

        $immo->update(['statut' => 'EN_REPARATION']);

        ImmobilisationHistorique::create([
            'immobilisation_id' => $immo->id,
            'user_id' => auth()->id(),
            'action' => 'REPARATION',
            'libelle' => 'Réparation démarrée : '.$this->motif,
            'ancienne_valeur' => ['statut' => $avant],
            'nouvelle_valeur' => ['statut' => 'EN_REPARATION'],
            'date_evenement' => now(),
        ]);

        app(AuditService::class)->logUpdate($immo->fresh(), ['statut' => $avant], ['statut' => 'EN_REPARATION']);
        app(AuditService::class)->logCreate($maintenance);

        $this->showModal = false;
        $this->dispatch('immobilisation-refresh');
        $this->dispatch('notify', type: 'success', message: 'Réparation démarrée, le matériel est passé en réparation.');
    }

    public function cloturer(): void
    {
        $this->authorize('immobilisation.reparer');

        $this->validate([
            'cout_reel' => 'required|numeric|min:0',
            'date_retour' => 'required|date|after_or_equal:date_maintenance',
        ]);

        $maintenance = Maintenance::with('immobilisation')->findOrFail($this->maintenance_id);
        if ($maintenance->statut !== 'EN_COURS') {
            return;
        }

        $immo = $maintenance->immobilisation;
        $avant = $immo->statut;

        $maintenance->update([
            'statut' => 'TERMINEE',
            'cout_reel' => (float) $this->cout_reel,
            'date_retour' => $this->date_retour,
        ]);

        if (! in_array($immo->statut, ['CEDE', 'MIS_AU_REBUT'], true)) {
            $immo->update(['statut' => 'EN_SERVICE']);
        }

        $immo->refresh();
        $this->tracerRetour($immo, $maintenance);
        app(AuditService::class)->logUpdate($maintenance->fresh(), ['statut' => 'EN_COURS'], $maintenance->fresh()->toArray());
        app(AuditService::class)->logUpdate($immo->fresh(), ['statut' => $avant], ['statut' => $immo->statut]);

        $this->showModal = false;
        $this->dispatch('immobilisation-refresh');

        if ($this->reparationNonRentable($immo)) {
            $this->tracerAlerte($immo, $maintenance);
            app(AuditService::class)->logCustom(
                action: 'ALERTE_COUT_EXCEDE',
                table: 'immobilisations',
                recordId: $immo->id,
                newValues: ['cout_reparations' => $immo->coutReparations(), 'valeur_acquisition' => $immo->valeurAcquisition()],
            );
            $this->dispatch('notify', type: 'warning', message: 'Le coût de réparation est supérieur ou égal au prix d\'acquisition. Une cession ou un remplacement est recommandé.');
            $this->dispatch('openCession', id: $immo->id, suggestion: true);
        } else {
            $this->dispatch('notify', type: 'success', message: 'Réparation clôturée, matériel remis en service.');
        }
    }

    private function reparationNonRentable(Immobilisation $immo): bool
    {
        return $immo->coutReparations() >= $immo->valeurAcquisition();
    }

    private function tracerRetour(Immobilisation $immo, Maintenance $maintenance): void
    {
        ImmobilisationHistorique::create([
            'immobilisation_id' => $immo->id,
            'user_id' => auth()->id(),
            'action' => 'RETOUR_REPARATION',
            'libelle' => 'Fin de la réparation n°'.$maintenance->id.' — coût réel '.usd((float) $maintenance->cout_reel).', matériel remis en service',
            'ancienne_valeur' => ['statut' => 'EN_REPARATION'],
            'nouvelle_valeur' => ['statut' => 'EN_SERVICE', 'cout_reel' => (float) $maintenance->cout_reel, 'date_retour' => $maintenance->date_retour?->format('Y-m-d')],
            'date_evenement' => now(),
        ]);
    }

    private function tracerAlerte(Immobilisation $immo, Maintenance $maintenance): void
    {
        ImmobilisationHistorique::create([
            'immobilisation_id' => $immo->id,
            'user_id' => auth()->id(),
            'action' => 'ALERTE_COUT_EXCEDE',
            'libelle' => 'Coût des réparations ('.usd($immo->coutReparations()).') ≥ prix d\'acquisition ('.usd($immo->valeurAcquisition()).') — cession ou remplacement recommandé',
            'nouvelle_valeur' => ['cout_reparations' => $immo->coutReparations(), 'valeur_acquisition' => $immo->valeurAcquisition()],
            'commentaire' => 'La cession n\'est pas exécutée automatiquement : une validation humaine reste obligatoire.',
            'date_evenement' => now(),
        ]);
    }

    public function render()
    {
        return view('livewire.immobilisations.reparation-form');
    }
}

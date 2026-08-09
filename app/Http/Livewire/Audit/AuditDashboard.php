<?php

declare(strict_types=1);

namespace App\Http\Livewire\Audit;

use App\Domain\Audit\Models\Anomalie;
use App\Domain\Audit\Models\Controle;
use App\Domain\Audit\Models\MissionAudit;
use App\Domain\Audit\Models\Recommandation;
use App\Domain\Audit\Models\Risque;
use Livewire\Attributes\Computed;
use Livewire\Component;

class AuditDashboard extends Component
{
    public int $chartVersion = 0;

    #[Computed(persist: false)]
    public function kpis(): array
    {
        return [
            'missions' => (int) MissionAudit::count(),
            'missions_en_cours' => (int) MissionAudit::where('statut', 'EN_COURS')->count(),
            'missions_terminees' => (int) MissionAudit::where('statut', 'TERMINEE')->count(),
            'controles' => (int) Controle::count(),
            'anomalies_ouvertes' => (int) Anomalie::whereIn('statut', ['OUVERTE', 'EN_COURS'])->count(),
            'anomalies_critiques' => (int) Anomalie::where('gravite', 'CRITIQUE')->count(),
            'risques' => (int) Risque::count(),
            'recommandations_attente' => (int) Recommandation::whereIn('statut', ['EN_ATTENTE', 'EN_COURS'])->count(),
        ];
    }

    #[Computed(persist: false)]
    public function missionStatutDonnees(): array
    {
        $labelsMap = ['PLANIFIEE' => 'Planifiée', 'EN_COURS' => 'En cours', 'TERMINEE' => 'Terminée', 'ANNULEE' => 'Annulée'];
        $labels = [];
        $values = [];

        $counts = MissionAudit::selectRaw('statut, COUNT(*) as total')->groupBy('statut')->pluck('total', 'statut');

        foreach ($counts as $statut => $count) {
            $labels[] = $labelsMap[$statut] ?? $statut;
            $values[] = (int) $count;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function anomalieGraviteDonnees(): array
    {
        $labelsMap = ['FAIBLE' => 'Faible', 'MOYENNE' => 'Moyenne', 'ELEVEE' => 'Élevée', 'CRITIQUE' => 'Critique'];
        $labels = [];
        $values = [];

        $counts = Anomalie::selectRaw('gravite, COUNT(*) as total')->groupBy('gravite')->pluck('total', 'gravite');

        foreach ($counts as $gravite => $count) {
            $labels[] = $labelsMap[$gravite] ?? $gravite;
            $values[] = (int) $count;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function anomalieStatutDonnees(): array
    {
        $labelsMap = ['OUVERTE' => 'Ouverte', 'EN_COURS' => 'En cours', 'RESOLUE' => 'Résolue', 'IGNOREE' => 'Ignorée'];
        $labels = [];
        $values = [];

        $counts = Anomalie::selectRaw('statut, COUNT(*) as total')->groupBy('statut')->pluck('total', 'statut');

        foreach ($counts as $statut => $count) {
            $labels[] = $labelsMap[$statut] ?? $statut;
            $values[] = (int) $count;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function recommandationStatutDonnees(): array
    {
        $labelsMap = ['EN_ATTENTE' => 'En attente', 'EN_COURS' => 'En cours', 'REALISEE' => 'Réalisée', 'ANNULEE' => 'Annulée'];
        $labels = [];
        $values = [];

        $counts = Recommandation::selectRaw('statut, COUNT(*) as total')->groupBy('statut')->pluck('total', 'statut');

        foreach ($counts as $statut => $count) {
            $labels[] = $labelsMap[$statut] ?? $statut;
            $values[] = (int) $count;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    #[Computed(persist: false)]
    public function risqueNiveauDonnees(): array
    {
        $labelsMap = ['FAIBLE' => 'Faible', 'MOYEN' => 'Moyen', 'MOYENNE' => 'Moyen', 'ELEVE' => 'Élevé', 'ELEVEE' => 'Élevé', 'CRITIQUE' => 'Critique'];
        $labels = [];
        $values = [];

        $counts = Risque::selectRaw('niveau_global, COUNT(*) as total')->groupBy('niveau_global')->pluck('total', 'niveau_global');

        foreach ($counts as $niveau => $count) {
            $labels[] = $labelsMap[$niveau] ?? $niveau;
            $values[] = (int) $count;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    public function mount(): void
    {
        $this->chartVersion = now()->timestamp;
    }

    public function render()
    {
        return view('livewire.audit.audit-dashboard');
    }
}

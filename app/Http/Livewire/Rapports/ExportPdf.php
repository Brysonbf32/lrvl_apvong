<?php

namespace App\Http\Livewire\Rapports;

use Livewire\Component;

class ExportPdf extends Component
{
    public string $selectedModule = '';

    public string $selectedPeriode = '';

    public string $selectedExercice = '';

    public array $modules = [
        'comptabilite' => 'Comptabilité',
        'tresorerie' => 'Trésorerie',
        'rh' => 'Ressources Humaines',
        'immobilisations' => 'Immobilisations',
        'paie' => 'Paie',
    ];

    public function export(): void
    {
        $this->validate([
            'selectedModule' => 'required|string',
        ]);

        $this->dispatch('notify', type: 'success', message: 'Export PDF lancé. Le fichier sera téléchargé sous peu.');
    }

    public function render()
    {
        return view('livewire.rapports.export-pdf')
            ->layout('layouts.erp');
    }
}

<?php

namespace App\Http\Livewire\Paie;

use Livewire\Component;

class BulletinPaieTabs extends Component
{
    public string $activeTab = 'calcul';

    public array $tabs = [
        'calcul' => 'Calcul de paie',
        'bulletins' => 'Bulletins',
        'paiements' => 'Paiements',
    ];

    public function switchTab(string $tab): void
    {
        if (array_key_exists($tab, $this->tabs)) {
            $this->activeTab = $tab;
        }
    }

    public function render()
    {
        return view('livewire.paie.bulletin-paie-tabs');
    }
}

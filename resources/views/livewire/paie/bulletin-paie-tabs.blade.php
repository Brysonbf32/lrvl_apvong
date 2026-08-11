<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Bulletins &amp; Paiements</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Calcul de la paie, validation des bulletins et paiement des salaires</p>
    </div>

    <div class="border-b border-gray-200 dark:border-gray-700">
        <nav class="flex space-x-1 overflow-x-auto">
            @foreach($tabs as $cle => $libelle)
                <button wire:click="switchTab('{{ $cle }}')"
                    class="inline-flex items-center px-4 py-2.5 text-sm font-medium border-b-2 -mb-px transition-colors whitespace-nowrap {{ $activeTab === $cle ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}">
                    {{ $libelle }}
                </button>
            @endforeach
        </nav>
    </div>

    <div>
        @if($activeTab === 'calcul')
            @livewire('paie.calcul-paie-workspace')
        @elseif($activeTab === 'bulletins')
            @livewire('paie.bulletin-paie-list')
        @elseif($activeTab === 'paiements')
            @livewire('paie.paiement-salaire-list')
        @endif
    </div>

    @livewire('paie.paiement-salaire-form')
</div>

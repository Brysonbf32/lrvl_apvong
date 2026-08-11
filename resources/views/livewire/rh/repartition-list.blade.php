<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Répartition des coûts</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Répartition des employés par financement (100 %)</p>
        </div>
        <button wire:click="$dispatch('openRepartitionForm')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle répartition
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total répartitions</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($total) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">Somme des pourcentages</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($totalPourcentage, 0) }} %</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-sm text-gray-500 dark:text-gray-400">Financements concernés</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($financements->count()) }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Employé..." class="w-full pl-3 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Financement</label>
                    <select wire:model.live="selectedFinancement" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les financements</option>
                        @foreach ($financements as $financement)
                            <option value="{{ $financement->id }}">{{ $financement->intitule }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            @if ($repartitions->count())
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Employé</th>
                            <th class="px-4 py-3 text-left font-medium">Financement</th>
                            <th class="px-4 py-3 text-left font-medium">Période</th>
                            <th class="px-4 py-3 text-left font-medium">Pourcentage</th>
                            <th class="px-4 py-3 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($repartitions as $repartition)
                            <tr wire:key="repartition-{{ $repartition->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $repartition->employe?->nom }} {{ $repartition->employe?->prenom }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $repartition->financement?->intitule }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $repartition->periodeLabel() }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $repartition->date_fin ? 'bg-gray-100 text-gray-700 dark:bg-gray-900/30 dark:text-gray-400' : 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400' }}">
                                        {{ number_format((float) $repartition->pourcentage, 2) }} %
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button wire:click="$dispatch('openEditRepartition', { id: {{ $repartition->id }} })" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-200 font-medium text-sm mr-3">
                                        Modifier
                                    </button>
                                    <button wire:click="delete({{ $repartition->id }})" wire:confirm="Supprimer cette répartition ?" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200 font-medium text-sm">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $repartitions->links() }}
                </div>
            @else
                <div class="p-12 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-1">Aucune répartition trouvée</h3>
                    <p class="text-gray-500 dark:text-gray-400">Modifiez vos filtres ou créez une nouvelle répartition.</p>
                </div>
            @endif
        </div>
    </div>

    @livewire('rh.repartition-form')
</div>

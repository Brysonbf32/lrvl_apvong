<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Départements</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Gestion des départements</p>
        </div>
        <button wire:click="$dispatch('openDepartementForm')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouveau Département
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Rechercher par nom..." class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
        </div>

        <div wire:loading wire:target="search" class="p-4 text-center text-sm text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
            <svg class="inline w-5 h-5 mr-2 animate-spin text-indigo-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
            Chargement...
        </div>

        <div class="overflow-x-auto">
            @if ($departements->count())
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Nom</th>
                            <th class="px-4 py-3 text-left font-medium">Responsable</th>
                            <th class="px-4 py-3 text-center font-medium">Postes</th>
                            <th class="px-4 py-3 text-center font-medium">Employés</th>
                            <th class="px-4 py-3 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($departements as $departement)
                            <tr wire:key="departement-{{ $departement->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $departement->nom }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $departement->responsable?->nom ?? '—' }}</td>
                                <td class="px-4 py-3 text-center text-gray-900 dark:text-gray-100">{{ $departement->postes_count }}</td>
                                <td class="px-4 py-3 text-center text-gray-900 dark:text-gray-100">{{ $departement->employes_count }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button wire:click="$dispatch('openEditDepartement', { id: {{ $departement->id }} })" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-200 font-medium text-sm mr-3">
                                        Modifier
                                    </button>
                                    <button wire:click="delete({{ $departement->id }})" wire:confirm="Supprimer ce département ?" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200 font-medium text-sm">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $departements->links() }}
                </div>
            @else
                <div class="p-12 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-1">Aucun département trouvé</h3>
                    <p class="text-gray-500 dark:text-gray-400">Créez votre premier département.</p>
                </div>
            @endif
        </div>
    </div>

    @livewire('rh.departement-form')
</div>

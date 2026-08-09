<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Inventaire des Immobilisations</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Gestion du cycle de vie du parc matériel</p>
        </div>
        <div class="flex items-center space-x-2">
            @can('immobilisation.export')
                <a href="{{ route('immobilisations.export.liste.excel', request()->query()) }}" class="inline-flex items-center px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Excel
                </a>
                <a href="{{ route('immobilisations.export.liste.pdf', request()->query()) }}" class="inline-flex items-center px-3 py-2 bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2zM12 17v-6m-2 2l2-2 2 2"/></svg>
                    PDF
                </a>
            @endcan
            <a href="{{ route('immobilisations.dashboard') }}" class="inline-flex items-center px-3 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13l8-8 4 4 6-6m-6 14h.01M4 17h.01M20 21l-2-4m2 4l-2 4m4-8h.01M16 21h.01M9 21h6m-3 0v-6"/></svg>
                Tableau de bord
            </a>
            @can('immobilisation.creer')
                <button wire:click="$dispatch('openCreateImmobilisation')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvelle Acquisition
                </button>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Matériels</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->stats['total'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Valeur brute</p>
            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ usd($this->stats['valeur']) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Valeur nette (VNC)</p>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ usd($this->stats['vnc']) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">En réparation</p>
            <p class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $this->stats['enReparation'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">À céder</p>
            <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $this->stats['aCeder'] }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Code, désignation, fournisseur..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Catégorie</label>
                    <select wire:model.change="selectedCategorie" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Toutes</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        @foreach(\App\Domain\Immobilisations\Models\Immobilisation::STATUTS as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Département</label>
                    <select wire:model.change="selectedDepartement" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        @foreach($departements as $dep)
                            <option value="{{ $dep->id }}">{{ $dep->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button wire:click="resetFilters" class="w-full inline-flex items-center justify-center px-3 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Réinitialiser
                    </button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300 cursor-pointer" wire:click="sortBy('code_qr')">Code</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300 cursor-pointer" wire:click="sortBy('designation')">Désignation</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Catégorie</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Affectation</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300 cursor-pointer" wire:click="sortBy('valeur_acquisition')">Valeur</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">VNC</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($immobilisations as $item)
                        <tr wire:key="immobilisation-{{ $item->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $item->code_qr }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900 dark:text-gray-100">{{ $item->designation }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ $item->fournisseur ?? '—' }} · {{ $item->date_acquisition?->format('d/m/Y') ?? '—' }}</p>
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $item->categorie?->nom ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <p class="text-gray-700 dark:text-gray-300">{{ $item->departement?->nom ?? '—' }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ $item->employeAffecte?->nomComplet() ?? '' }}</p>
                            </td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format((float) $item->valeur_acquisition, 0, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-right font-mono text-emerald-600 dark:text-emerald-400">{{ number_format(max(0, $item->baseAmortissable() - (float) ($item->cumul ?? 0)), 0, ',', ' ') }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match($item->statut) {
                                        'NEUF' => ['bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200'],
                                        'EN_SERVICE' => ['bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'],
                                        'EN_REPARATION' => ['bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200'],
                                        'HORS_SERVICE' => ['bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200'],
                                        'ENTIEREMENT_AMORTI' => ['bg-violet-100 text-violet-800 dark:bg-violet-900 dark:text-violet-200'],
                                        'A_CEDER' => ['bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200'],
                                        'CEDE' => ['bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'],
                                        'MIS_AU_REBUT' => ['bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300'],
                                        default => ['bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200'],
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge[0] }}">{{ $item->statutLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('immobilisations.detail', $item->id) }}" class="inline-flex items-center px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 text-xs font-medium rounded-lg transition-colors">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm3 0a6 6 0 01-1.318 3.693A9.961 9.961 0 0112 18.5c-1.73 0-3.372-.514-4.682-1.403A6 6 0 016.75 12a6 6 0 011.05-3.347A9.961 9.961 0 0112 5.5c1.73 0 3.372.514 4.682 1.403A6 6 0 0115 12z"/></svg>
                                        Voir
                                    </a>
                                    @can('immobilisation.modifier')
                                        <button wire:click="$dispatch('openEditImmobilisation', { id: {{ $item->id }} })" class="inline-flex items-center px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg transition-colors dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            Éditer
                                        </button>
                                    @endcan
                                    @can('immobilisation.supprimer')
                                        <button wire:click="delete({{ $item->id }})" wire:confirm="Supprimer ce matériel définitivement ?" class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg transition-colors dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun matériel trouvé</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Modifiez vos filtres ou enregistrez une nouvelle acquisition.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $immobilisations->total() }}</span> matériel(s)
            </p>
            {{ $immobilisations->links() }}
        </div>
    </div>

    @livewire('immobilisations.immobilisation-form')
</div>

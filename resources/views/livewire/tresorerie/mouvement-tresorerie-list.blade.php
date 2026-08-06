<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Mouvements de Tr&eacute;sorerie</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Gestion des encaissements et d&eacute;caissements</p>
        </div>
        <button wire:click="$dispatch('openCreateMouvement')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouveau Mouvement
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="R&eacute;f&eacute;rence, tiers, motif..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                    <select wire:model.change="selectedType" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        <option value="encaissement">Encaissement</option>
                        <option value="decaissement">D&eacute;caissement</option>
                        <option value="virement">Virement</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        <option value="brouillon">Brouillon</option>
                        <option value="valide">Valid&eacute;</option>
                        <option value="rejete">Rejet&eacute;</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Provenance</label>
                    <select wire:model.change="selectedSource" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Toutes</option>
                        @foreach($this->sourcesDisponibles as $src)
                            <option value="{{ $src->value }}">{{ $src->icon() }} {{ $src->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Compte financier</label>
                    <select wire:model.change="compteFilterId" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les comptes</option>
                        @foreach($this->comptes as $compte)
                            <option value="{{ $compte->id }}">{{ $compte->estBanque() ? '🏦' : '💵' }} {{ $compte->nom }} ({{ $compte->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                    <select wire:model.change="selectedType" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        <option value="encaissement">Encaissement</option>
                        <option value="decaissement">D&eacute;caissement</option>
                        <option value="virement">Virement</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date d&eacute;but</label>
                    <input type="date" wire:model="dateFrom" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date fin</label>
                    <input type="date" wire:model="dateTo" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>

            <div class="flex items-center justify-end mt-3">
                <button wire:click="resetFilters" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    R&eacute;initialiser
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Type</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">R&eacute;f&eacute;rence</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Montant</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Tiers / Provenance</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($mouvements as $mouvement)
                        <tr wire:key="mouvement-{{ $mouvement->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $mouvement->date_mouvement?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $typeBadge = match($mouvement->type_mouvement) {
                                        'encaissement' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'decaissement' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                        'virement' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                        default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $typeBadge }}">
                                    {{ ucfirst($mouvement->type_mouvement) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-900 dark:text-gray-100">{{ $mouvement->reference ?? ($mouvement->reference_number ?? '—') }}</td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">
                                <span class="{{ $mouvement->type_mouvement === 'decaissement' ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' }}">
                                    {{ number_format($mouvement->montant, 2) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-col">
                                    @if ($mouvement->tiers)
                                        <span class="text-gray-900 dark:text-gray-100">{{ $mouvement->tiers }}</span>
                                    @endif
                                    @if ($mouvement->source_module)
                                        @php
                                            $srcEnum = \App\Domain\Tresorerie\Enums\SourceModule::tryFrom($mouvement->source_module);
                                            $url = $mouvement->sourceUrl();
                                            $label = $mouvement->sourceLabel();
                                        @endphp
                                        @if ($url)
                                            <a href="{{ $url }}" class="inline-flex items-center text-xs text-indigo-600 dark:text-indigo-400 hover:underline mt-0.5">
                                                {!! $srcEnum?->icon() !!}
                                                <span class="ml-1">{{ $label }}</span>
                                            </a>
                                        @else
                                            <span class="inline-flex items-center text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                                {!! $srcEnum?->icon() !!}
                                                <span class="ml-1">{{ $label }}</span>
                                            </span>
                                        @endif
                                    @elseif ($mouvement->categorie)
                                        <span class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $mouvement->categorie }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $statutBadge = match($mouvement->statut) {
                                        'brouillon' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                                        'valide' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'rejete' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                        default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statutBadge }}">
                                    {{ ucfirst($mouvement->statut) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    @if($mouvement->statut === 'valide')
                                        <a href="{{ route('tresorerie.mouvements.pdf', $mouvement->id) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium rounded-lg transition-colors dark:bg-blue-900/30 dark:text-blue-300 dark:hover:bg-blue-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            PDF
                                        </a>
                                    @endif
                                    @if($mouvement->statut === 'brouillon')
                                        <button wire:click="valider({{ $mouvement->id }})" wire:confirm="Valider ce mouvement ?" class="inline-flex items-center px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 text-xs font-medium rounded-lg transition-colors dark:bg-green-900/30 dark:text-green-300 dark:hover:bg-green-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Valider
                                        </button>
                                    @endif
                                    <button wire:click="$dispatch('openEditMouvement', { id: {{ $mouvement->id }} })" class="inline-flex items-center px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg transition-colors dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        &Eacute;diter
                                    </button>
                                    <button wire:click="delete({{ $mouvement->id }})" wire:confirm="&Ecirc;tes-vous s&ucirc;r de vouloir supprimer ce mouvement ?" class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg transition-colors dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun mouvement trouv&eacute;</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Modifiez vos filtres ou cr&eacute;ez un nouveau mouvement.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $mouvements->total() }}</span> mouvement(s)
            </p>
            <div class="flex items-center space-x-2">
                {{ $mouvements->links() }}
            </div>
        </div>
    </div>

    <div wire:loading wire:target="search, selectedType, selectedStatut, selectedSource, compteFilterId, dateFrom, dateTo, filter" class="fixed inset-0 bg-black/20 z-40 flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 flex items-center space-x-3">
            <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Chargement...</span>
        </div>
    </div>

    @livewire('tresorerie.mouvement-tresorerie-form')
</div>

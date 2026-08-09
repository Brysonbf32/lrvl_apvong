<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Amortissements</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Calendriers générés automatiquement (méthode linéaire)</p>
        </div>
        <a href="{{ route('immobilisations.liste') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle acquisition
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Matériels amortis</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->stats['materiels_amortis'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total cumulé</p>
            <p class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ usd($this->stats['total_cumule']) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">VNC globale</p>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ usd($this->stats['vnc_globale']) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Mensualité du mois</p>
            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ usd($this->stats['mensuel_periode']) }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Désignation ou code..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Matériel</label>
                    <select wire:model.change="selectedImmobilisation" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        @foreach($immobilisations as $imm)
                            <option value="{{ $imm->id }}">{{ $imm->code_qr }} · {{ $imm->designation }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Année</label>
                    <select wire:model.change="selectedAnnee" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Toutes</option>
                        @foreach($annees as $annee)
                            <option value="{{ $annee }}">{{ $annee }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Matériel</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Période</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Mensualité</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Cumulé</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">VNC</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($amortissements as $item)
                        <tr wire:key="amortissement-{{ $item->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900 dark:text-gray-100">{{ $item->immobilisation?->designation ?? '—' }}</p>
                                <p class="text-xs font-mono text-gray-400 dark:text-gray-500">{{ $item->immobilisation?->code_qr }}</p>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-600 dark:text-gray-400">{{ \Illuminate\Support\Carbon::create($item->annee, $item->mois, 1)->format('m/Y') }}</td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format((float) $item->amortissement_periode, 0, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-right font-mono text-amber-600 dark:text-amber-400">{{ number_format((float) $item->amortissement_cumule, 0, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-right font-mono text-emerald-600 dark:text-emerald-400">{{ number_format((float) $item->valeur_nette_comptable, 0, ',', ' ') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item->statut === 'ARRETE'
                                    ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
                                    : 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200' }}">{{ $item->statut }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button wire:click="regenererCalendrier({{ $item->immobilisation_id }})" title="Régénérer tout le calendrier du matériel" class="inline-flex items-center px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg transition-colors dark:bg-indigo-900/30 dark:text-indigo-300">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    Régénérer
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun amortissement trouvé</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Les lignes sont générées automatiquement à l'acquisition d'un matériel.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $amortissements->total() }}</span> ligne(s)
            </p>
            {{ $amortissements->links() }}
        </div>
    </div>
</div>

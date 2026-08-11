<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Calcul de paie</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Génère les bulletins d'une période à partir des données RH (présences, congés, contrats, répartition)</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
        <div class="grid grid-cols-1 md:grid-cols-[1fr_auto] gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Période</label>
                <select wire:model.live="periode_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Sélectionnez une période</option>
                    @foreach($this->periodes as $p)
                        <option value="{{ $p->id }}">{{ $p->periode }} — {{ $p->libelle }} ({{ $p->statutLabel() }})</option>
                    @endforeach
                </select>
            </div>
            <button wire:click="generer" wire:loading.attr="disabled" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors disabled:opacity-50">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span wire:loading.remove wire:target="generer">Calculer la période</span>
                <span wire:loading wire:target="generer">Calcul en cours...</span>
            </button>
        </div>

        @if($this->periode?->estCloturee())
            <x-alert type="warning" title="Période clôturée" :dismissible="false" class="mt-4">
                Cette période est clôturée : les bulletins sont verrouillés et ne peuvent plus être recalculés.
            </x-alert>
        @endif
    </div>

    @if($this->periode)
        @php($t = $this->totaux)
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Effectifs</p>
                <p class="text-xl font-bold text-gray-900 dark:text-white mt-1">{{ $t['effectifs'] }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Salaire brut</p>
                <p class="text-xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">{{ usd($t['brut']) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Retenues</p>
                <p class="text-xl font-bold text-red-600 dark:text-red-400 mt-1">{{ usd($t['deductions']) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Net</p>
                <p class="text-xl font-bold text-green-600 dark:text-green-400 mt-1">{{ usd($t['net']) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Charges patronales</p>
                <p class="text-xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ usd($t['charges']) }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Employé</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Département</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Brut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Retenues</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Net</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Charges</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600 dark:text-gray-300">Anomalies</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($this->bulletins as $bulletin)
                        <tr wire:key="calcul-{{ $bulletin->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">
                                <p class="font-medium">{{ $bulletin->employe?->nom }} {{ $bulletin->employe?->prenom }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 font-mono">{{ $bulletin->employe?->matricule ?? ('EMP-'.str_pad((string) $bulletin->employe_id, 4, '0', STR_PAD_LEFT)) }}</p>
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $bulletin->employe?->departement?->nom ?? '—' }}</td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ usd((float) $bulletin->salaire_brut) }}</td>
                            <td class="px-4 py-3 text-right font-mono text-red-600 dark:text-red-400">{{ usd((float) $bulletin->total_deductions) }}</td>
                            <td class="px-4 py-3 text-right font-mono font-medium text-gray-900 dark:text-gray-100">{{ usd((float) $bulletin->salaire_net) }}</td>
                            <td class="px-4 py-3 text-right font-mono text-amber-600 dark:text-amber-400">{{ usd((float) $bulletin->charges_patronales) }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $bulletin->statutBadgeColor() }}">{{ $bulletin->statutLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @php($nb = count($bulletin->anomalies ?? []))
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full {{ $nb > 0 ? 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300' : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400' }}" title="{{ $nb > 0 ? $nb.' anomalie(s)' : 'Aucune anomalie' }}">{{ $nb }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun bulletin pour cette période</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Cliquez sur « Calculer la période » pour générer les bulletins.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
            <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <p class="text-gray-500 dark:text-gray-400 font-medium">Sélectionnez une période pour calculer la paie</p>
            <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Les bulletins générés apparaîtront ici en lecture seule.</p>
        </div>
    @endif
</div>
